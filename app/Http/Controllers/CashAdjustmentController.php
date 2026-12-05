<?php

namespace App\Http\Controllers;

use App\Models\CashAdjustment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashAdjustmentController extends Controller
{
    /**
     * List cash adjustments (Receive / Spend) strictly for the logged-in user's branch.
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $branchId = $user->branch_id ?? 1;
        $tenantId = $user->tenant_id ?? 1;
        $today = now()->toDateString();

        $baseQuery = CashAdjustment::where('tenant_id', $tenantId)
            ->where('branch_id', $branchId);

        $totalReceived = (float) (clone $baseQuery)->where('type', 'RECEIVE')->sum('amount');
        $totalSpent = (float) (clone $baseQuery)->where('type', 'SPEND')->sum('amount');
        $todayReceived = (float) (clone $baseQuery)->where('type', 'RECEIVE')->whereDate('entry_date', $today)->sum('amount');
        $todaySpent = (float) (clone $baseQuery)->where('type', 'SPEND')->whereDate('entry_date', $today)->sum('amount');

        $items = (clone $baseQuery)
            ->with('user:id,name')
            ->latest('id')
            ->limit(100)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => $item->type,
                    'amount' => (float) $item->amount,
                    'reason' => $item->reason ?: '-',
                    'user_name' => $item->user?->name ?? 'System',
                    'date_time' => $item->created_at ? $item->created_at->format('d M Y, h:i A') : ($item->entry_date ? $item->entry_date->format('d M Y') : '-'),
                ];
            });

        return response()->json([
            'success' => true,
            'total_received' => $totalReceived,
            'total_spent' => $totalSpent,
            'today_received' => $todayReceived,
            'today_spent' => $todaySpent,
            'items' => $items,
        ]);
    }

    /**
     * Store a quick receive or spend cash adjustment.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:RECEIVE,SPEND'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();
        $branchId = $user->branch_id ?? 1;
        $tenantId = $user->tenant_id ?? 1;

        $adjustment = CashAdjustment::create([
            'tenant_id' => $tenantId,
            'branch_id' => $branchId,
            'user_id' => $user->id,
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'] ? trim($validated['reason']) : null,
            'entry_date' => now()->toDateString(),
        ]);

        $formattedAmount = '₹' . number_format($adjustment->amount, 2);
        $typeLabel = $adjustment->type === 'RECEIVE' ? 'Receive (जमा)' : 'Spend (खर्च)';
        $msg = "{$typeLabel}: {$formattedAmount} यशस्वीरीत्या नोंदवले.";

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'adjustment' => $adjustment,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete a cash adjustment entry belonging to the user's branch.
     */
    public function destroy(CashAdjustment $cashAdjustment): JsonResponse
    {
        $user = Auth::user();
        $branchId = $user->branch_id ?? 1;
        $tenantId = $user->tenant_id ?? 1;

        if ((int) $cashAdjustment->tenant_id !== (int) $tenantId || (int) $cashAdjustment->branch_id !== (int) $branchId) {
            return response()->json([
                'success' => false,
                'message' => 'तुम्हाला इतर शाखेची नोंद डिलीट करण्याची परवानगी नाही.',
            ], 403);
        }

        $cashAdjustment->delete();

        return response()->json([
            'success' => true,
            'message' => 'नोंद यशस्वीरीत्या डिलीट केली.',
        ]);
    }
}

