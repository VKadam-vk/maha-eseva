@extends('layouts.app')

@section('title', 'Reminders Desk')

@section('content')
<style>
    /* ========================================================================= */
    /* FOLLOW-UP SERVICES SPREADSHEET DESK                                       */
    /* ========================================================================= */
    .followup-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
        max-width: 100%;
        margin: 0 auto;
    }

    /* Top Header & Date Navigation Bar */
    .followup-nav-bar {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 14px 18px;
        box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .followup-title-block h1 {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.3px;
    }

    .followup-title-block p {
        margin: 3px 0 0 0;
        font-size: 12.5px;
        color: #64748b;
        font-weight: 500;
    }

    /* Quick Date Switcher Pills */
    .date-pills-group {
        display: inline-flex;
        align-items: center;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        gap: 4px;
        border: 1px solid #e2e8f0;
    }

    .date-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 7px;
        text-decoration: none;
        color: #475569;
        transition: all 0.18s ease;
        border: none;
        background: transparent;
        cursor: pointer;
    }

    .date-pill-btn:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.7);
    }

    .date-pill-btn.active {
        background: #0284c7;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.35);
    }

    .date-pill-badge {
        padding: 1px 6px;
        font-size: 10.5px;
        font-weight: 800;
        border-radius: 10px;
        background: rgba(0, 0, 0, 0.08);
        color: inherit;
    }

    .date-pill-btn.active .date-pill-badge {
        background: rgba(255, 255, 255, 0.28);
        color: #ffffff;
    }

    .date-picker-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 4px 10px;
    }

    .date-picker-wrapper input[type="date"] {
        border: none;
        background: transparent;
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        cursor: pointer;
        font-family: inherit;
    }

    /* Summary Metrics Strip */
    .metrics-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 12px;
    }

    .metric-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
    }

    .metric-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .metric-info {
        display: flex;
        flex-direction: column;
    }

    .metric-label {
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #64748b;
    }

    .metric-value {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-family: var(--font-mono, monospace);
        line-height: 1.2;
    }

    /* Fast Entry Style Spreadsheet Card */
    .sheet-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.06);
    }

    .sheet-card-header {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1.5px solid #cbd5e1;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .sheet-table-wrap {
        overflow-x: auto;
        position: relative;
    }

    .sheet-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13.5px;
        table-layout: auto;
    }

    .sheet-table thead th {
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 10px 8px;
        border-bottom: 2px solid #cbd5e1;
        border-right: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .sheet-table tbody td {
        padding: 6px 7px;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
        vertical-align: middle;
        background: #ffffff;
        font-size: 13.5px;
    }

    .sheet-table tbody tr:hover td {
        background-color: #f8fafc;
    }

    /* Sticky Right Columns: Status & Actions */
    .sticky-status-th {
        position: sticky;
        right: 235px;
        background: #f8fafc !important;
        z-index: 85 !important;
        border-left: 2px solid #cbd5e1 !important;
        box-shadow: -4px 0 8px rgba(0, 0, 0, 0.06);
        min-width: 195px;
        width: 195px;
        max-width: 195px;
    }

    .sticky-status-td {
        position: sticky;
        right: 235px;
        background: #ffffff !important;
        z-index: 80 !important;
        border-left: 2px solid #cbd5e1 !important;
        box-shadow: -4px 0 8px rgba(0, 0, 0, 0.06);
        min-width: 195px;
        width: 195px;
        max-width: 195px;
    }

    .sheet-table tbody tr:hover .sticky-status-td {
        background-color: #f8fafc !important;
    }

    .sticky-action-th {
        position: sticky;
        right: 0;
        background: #f8fafc !important;
        z-index: 95 !important;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.04);
        min-width: 235px;
        width: 235px;
        max-width: 235px;
        text-align: center;
    }

    .sticky-action-td {
        position: sticky;
        right: 0;
        background: #ffffff !important;
        z-index: 90 !important;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.04);
        min-width: 235px;
        width: 235px;
        max-width: 235px;
        text-align: center;
    }

    .sheet-table tbody tr:hover .sticky-action-td {
        background-color: #f8fafc !important;
    }

    /* Delete Action Button */
    .btn-row-action.btn-row-delete {
        background: #fee2e2 !important;
        color: #dc2626 !important;
        border: 1px solid #fca5a5 !important;
    }
    .btn-row-action.btn-row-delete:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
        border-color: #dc2626 !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(220, 38, 38, 0.35);
    }

    /* Horizontal Scrollbars - High Visibility & Modern Styling */
    .sheet-table-wrap,
    #followupTopScrollbar,
    #followupFloatingScrollbar {
        scrollbar-width: auto;
        scrollbar-color: #0284c7 #e2e8f0;
    }

    .sheet-table-wrap::-webkit-scrollbar,
    #followupTopScrollbar::-webkit-scrollbar,
    #followupFloatingScrollbar::-webkit-scrollbar {
        height: 12px !important;
    }

    .sheet-table-wrap::-webkit-scrollbar-track,
    #followupTopScrollbar::-webkit-scrollbar-track,
    #followupFloatingScrollbar::-webkit-scrollbar-track {
        background: #e2e8f0 !important;
        border-radius: 6px;
    }

    .sheet-table-wrap::-webkit-scrollbar-thumb,
    #followupTopScrollbar::-webkit-scrollbar-thumb,
    #followupFloatingScrollbar::-webkit-scrollbar-thumb {
        background: #0284c7 !important;
        border-radius: 6px;
        border: 2px solid #e2e8f0;
    }

    .sheet-table-wrap::-webkit-scrollbar-thumb:hover,
    #followupTopScrollbar::-webkit-scrollbar-thumb:hover,
    #followupFloatingScrollbar::-webkit-scrollbar-thumb:hover {
        background: #0369a1 !important;
    }

    /* Compressed Table Cells & Instant Hover Preview */
    .cell-hover-preview {
        cursor: pointer;
        position: relative;
        transition: background-color 0.15s ease;
    }
    .cell-hover-preview:hover {
        background-color: #e0f2fe !important;
        border-radius: 4px;
    }

    #erpGlobalHoverTooltip {
        position: fixed;
        z-index: 9999999;
        background: #0f172a;
        color: #f8fafc;
        border-radius: 8px;
        padding: 9px 13px;
        font-size: 12.5px;
        line-height: 1.5;
        max-width: 400px;
        min-width: 180px;
        word-break: break-word;
        box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.45), 0 4px 6px -2px rgba(0, 0, 0, 0.25);
        border: 1px solid #334155;
        pointer-events: none;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.12s ease, transform 0.12s ease;
        transform: translateY(4px);
    }
    #erpGlobalHoverTooltip.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    #erpGlobalHoverTooltip .tooltip-title {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #38bdf8;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    #erpGlobalHoverTooltip .tooltip-body {
        color: #f8fafc;
        font-weight: 500;
    }

    /* Locked vs Unlocked Rows for Follow-up Services */
    tr.followup-row-locked input,
    tr.followup-row-locked select,
    tr.followup-row-locked textarea,
    tr.followup-row-locked .excel-input,
    tr.followup-row-locked .excel-select,
    tr.followup-row-locked .excel-date-input,
    tr.followup-row-locked .status-select,
    tr.followup-row-locked .payment-mode-select,
    tr.followup-row-locked .excel-work-details,
    tr.followup-row-locked .btn-cell-history,
    tr.followup-row-locked .btn-doc-eye {
        pointer-events: none !important;
        user-select: none !important;
        border-color: transparent !important;
        box-shadow: none !important;
        cursor: default !important;
    }

    /* Transparent background for text/number/date inputs when locked */
    tr.followup-row-locked input.excel-input,
    tr.followup-row-locked textarea.excel-work-details {
        background: transparent !important;
    }

    /* Hide History Buttons and Eye Icon When Row is Locked */
    tr.followup-row-locked .btn-cell-history,
    tr.followup-row-locked .btn-doc-eye {
        display: none !important;
    }

    /* Locked Appearance for Selects */
    tr.followup-row-locked select.payment-mode-select,
    tr.followup-row-locked select.status-select,
    tr.followup-row-locked select.excel-select,
    tr.followup-row-locked select {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: none !important;
        background-color: transparent !important;
        border-color: transparent !important;
        padding-right: 4px !important;
        font-weight: 800 !important;
    }

    /* Keep Action Buttons strictly interactive even in locked row */
    tr.followup-row-locked .sticky-action-td,
    tr.followup-row-locked .sticky-action-td *,
    tr.followup-row-locked .btn-row-action {
        pointer-events: auto !important;
        cursor: pointer !important;
    }

    tr.followup-row-unlocked {
        background-color: #f0f9ff !important;
        box-shadow: inset 0 0 0 2px #0284c7;
    }

    tr.followup-row-unlocked td {
        background-color: #f0f9ff !important;
    }

    tr.followup-row-unlocked input,
    tr.followup-row-unlocked select,
    tr.followup-row-unlocked textarea,
    tr.followup-row-unlocked .excel-input,
    tr.followup-row-unlocked .excel-select,
    tr.followup-row-unlocked .excel-date-input,
    tr.followup-row-unlocked .status-select,
    tr.followup-row-unlocked .payment-mode-select,
    tr.followup-row-unlocked .excel-work-details {
        background: #ffffff !important;
        border: 1.5px solid #0284c7 !important;
        border-radius: 6px !important;
        pointer-events: auto !important;
        user-select: auto !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
    }

    tr.followup-row-unlocked select {
        -webkit-appearance: menulist !important;
        -moz-appearance: menulist !important;
        appearance: auto !important;
    }

    tr.followup-row-unlocked input,
    tr.followup-row-unlocked textarea {
        cursor: text !important;
    }

    tr.followup-row-unlocked select,
    tr.followup-row-unlocked .btn-cell-history,
    tr.followup-row-unlocked .btn-doc-eye {
        cursor: pointer !important;
        pointer-events: auto !important;
        display: inline-flex !important;
    }

    /* Sub-service row mode toggle */
    tr.followup-row-locked .row-sub-view { display: block !important; }
    tr.followup-row-locked .row-sub-edit { display: none !important; }
    tr.followup-row-unlocked .row-sub-view { display: none !important; }
    tr.followup-row-unlocked .row-sub-edit { display: block !important; }

    /* Work Details & Pending Remark view/edit toggle (Minimized normal height by default) */
    .row-notes-view {
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 13px;
        color: #334155;
        line-height: 30px;
        height: 30px;
        padding: 0 4px;
        cursor: default;
        user-select: text;
    }
    tr.followup-row-locked .row-notes-view { display: block !important; }
    tr.followup-row-locked .row-notes-edit { display: none !important; }
    tr.followup-row-unlocked .row-notes-view { display: none !important; }
    tr.followup-row-unlocked .row-notes-edit { display: block !important; }

    /* Fast Entry Input Styles */
    .excel-input, .excel-select {
        width: 100%;
        font-size: 13.5px;
        padding: 5px 8px;
        border: 1px solid transparent;
        border-radius: 4px;
        background: transparent;
        color: #0f172a;
        outline: none;
        transition: all 0.15s ease;
        box-sizing: border-box;
    }

    /* Hide up/down number spin buttons on number inputs so digits have full space */
    .excel-input::-webkit-outer-spin-button,
    .excel-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .excel-input[type=number] {
        -moz-appearance: textfield;
    }

    .excel-input:hover, .excel-select:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }

    .excel-input:focus, .excel-select:focus {
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
    }

    .excel-work-details {
        width: 100%;
        min-height: 30px;
        font-size: 13px;
        padding: 5px 8px;
        border: 1px solid transparent;
        border-radius: 4px;
        background: transparent;
        color: #0f172a;
        resize: none;
        overflow-y: hidden;
        outline: none;
        line-height: 1.35;
        font-family: inherit;
        box-sizing: border-box;
    }

    .excel-work-details:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }

    .excel-work-details:focus {
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
    }

    /* Status Combobox Style */
    .status-combobox {
        cursor: pointer;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 4px 6px !important;
        text-align: center;
        border: 1.5px solid transparent !important;
    }

    .status-combobox:hover, .status-combobox:focus {
        border-color: #0284c7 !important;
    }

    /* Button Doc Eye */
    .btn-doc-eye {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 5px;
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .btn-doc-eye:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        transform: scale(1.05);
    }

    /* Empty State */
    .empty-state-box {
        padding: 48px 24px;
        text-align: center;
        background: #ffffff;
    }

    .empty-state-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 14px auto;
    }

    /* Required Documents Popup Modal */
    #docs-modal-overlay,
    .modal-overlay#docs-modal-overlay {
        position: fixed !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.75) !important;
        backdrop-filter: blur(6px) !important;
        -webkit-backdrop-filter: blur(6px) !important;
        z-index: 999999999 !important;
        display: none !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 16px !important;
        opacity: 0 !important;
        visibility: hidden !important;
        transition: opacity 0.2s ease, visibility 0.2s ease !important;
    }

    #docs-modal-overlay.open,
    .modal-overlay#docs-modal-overlay.open,
    #quick-notes-modal-overlay.open,
    .modal-overlay#quick-notes-modal-overlay.open {
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    /* Work Details & Notes Quick View Modal */
    #quick-notes-modal-overlay,
    .modal-overlay#quick-notes-modal-overlay {
        position: fixed !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.75) !important;
        backdrop-filter: blur(6px) !important;
        -webkit-backdrop-filter: blur(6px) !important;
        z-index: 999999999 !important;
        display: none !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 16px !important;
        opacity: 0 !important;
        visibility: hidden !important;
        transition: opacity 0.2s ease, visibility 0.2s ease !important;
    }

    .btn-doc-eye i {
        pointer-events: none;
    }

    .docs-modal-card {
        background: #ffffff;
        border-radius: 14px;
        max-width: 580px;
        width: 100%;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        border: 1.5px solid #cbd5e1;
        animation: modalScaleIn 0.18s ease-out;
    }

    @keyframes modalScaleIn {
        from { transform: scale(0.96); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .docs-modal-header {
        background: #0f172a;
        color: #ffffff;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .docs-modal-body {
        padding: 18px;
        overflow-y: auto;
    }

    .docs-modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 10px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .modal-close-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 20px;
        cursor: pointer;
        line-height: 1;
        padding: 4px;
        transition: color 0.15s ease;
    }

    .modal-close-btn:hover {
        color: #ffffff;
    }
</style>

<div class="followup-container">

    @include('partials.services_catalog_bar', ['services' => $activeServices])

    <!-- Top Header & Date Navigation Bar -->
    <div class="followup-nav-bar">
        <div class="followup-title-block">
            <h1>
                <i class="fa-solid fa-bell" style="color: #0284c7;"></i>
                Reminders Desk
            </h1>
            <p>
                @if($mode === 'due_today')
                    <span style="color: #dc2626; font-weight: 700;">
                        <i class="fa-solid fa-triangle-exclamation"></i> Overdue ({{ $overdueCount }})
                    </span>
                    <span style="color: #94a3b8; margin: 0 6px;">+</span>
                    <span style="color: #16a34a; font-weight: 700;">
                        <i class="fa-solid fa-bolt"></i> Today ({{ $todayCount }}) &mdash; {{ \Carbon\Carbon::parse($today)->format('d M Y') }}
                    </span>
                @elseif($mode === 'overdue')
                    <span style="color: #dc2626; font-weight: 700;">
                        <i class="fa-solid fa-triangle-exclamation"></i> Overdue Reminders (Pending from past dates)
                    </span>
                @elseif($mode === 'all')
                    <span style="color: #0284c7; font-weight: 700;">
                        <i class="fa-solid fa-list-check"></i> All Scheduled Reminders
                    </span>
                @elseif($selectedDate === $today)
                    <span style="color: #16a34a; font-weight: 700;">
                        <i class="fa-solid fa-circle-check"></i> Today's Reminders ({{ \Carbon\Carbon::parse($today)->format('d M Y') }})
                    </span>
                @elseif($selectedDate === $tomorrow)
                    <span style="color: #0284c7; font-weight: 700;">
                        <i class="fa-regular fa-clock"></i> Tomorrow's Reminders ({{ \Carbon\Carbon::parse($tomorrow)->format('d M Y') }})
                    </span>
                @else
                    <span style="color: #475569; font-weight: 700;">
                        <i class="fa-solid fa-calendar-day"></i> Date: {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}
                    </span>
                @endif
            </p>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
            <!-- Quick Date Pills (Overdue & Today, Tomorrow, All) -->
            <div class="date-pills-group">
                <!-- Combined Overdue & Today Pill (Default) -->
                @php
                    $isDueTodayActive = $mode === 'due_today' || $mode === 'overdue' || (!$mode && $selectedDate === $today);
                @endphp
                <a href="{{ route('followups.index', ['mode' => 'due_today']) }}"
                   class="date-pill-btn {{ $isDueTodayActive ? 'active' : '' }}"
                   title="Overdue ({{ $overdueCount }}) + Today ({{ $todayCount }}) Reminders">
                    <i class="fa-solid fa-bell" style="color: {{ $isDueTodayActive ? '#fff' : '#0284c7' }};"></i> Overdue &amp; Today
                    <span class="date-pill-badge" style="background: {{ $isDueTodayActive ? 'rgba(255,255,255,0.3)' : '#e0f2fe' }}; color: {{ $isDueTodayActive ? '#fff' : '#0369a1' }};">{{ $overdueCount + $todayCount }}</span>
                </a>

                <!-- Tomorrow Pill -->
                <a href="{{ route('followups.index', ['date' => $tomorrow]) }}"
                   class="date-pill-btn {{ (!$mode && $selectedDate === $tomorrow) ? 'active' : '' }}"
                   title="Tomorrow's Reminders">
                    <i class="fa-regular fa-calendar-plus"></i> Tomorrow
                    <span class="date-pill-badge">{{ $tomorrowCount }}</span>
                </a>

                <!-- All Pill -->
                <a href="{{ route('followups.index', ['mode' => 'all']) }}"
                   class="date-pill-btn {{ $mode === 'all' ? 'active' : '' }}"
                   title="All Scheduled Reminders">
                    <i class="fa-solid fa-list-ul"></i> All
                    <span class="date-pill-badge">{{ $allCount }}</span>
                </a>
            </div>

            <!-- Custom Date Picker -->
            <div class="date-picker-wrapper" title="Pick a specific date to view reminders">
                <i class="fa-regular fa-calendar" style="color: #64748b; font-size: 13px;"></i>
                <input type="date" value="{{ $selectedDate ?? $today }}"
                       onchange="window.location.href = '{{ route('followups.index') }}?date=' + this.value;">
            </div>
        </div>
    </div>

    <!-- Summary Metrics Strip for the currently filtered items -->
    <div class="metrics-strip">
        <div class="metric-card">
            <div class="metric-icon" style="background: #e0f2fe; color: #0284c7;">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Scheduled Services</span>
                <span class="metric-value" id="card-total-count">{{ $totalCount }}</span>
            </div>
        </div>

        @php
            $canViewPayments = Auth::user()->isAdmin() || Auth::user()->hasPermission('payments.view');
        @endphp
        @if($canViewPayments)
        <div class="metric-card">
            <div class="metric-icon" style="background: #f1f5f9; color: #475569;">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Total Billed</span>
                <span class="metric-value font-mono" id="card-total-billed">₹ {{ number_format($totalBilled, 2) }}</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon" style="background: #f0fdf4; color: #16a34a;">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Total Received</span>
                <span class="metric-value font-mono" id="card-total-received" style="color: #166534;">₹ {{ number_format($totalReceived, 2) }}</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon" style="background: #fef2f2; color: #dc2626;">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="metric-info">
                <span class="metric-label">Remaining Balance</span>
                <span class="metric-value font-mono" id="card-total-remaining" style="color: {{ $totalRemaining > 0 ? '#b91c1c' : '#16a34a' }};">
                    ₹ {{ number_format($totalRemaining, 2) }}
                </span>
            </div>
        </div>
        @endif
    </div>

    <!-- Fast Entry Spreadsheet Table for Follow-ups -->
    <div class="sheet-card">
        <div class="sheet-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-table-list" style="color: #0284c7; font-size: 15px;"></i>
                <span style="font-size: 13.5px; font-weight: 800; color: #1e293b;">
                    @if($mode === 'due_today')
                        Overdue &amp; Today's Reminders
                    @elseif($selectedDate === $today && !$mode)
                        Today's Reminders
                    @elseif($selectedDate === $tomorrow && !$mode)
                        Tomorrow's Reminders
                    @elseif($mode === 'overdue')
                        Overdue Reminders
                    @elseif($mode === 'all')
                        All Scheduled Reminders
                    @else
                        Scheduled Reminders for {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}
                    @endif
                </span>
                <span id="followup-count-badge" class="badge" style="background: #e2e8f0; color: #334155; font-size: 11px; font-weight: 700; border-radius: 12px; padding: 2px 8px;">
                    {{ $totalCount }} Records
                </span>
                <div id="followup-filter-toolbar" style="display: inline-flex;"></div>
                <div style="position: relative; display: inline-flex; align-items: center; margin-left: 6px;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 9px; color: #94a3b8; font-size: 11px; pointer-events: none;"></i>
                    <input type="text" id="followup-instant-search" placeholder="Quick search rows (type to filter)..."
                           oninput="instantFilterFollowups(this.value)"
                           style="padding: 4px 10px 4px 28px; font-size: 11.5px; font-weight: 600; border: 1.5px solid #cbd5e1; border-radius: 6px; width: 230px; outline: none; background: #ffffff;">
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <!-- Quick Horizontal Scroll Controls -->
                <div style="display: inline-flex; align-items: center; gap: 4px; background: #e0f2fe; padding: 2px 5px; border-radius: 6px; border: 1px solid #bae6fd;">
                    <span style="font-size: 11px; font-weight: 700; color: #0369a1; margin-right: 2px;"><i class="fa-solid fa-arrows-left-right"></i> Scroll:</span>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="scrollSheetHorizontally(-350)" title="Scroll Left (डावीकडे सरकवा)" style="padding: 2px 8px; font-size: 11px; font-weight: 700; height: 26px; display: inline-flex; align-items: center; gap: 4px; background: #ffffff; color: #0369a1; border-color: #bae6fd; cursor: pointer;">
                        <i class="fa-solid fa-chevron-left"></i> Left
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="scrollSheetHorizontally(350)" title="Scroll Right (उजवीकडे सरकवा)" style="padding: 2px 8px; font-size: 11px; font-weight: 700; height: 26px; display: inline-flex; align-items: center; gap: 4px; background: #ffffff; color: #0369a1; border-color: #bae6fd; cursor: pointer;">
                        Right <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
                <div style="font-size: 11.5px; color: #64748b; font-weight: 600;">
                    <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Changes auto-save immediately
                </div>
            </div>
        </div>

        <!-- Top Synced Horizontal Scrollbar -->
        <div id="followupTopScrollbar" style="overflow-x: auto; overflow-y: hidden; height: 13px; background: #e2e8f0; border-bottom: 1.5px solid #cbd5e1; display: none;">
            <div id="followupTopScrollbarInner" style="height: 1px;"></div>
        </div>

        <div class="sheet-table-wrap">
            <table id="followup-sheet-table" class="sheet-table">
                <thead>
                    <tr>
                        <th style="min-width: 170px; width: 175px;">Customer (Name & Contact)</th>
                        <th style="min-width: 230px; width: 240px;">
                            <div class="excel-th-inner">
                                <span>Service & Sub Service</span>
                                <div style="display: inline-flex; align-items: center; gap: 4px;">
                                    <button type="button" class="excel-col-filter-btn" data-col="main_service" title="Filter by Main Service" style="width: auto; padding: 0 5px; gap: 3px;">
                                        <i class="fa-solid fa-filter" style="font-size: 9px;"></i> <span style="font-size: 9px; font-weight: 800;">MAIN</span>
                                    </button>
                                    <button type="button" class="excel-col-filter-btn" data-col="sub_service" title="Filter by Sub Service" style="width: auto; padding: 0 5px; gap: 3px;">
                                        <i class="fa-solid fa-filter" style="font-size: 9px;"></i> <span style="font-size: 9px; font-weight: 800;">SUB</span>
                                    </button>
                                </div>
                            </div>
                        </th>
                        <th style="text-align: center; min-width: 75px; width: 80px;">Days</th>
                        @if($canViewPayments)
                        <th style="text-align: right; min-width: 125px; width: 130px;">Rate (₹)</th>
                        <th style="text-align: right; min-width: 115px; width: 120px;">Received</th>
                        <th style="text-align: right; min-width: 120px; width: 125px;">Remaining</th>
                        <th style="text-align: center; min-width: 125px; width: 130px; color: #c084fc;">Payment Mode</th>
                        @endif
                        <th style="min-width: 160px;">Work Details</th>
                        <th style="min-width: 150px; width: 160px; color: #10b981;">Pending Remark</th>
                        <th style="min-width: 135px; width: 140px;">
                            <div class="excel-th-inner">
                                <span>Operator</span>
                                <button type="button" class="excel-col-filter-btn" data-col="operator" title="Filter by Operator">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th style="min-width: 130px; width: 135px;">
                            <div class="excel-th-inner">
                                <span>Follow-Up</span>
                                <button type="button" class="excel-col-filter-btn" data-col="followup_date" title="Filter by Follow-Up Date">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th class="sticky-status-th" style="text-align: center; min-width: 195px; width: 195px; max-width: 195px;">
                            <div class="excel-th-inner">
                                <span>Status</span>
                                <button type="button" class="excel-col-filter-btn" data-col="status" title="Filter by Status">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th class="sticky-action-th" style="text-align: center; min-width: 235px; width: 235px; max-width: 235px;">Actions & Quick Links</th>
                    </tr>
                </thead>
                <tbody id="followup-sheet-tbody">
                    @php $servicesByMain = $activeServices->groupBy('main_service_name'); @endphp
                    @forelse($applications as $app)
                        @php
                            $rate = (float) ($app->total_amount ?? $app->rate ?? 0);
                            $received = (float) ($app->received_amount ?? 0);
                            $rem = max(0, $rate - $received);
                            $cust = $app->customer;
                            $serv = $app->service;
                            $expDays = (int) ($serv?->expected_processing_days ?? 7);
                            $appDate = $app->follow_up_date ? \Carbon\Carbon::parse($app->follow_up_date)->format('Y-m-d') : '';
                            $opName = $app->assignedEmployee?->user?->name ?? ($app->assignedEmployee?->name ?? '');
                            $stVal = strtoupper(trim($app->work_status ?? 'PENDING'));
                            $mainName = trim($serv?->main_service_name ?? 'Service');
                            $subName = trim($app->sub_service ?? '');
                        @endphp
                        <tr id="row-app-{{ $app->id }}"
                            class="followup-row-locked"
                            data-app-id="{{ $app->id }}"
                            data-main_service="{{ $mainName }}"
                            data-sub_service="{{ $subName }}"
                            data-status="{{ $stVal }}"
                            data-operator="{{ strtoupper(trim($opName)) }}"
                            data-followup_date="{{ $appDate }}">
                            <!-- 1. Customer Name & Contact -->
                            <td style="padding: 6px 8px;">
                                @if($cust)
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 4px;">
                                        <a href="{{ route('customers.show', $cust->id) }}"
                                           class="cell-hover-preview"
                                           data-hover-title="Customer (ग्राहक माहिती)"
                                           data-hover-text="{{ $cust->name }} (Code: {{ $cust->customer_code }} • Mobile: {{ $cust->mobile }})"
                                           style="font-weight: 800; color: #0f172a; text-decoration: none; font-size: 13.5px; line-height: 1.25;"
                                           title="Open customer profile">
                                            {{ $cust->name }}
                                        </a>
                                        @if($cust->mobile)
                                            <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $cust->mobile) }}" target="_blank"
                                               style="color: #16a34a; font-size: 14px; text-decoration: none;" title="Send WhatsApp">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: #64748b; margin-top: 2px; flex-wrap: wrap;">
                                        <span style="font-family: var(--font-mono); font-weight: 700; color: #ea580c;">{{ $cust->customer_code }}</span>
                                        @if($cust->mobile)
                                            <strong style="color: #0f172a;">&bull; {{ $cust->mobile }}</strong>
                                        @endif
                                        @if($appDate && $appDate < $today && !in_array($stVal, ['COMPLETED', 'DELIVERED', 'READY']))
                                            <span style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-size: 9.5px; font-weight: 800; padding: 1px 5px; border-radius: 4px;">OVERDUE &bull; {{ \Carbon\Carbon::parse($appDate)->format('d M') }}</span>
                                        @elseif($appDate === $today)
                                            <span style="background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 9.5px; font-weight: 800; padding: 1px 5px; border-radius: 4px;">TODAY</span>
                                        @endif
                                    </div>
                                    @if($app->familyMember)
                                        <div style="margin-top: 4px;">
                                            <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;" title="Beneficiary: {{ $app->familyMember->name }} ({{ $app->familyMember->relation_label }})">
                                                <i class="fa-solid fa-users" style="font-size: 10px;"></i> For: {{ $app->familyMember->name }} ({{ $app->familyMember->relation_label }})
                                            </span>
                                        </div>
                                    @endif
                                @else
                                    <span style="color: #94a3b8; font-style: italic; font-size: 12.5px;">No Customer</span>
                                @endif
                            </td>

                            <!-- 2. Service & Sub Service -->
                            <td style="padding: 4px 6px; min-width: 185px;">
                                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 4px;">
                                    <div style="flex: 1; min-width: 0;">
                                        <div class="cell-hover-preview"
                                             data-hover-title="Main Service (मुख्य सेवा)"
                                             data-hover-text="{{ $serv?->main_service_name ?? 'Service' }}"
                                             style="font-weight: 700; color: #0f172a; font-size: 13.5px; line-height: 1.25; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $serv?->main_service_name ?? 'Service' }}
                                        </div>
                                        <div class="row-sub-view cell-hover-preview" id="sub_view_{{ $app->id }}"
                                             data-hover-title="Sub-Service (पोट-सेवा)"
                                             data-hover-text="{{ $app->sub_service ?: ($serv?->sub_service_name ?? '-') }}"
                                             style="font-size: 12.5px; font-weight: 600; color: #0284c7; margin-top: 2px;">
                                            {{ $app->sub_service ?: '-' }}
                                        </div>
                                        <div class="row-sub-edit" id="sub_edit_{{ $app->id }}" style="display: none; margin-top: 3px;">
                                            @php
                                                $siblings = $mainName ? ($servicesByMain[$mainName] ?? collect([$serv])) : collect([$serv]);
                                                $hasMatch = false;
                                            @endphp
                                            <select class="excel-select font-semibold sub-service-dropdown"
                                                    id="sub_service_{{ $app->id }}"
                                                    tabindex="-1"
                                                    style="width: 100%; font-size: 12.5px; height: 28px; padding: 2px 4px; border: 1.5px solid #0284c7; border-radius: 4px; color: #0369a1; font-weight: 700; background: #ffffff;"
                                                    onchange="onFollowupDeskSubServiceChange(this, {{ $app->id }})">
                                                @foreach($siblings as $sOpt)
                                                    @php
                                                        $isSelected = ($sOpt->id == $app->service_id || strcasecmp(trim($sOpt->sub_service_name), trim($app->sub_service ?? '')) === 0);
                                                        if ($isSelected) $hasMatch = true;
                                                    @endphp
                                                    <option value="{{ $sOpt->id }}"
                                                            data-sub-name="{{ $sOpt->sub_service_name }}"
                                                            data-price="{{ $sOpt->price }}"
                                                            data-days="{{ $sOpt->expected_processing_days ?? 7 }}"
                                                            {{ $isSelected ? 'selected' : '' }}>
                                                        {{ $sOpt->sub_service_name }} (₹{{ number_format($sOpt->price, 0) }})
                                                    </option>
                                                @endforeach
                                                @if(!$hasMatch && $app->sub_service)
                                                    <option value="" data-sub-name="{{ $app->sub_service }}" selected>{{ $app->sub_service }}</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 3px; flex-shrink: 0; margin-top: 2px;">
                                        <button type="button" class="btn-doc-eye" id="btn_doc_eye_{{ $app->id }}"
                                                onclick="openDocsModalForService({{ $serv?->id ?? 'null' }}, '{{ addslashes($serv?->main_service_name ?? '') }}', '{{ addslashes($app->sub_service ?? '') }}', {{ $expDays }}, {{ $rate }})"
                                                title="View Required Documents">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn-cell-history"
                                                onclick="openFieldHistory({{ $app->id }}, 'sub_service', event)"
                                                title="Sub Service Change History">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>

                            <!-- 3. Expected Days Badge -->
                            <td style="text-align: center; padding: 4px 6px; white-space: nowrap;">
                                <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 800; font-size: 11px; padding: 3px 7px; border-radius: 4px;">
                                    ⏱️ {{ $expDays }}d
                                </span>
                            </td>

                            @if($canViewPayments)
                            <!-- 4. Rate (₹) -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 4px;">
                                    <input type="number" step="0.01" class="excel-input font-mono font-bold"
                                           id="rate_{{ $app->id }}" value="{{ $rate }}"
                                           tabindex="-1"
                                           style="text-align: right; flex: 1; font-size: 13.5px;"
                                           oninput="calculateRowRemaining({{ $app->id }})"
                                           onchange="saveRowField({{ $app->id }}, 'rate', this.value)">
                                    <button type="button" class="btn-cell-history"
                                            onclick="openFieldHistory({{ $app->id }}, 'rate', event)"
                                            title="Rate Change History">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- 5. Received (₹) -->
                            <td>
                                <input type="number" step="0.01" class="excel-input font-mono font-bold"
                                       id="received_{{ $app->id }}" value="{{ $received }}"
                                       tabindex="-1"
                                       style="text-align: right; color: #166534; font-size: 13.5px;"
                                       oninput="calculateRowRemaining({{ $app->id }})"
                                       onchange="saveRowField({{ $app->id }}, 'received', this.value)">
                            </td>

                            <!-- 6. Remaining (₹) -->
                            <td>
                                <input type="text" class="excel-input font-mono font-bold"
                                       id="remaining_{{ $app->id }}"
                                       value="₹ {{ number_format($rem, 2) }}" readonly tabindex="-1"
                                       style="text-align: right; background: #f8fafc; color: {{ $rem > 0 ? '#b91c1c' : '#166534' }}; font-size: 13.5px;">
                            </td>

                            <!-- Payment Mode -->
                            <td style="padding: 4px 6px; text-align: center;">
                                <select id="payment_mode_{{ $app->id }}" class="excel-select font-bold payment-mode-select"
                                        data-app-id="{{ $app->id }}"
                                        data-prev="{{ $app->payment_mode ?: 'Pending' }}"
                                        style="font-size: 13px;"
                                        onchange="onGlobalPaymentModeChange(this, {{ $app->id }})"
                                        style="width: 100%; height: 32px; font-size: 12px; font-weight: 700; color: #4338ca; border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 2px 6px; cursor: pointer; background: #ffffff;"
                                        title="Payment Mode (Pending, Cash, Online, or Add Custom...)">
                                    <option value="Pending" {{ ($app->payment_mode ?: 'Pending') === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Cash" {{ ($app->payment_mode ?: 'Pending') === 'Cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="Online" {{ ($app->payment_mode ?: 'Pending') === 'Online' ? 'selected' : '' }}>Online</option>
                                    @if(!empty($app->payment_mode) && !in_array($app->payment_mode, ['Pending', 'Cash', 'Online']))
                                        <option value="{{ $app->payment_mode }}" selected>{{ $app->payment_mode }}</option>
                                    @endif
                                    <option value="__NEW_PAYMENT_MODE__" style="color: #0284c7; font-weight: 800;">➕ नवीन जोडा (Add New)...</option>
                                </select>
                            </td>
                            @endif

                            <!-- 7. Work Details (Minimized Normal by default) -->
                            <td style="padding: 4px 6px;">
                                <div class="row-notes-view cell-hover-preview" id="view_wd_{{ $app->id }}"
                                     data-hover-title="Work Details (कामाचा तपशील)"
                                     data-hover-text="{{ $app->work_details }}"
                                     title="{{ $app->work_details }}">{{ $app->work_details ?: '-' }}</div>
                                <div class="row-notes-edit">
                                    <textarea class="excel-work-details" id="work_details_{{ $app->id }}"
                                              placeholder="Notes / instructions..."
                                              rows="1" tabindex="-1"
                                              title="{{ $app->work_details }}"
                                              oninput="autoExpandWorkDetails(this)"
                                              onfocus="autoExpandWorkDetails(this)"
                                              onblur="minimizeWorkDetails(this)"
                                              onchange="saveRowField({{ $app->id }}, 'work_details', this.value)">{{ $app->work_details }}</textarea>
                                </div>
                            </td>

                            <!-- Pending Remark (Minimized Normal by default) -->
                            <td style="padding: 4px 6px;">
                                <div class="row-notes-view cell-hover-preview" id="view_pr_{{ $app->id }}"
                                     data-hover-title="Pending Remark (पेंडिंग रिमार्क)"
                                     data-hover-text="{{ $app->payment_remarks }}"
                                     title="{{ $app->payment_remarks }}">{{ $app->payment_remarks ?: '-' }}</div>
                                <div class="row-notes-edit">
                                    <textarea class="excel-work-details" id="payment_remarks_{{ $app->id }}"
                                              placeholder="Pending remark / notes..."
                                              rows="1" tabindex="-1"
                                              title="{{ $app->payment_remarks }}"
                                              oninput="autoExpandWorkDetails(this)"
                                              onfocus="autoExpandWorkDetails(this)"
                                              onblur="minimizeWorkDetails(this)"
                                              onchange="saveRowField({{ $app->id }}, 'payment_remarks', this.value)">{{ $app->payment_remarks }}</textarea>
                                </div>
                            </td>

                            <!-- 8. Operator (Filtered by service permission) -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 4px;">
                                    @php
                                        $allowedEmps = $employees->filter(function($emp) use ($app) {
                                            // Unrestricted employee
                                            if ($emp->services->isEmpty()) return true;
                                            // Matches this service ID
                                            if ($app->service_id && $emp->services->contains('id', $app->service_id)) return true;
                                            // Matches main service name
                                            if ($app->service && $emp->services->contains('main_service_name', $app->service->main_service_name)) return true;
                                            // Keep current assigned operator
                                            if ($app->assigned_employee_id && (int)$app->assigned_employee_id === (int)$emp->id) return true;
                                            return false;
                                        });
                                    @endphp
                                    <select class="excel-select font-semibold" id="operator_{{ $app->id }}" style="flex: 1;"
                                            tabindex="-1"
                                            onchange="saveRowField({{ $app->id }}, 'assigned_employee_id', this.value)">
                                        <option value="">-- Staff --</option>
                                        @foreach($allowedEmps as $emp)
                                            <option value="{{ $emp->id }}" {{ $app->assigned_employee_id == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->user?->name ?? 'Staff #' . $emp->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn-cell-history"
                                            onclick="openFieldHistory({{ $app->id }}, 'assigned_employee_id', event)"
                                            title="Operator Change History">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- 9. Follow-Up Date -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 4px;">
                                    <input type="date" class="excel-input" id="followup_{{ $app->id }}"
                                           value="{{ $appDate }}"
                                           tabindex="-1"
                                           style="font-size: 11.5px; font-weight: 600; color: #475569; flex: 1;"
                                           onchange="saveRowField({{ $app->id }}, 'follow_up_date', this.value)">
                                    <button type="button" class="btn-cell-history"
                                            onclick="openFieldHistory({{ $app->id }}, 'follow_up_date', event)"
                                            title="Follow-Up Date Change History">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- 10. Status (Sticky Right) -->
                            <td class="sticky-status-td" style="padding: 4px 6px;">
                                <div style="display: flex; align-items: center; gap: 4px;">
                                    <select class="excel-select font-bold status-select" style="flex: 1;"
                                            id="status_{{ $app->id }}"
                                            tabindex="-1"
                                            data-prev="{{ $app->work_status ?? 'PENDING' }}"
                                            onchange="onStatusSelectChange(this, {{ $app->id }})">
                                        @php
                                            $curSt = strtoupper(trim($app->work_status ?? 'PENDING'));
                                            $knownStatuses = [
                                                'IN_PROGRESS' => 'IN_PROGRESS',
                                                'PENDING' => 'PENDING',
                                                'INQUIRY' => 'INQUIRY',
                                                'RETURN' => 'RETURN',
                                                'WAITING FOR DOCS' => 'WAITING FOR DOCS',
                                                'SUBMITTED' => 'SUBMITTED',
                                                'READY' => 'READY',
                                                'DELIVERED' => 'DELIVERED',
                                                'REJECTED' => 'REJECTED',
                                            ];
                                        @endphp
                                        @if(!array_key_exists($curSt, $knownStatuses) && !empty($curSt))
                                            <option value="{{ $curSt }}" selected>{{ $curSt }}</option>
                                        @endif
                                        @foreach($knownStatuses as $stKey => $stLabel)
                                            <option value="{{ $stKey }}" {{ $curSt === $stKey ? 'selected' : '' }}>
                                                {{ $stLabel }}
                                            </option>
                                        @endforeach
                                        <option value="__NEW_CUSTOM__">➕ Custom Status...</option>
                                        <option value="__REORDER_STATUSES__">⇅ Reorder Sequence (क्रम बदला)...</option>
                                    </select>
                                    <button type="button" class="btn-cell-history"
                                            onclick="openFieldHistory({{ $app->id }}, 'work_status', event)"
                                            title="Status Change History">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- 11. Actions (Sticky Right: Edit, Apply, Tutorial, Receipt) -->
                            <td class="sticky-action-td" style="text-align: center; padding: 4px 6px;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: nowrap;">
                                    <!-- Edit Button (Toggles Inline Editing) -->
                                    <button type="button" id="btn-edit-followup-{{ $app->id }}"
                                            class="btn-row-action btn-row-edit"
                                            onclick="toggleEditFollowupRow({{ $app->id }})"
                                            title="Click to edit service details">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>

                                    <!-- Apply Button (Official Portal Link) -->
                                    @php
                                        $portalLink = $serv?->work_portal_link ?: ($serv?->service_portal_link ?: $serv?->portal_link);
                                        if (!$portalLink) {
                                            $pQuery = urlencode(($serv?->main_service_name ?? 'Service') . ' ' . ($app->sub_service ?? '') . ' online portal apply maharashtra');
                                            $portalLink = "https://www.google.com/search?q={$pQuery}";
                                        }
                                        $tutLink = $serv?->video_instruction_link;
                                        if (!$tutLink) {
                                            $tQuery = urlencode(($serv?->main_service_name ?? 'Service') . ' ' . ($app->sub_service ?? '') . ' online application tutorial form fill up');
                                            $tutLink = "https://www.youtube.com/results?search_query={$tQuery}";
                                        }
                                        $appDataJson = json_encode([
                                            'id' => $app->id,
                                            'application_number' => $app->application_number,
                                            'customer_name' => $cust?->name ?? 'Citizen',
                                            'customer_mobile' => $cust?->mobile ?? '',
                                            'main_service_name' => $serv?->main_service_name ?? 'Service',
                                            'sub_service' => $app->sub_service ?? '',
                                            'rate' => $rate,
                                            'received' => $received,
                                            'remaining' => $rem,
                                            'status' => $stVal,
                                            'operator' => $opName ?: 'Staff Desk',
                                            'formatted_date_time' => $app->created_at ? $app->created_at->format('d-m-Y h:i A') : '',
                                            'receipt_url' => route('applications.receipt', $app->id)
                                        ]);
                                    @endphp
                                    <a href="{{ $portalLink }}" target="_blank"
                                       class="btn-row-action btn-row-apply"
                                       title="Open Official Portal">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>

                                    <!-- Tutorial Button (YouTube Video Link) -->
                                    <a href="{{ $tutLink }}" target="_blank"
                                       class="btn-row-action btn-row-tutorial"
                                       title="Watch Tutorial Video">
                                        <i class="fa-solid fa-video"></i>
                                    </a>

                                    <!-- Receipt Button (Quick Thermal Modal) -->
                                    <button type="button" class="btn-row-action btn-row-receipt"
                                            onclick='window.showReceiptModal({!! $appDataJson !!})'
                                            title="View & Print Citizen Receipt (पावती)">
                                        <i class="fa-solid fa-receipt"></i>
                                    </button>

                                    <!-- Delete Button (Admin Only) -->
                                    @if(auth()->user()?->canDeleteServices())
                                        <form action="{{ route('applications.destroy', $app->id) }}" method="POST" style="display: inline-flex; margin: 0; padding: 0;"
                                              onsubmit="return confirm('Are you sure you want to delete application {{ $app->application_number }}? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-row-action btn-row-delete"
                                                    title="Delete Application (हटवा)">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <span id="saved-indicator-{{ $app->id }}" class="saved-pulse-badge" style="display: none;">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">
                                <div class="empty-state-box">
                                    <div class="empty-state-icon">
                                        <i class="fa-regular fa-calendar-xmark"></i>
                                    </div>
                                    <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: #1e293b;">
                                        No Reminders Scheduled For This Date
                                    </h4>
                                    <p style="margin: 6px 0 16px 0; font-size: 12.5px; color: #64748b;">
                                        @if($selectedDate === $today && !$mode)
                                            No pending reminders found for today ({{ \Carbon\Carbon::parse($today)->format('d M Y') }}).
                                        @else
                                            No reminders scheduled for the selected date ({{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}).
                                        @endif
                                    </p>
                                    <div style="display: flex; justify-content: center; gap: 8px;">
                                        <a href="{{ route('followups.index', ['date' => $today]) }}" class="btn btn-sm btn-primary">
                                            <i class="fa-solid fa-bolt"></i> View Today's Reminders
                                        </a>
                                        <a href="{{ route('followups.index', ['date' => $tomorrow]) }}" class="btn btn-sm btn-secondary">
                                            <i class="fa-regular fa-calendar-plus"></i> View Tomorrow's Reminders
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Sticky Floating Bottom Horizontal Scrollbar -->
        <div id="followupFloatingScrollbar" style="position: fixed; bottom: 0; left: 0; right: 0; background: #ffffff; border-top: 2px solid #0284c7; box-shadow: 0 -4px 12px rgba(0,0,0,0.15); z-index: 998; overflow-x: auto; overflow-y: hidden; height: 15px; display: none;">
            <div id="followupFloatingScrollbarInner" style="height: 1px;"></div>
        </div>
    </div>
</div>

<!-- WORK DETAILS & NOTES QUICK VIEW & COPY MODAL -->
<div id="quick-notes-modal-overlay" class="modal-overlay" style="display: none;" onclick="closeQuickNotesModal(event)">
    <div class="docs-modal-card" style="max-width: 600px; width: 92%; border-radius: 12px; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5); overflow: hidden; background: #ffffff;" onclick="event.stopPropagation()">
        <!-- Header -->
        <div class="docs-modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(56, 189, 248, 0.2); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-file-lines" id="quick-notes-icon"></i>
                </div>
                <div>
                    <h3 id="quick-notes-modal-title" style="margin: 0; font-size: 15px; font-weight: 700; color: #ffffff;">Work Details</h3>
                    <p id="quick-notes-modal-subtitle" style="margin: 2px 0 0 0; font-size: 11.5px; color: #94a3b8; font-weight: 500;">Double-click view & quick copy</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeQuickNotesModal()" title="Close (Esc)" style="background: none; border: none; color: #94a3b8; font-size: 24px; cursor: pointer; line-height: 1; padding: 2px 6px;">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="docs-modal-body" style="padding: 18px 20px;">
            <div style="margin-bottom: 8px; font-size: 12px; color: #64748b; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
                <span id="quick-notes-instruction-label">Full Content / संपूर्ण मजकूर (Select or Copy):</span>
                <span id="quick-notes-char-count" style="font-size: 11px; color: #0284c7; font-weight: 700;"></span>
            </div>
            <div id="quick-notes-content-box"
                 style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 14px 16px; font-size: 13.5px; line-height: 1.7; color: #0f172a; max-height: 380px; overflow-y: auto; white-space: pre-wrap; word-break: break-word; user-select: text; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);">
            </div>
            <textarea id="quick-notes-textarea"
                      placeholder="येथे कामाचा तपशील / मजकूर लिहा किंवा बदला..."
                      style="display: none; width: 100%; min-height: 160px; max-height: 380px; background: #ffffff; border: 2px solid #0284c7; border-radius: 8px; padding: 14px 16px; font-size: 13.5px; line-height: 1.7; color: #0f172a; resize: vertical; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; outline: none; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);"
                      oninput="updateQuickNotesCharCount()"></textarea>
        </div>

        <!-- Footer -->
        <div class="docs-modal-footer" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <button type="button" id="btn-copy-quick-notes" onclick="copyQuickNotesToClipboard(this)" class="btn btn-sm"
                        style="background: #16a34a; color: #ffffff; font-size: 13px; font-weight: 700; border: none; border-radius: 6px; padding: 8px 18px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s;"
                        title="Copy full text to clipboard">
                    <i class="fa-solid fa-copy"></i> <span>Copy All (सर्व कॉपी करा)</span>
                </button>
                <button type="button" id="btn-edit-quick-notes" onclick="toggleQuickNotesEditMode()" class="btn btn-sm"
                        style="background: #0284c7; color: #ffffff; font-size: 13px; font-weight: 700; border: none; border-radius: 6px; padding: 8px 18px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 2px rgba(2, 132, 199, 0.2);"
                        title="Edit text content">
                    <i class="fa-solid fa-pen-to-square"></i> <span>Edit (बदल करा)</span>
                </button>
                <button type="button" id="btn-save-quick-notes" onclick="saveQuickNotesContent()" class="btn btn-sm"
                        style="display: none; background: #0284c7; color: #ffffff; font-size: 13px; font-weight: 700; border: none; border-radius: 6px; padding: 8px 18px; align-items: center; gap: 8px; cursor: pointer; transition: all 0.2s; box-shadow: 0 1px 2px rgba(2, 132, 199, 0.2);"
                        title="Save changes to application">
                    <i class="fa-solid fa-floppy-disk"></i> <span>Save (जतन करा)</span>
                </button>
                <button type="button" id="btn-cancel-quick-notes" onclick="cancelQuickNotesEditMode()" class="btn btn-sm"
                        style="display: none; font-size: 12.5px; font-weight: 600; padding: 7px 14px; border-radius: 6px; background: #e2e8f0; border: none; color: #475569; cursor: pointer;"
                        title="Cancel editing">
                    <span>रद्द करा</span>
                </button>
            </div>
            <button type="button" onclick="closeQuickNotesModal()" class="btn btn-sm btn-secondary"
                    style="font-size: 12.5px; font-weight: 600; padding: 7px 16px; border-radius: 6px; background: #e2e8f0; border: none; color: #334155; cursor: pointer;">
                Close (Esc)
            </button>
        </div>
    </div>
</div>

<!-- Datalist for Status Combobox -->
<datalist id="status-datalist">
    <option value="PENDING">Pending</option>
    <option value="IN_PROGRESS">In Progress</option>
    <option value="READY">Ready</option>
    <option value="DELIVERED">Delivered</option>
    <option value="COMPLETED">Completed</option>
    <option value="WAITING_FOR_DOCS">Waiting for Documents</option>
    <option value="REJECTED">Rejected</option>
</datalist>

<!-- Datalist for Payment Mode Combobox -->
<datalist id="global_payment_mode_options">
    @foreach($existingPaymentModes ?? ['Cash', 'Online', 'UPI', 'Google Pay', 'PhonePe', 'Cheque', 'Bank Transfer'] as $pmode)
        <option value="{{ $pmode }}">{{ $pmode }}</option>
    @endforeach
</datalist>

<!-- REQUIRED DOCUMENTS POPUP MODAL -->
<div id="docs-modal-overlay" class="modal-overlay" style="display: none;" onclick="closeDocsModal(event)">
    <div class="docs-modal-card" style="max-width: 500px;" onclick="event.stopPropagation()">
        <!-- Header -->
        <div class="docs-modal-header" style="background: #0f172a; color: #ffffff; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(2, 132, 199, 0.25); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <div>
                    <h3 id="modal-service-title" style="margin: 0; font-size: 15px; font-weight: 700; color: #ffffff;">Required Documents</h3>
                    <p id="modal-sub-service-title" style="margin: 2px 0 0 0; font-size: 11.5px; color: #94a3b8; font-weight: 500;">Required Documents Checklist</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeDocsModal()" title="Close" style="background: none; border: none; color: #94a3b8; font-size: 24px; cursor: pointer; line-height: 1;">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="docs-modal-body" style="padding: 16px 18px; max-height: 60vh; overflow-y: auto;">
            <!-- Documents Checklist Container -->
            <div id="modal-docs-container" class="docs-checklist-container">
                <!-- Populated dynamically via JS -->
            </div>
        </div>

        <!-- Footer -->
        <div class="docs-modal-footer" style="padding: 12px 18px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <button type="button" id="modal-btn-copy-docs" onclick="copyModalDocsToClipboard(this)" class="btn btn-sm"
                    style="background: #16a34a; color: #ffffff; font-size: 12.5px; font-weight: 700; border: none; border-radius: 6px; padding: 7px 16px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;"
                    title="Copy formatted checklist to paste on WhatsApp">
                <i class="fa-brands fa-whatsapp" style="font-size: 15px;"></i> Copy for WhatsApp
            </button>
            <button type="button" class="btn btn-sm btn-secondary" onclick="closeDocsModal()" style="font-weight: 700; font-size: 12.5px; padding: 7px 16px; border-radius: 6px;">
                Close
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Master Services Bootstrap
    window.MASTER_SERVICES = @json($activeServices);
    window.ALL_EMPLOYEES = @json($employees);

    function isEmployeeAllowedForService(emp, serviceId) {
        if (!emp) return false;
        const srvList = emp.services || [];
        if (!srvList || srvList.length === 0) return true; // Unrestricted staff
        if (serviceId) {
            const sId = parseInt(serviceId, 10);
            if (srvList.some(s => parseInt(s.id, 10) === sId)) return true;
        }
        return false;
    }

    function updateRowOperatorOptions(appId, serviceId) {
        const opSelect = document.getElementById(`operator_${appId}`);
        if (!opSelect || !window.ALL_EMPLOYEES) return;
        const curVal = opSelect.value;
        const sId = serviceId ? parseInt(serviceId, 10) : null;

        let html = '<option value="">-- Staff --</option>';
        window.ALL_EMPLOYEES.forEach(emp => {
            const isAllowed = isEmployeeAllowedForService(emp, sId);
            const isSelected = (curVal && parseInt(emp.id, 10) === parseInt(curVal, 10));

            if (isAllowed || isSelected || !sId) {
                const name = (emp.user && emp.user.name) ? emp.user.name : (emp.name || 'Staff #' + emp.id);
                html += `<option value="${emp.id}" ${isSelected ? 'selected' : ''}>${name}</option>`;
            }
        });
        opSelect.innerHTML = html;
    }

    document.addEventListener('DOMContentLoaded', function () {
        initStoredGlobalPaymentModes();
        // Apply status colors to all status selectors
        document.querySelectorAll('.status-select, .status-combobox').forEach(el => applyStatusInputStyle(el));

        // Initialize all work details & remarks as minimized by default
        document.querySelectorAll('.excel-work-details').forEach(el => minimizeWorkDetails(el));

        // Initialize Excel Column Filter
        if (window.ExcelTableFilter) {
            window.followupFilter = new ExcelTableFilter({
                table: '#followup-sheet-table',
                rowSelector: '#followup-sheet-tbody tr[data-app-id]',
                clearBtnContainer: '#followup-filter-toolbar',
                columns: {
                    'main_service': { label: 'Main Service', type: 'text' },
                    'sub_service': { label: 'Sub Service', type: 'text' },
                    'operator': { label: 'Operator', type: 'text' },
                    'followup_date': { label: 'Follow-Up Date', type: 'date' },
                    'status': { label: 'Status', type: 'text' }
                },
                onFilterChange: function({ visibleCount, totalCount, activeFilterCount }) {
                    recalculateFollowupMetrics();
                }
            });
        }
    });

    // Auto-expand textarea on focus / typing (up to 160px max)
    function autoExpandWorkDetails(el) {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.min(Math.max(28, el.scrollHeight), 160) + 'px';
        el.title = el.value;
    }

    // Minimize textarea on blur / lock (compact normal single-line height)
    function minimizeWorkDetails(el) {
        if (!el) return;
        el.style.height = '28px';
    }

    // Dynamic styling for status select/input
    function applyStatusInputStyle(el) {
        if (!el) return;
        const val = (el.value || '').toUpperCase().trim();
        let bg = '#f1f5f9', color = '#475569', border = '#cbd5e1';

        if (val.includes('PENDING') || val.includes('WAITING') || val.includes('NEW')) {
            bg = '#fef3c7'; color = '#92400e'; border = '#fcd34d';
        } else if (val.includes('PROGRESS') || val.includes('PROCESS') || val.includes('SUBMIT')) {
            bg = '#e0f2fe'; color = '#0369a1'; border = '#7dd3fc';
        } else if (val.includes('READY')) {
            bg = '#ede9fe'; color = '#6d28d9'; border = '#c4b5fd';
        } else if (val.includes('DELIVERED') || val.includes('COMPLETED') || val.includes('SUCCESS') || val.includes('APPROVED')) {
            bg = '#dcfce7'; color = '#166534'; border = '#86efac';
        } else if (val.includes('REJECT') || val.includes('CANCEL')) {
            bg = '#fee2e2'; color = '#991b1b'; border = '#fca5a5';
        } else {
            bg = '#f3e8ff'; color = '#6b21a8'; border = '#d8b4fe';
        }

        el.style.backgroundColor = bg;
        el.style.color = color;
        el.style.borderColor = border;
    }

    // Handle single-click status change and custom status addition
    function onStatusSelectChange(selectEl, appId) {
        if (!selectEl) return;
        if (selectEl.value === '__REORDER_STATUSES__') {
            selectEl.value = selectEl.dataset.prev || 'PENDING';
            applyStatusInputStyle(selectEl);
            if (typeof openStatusReorderModal === 'function') openStatusReorderModal();
            return;
        }
        if (selectEl.value === '__NEW_CUSTOM__') {
            const custom = prompt('Enter custom status name:');
            if (custom && custom.trim()) {
                const clean = custom.trim().toUpperCase();
                let opt = Array.from(selectEl.options).find(o => o.value === clean);
                if (!opt) {
                    opt = document.createElement('option');
                    opt.value = clean;
                    opt.textContent = clean;
                    selectEl.insertBefore(opt, selectEl.options[selectEl.options.length - 1]);
                }
                selectEl.value = clean;
                if (typeof addGlobalCustomStatus === 'function') addGlobalCustomStatus(clean);
            } else {
                selectEl.value = selectEl.dataset.prev || 'PENDING';
                applyStatusInputStyle(selectEl);
                return;
            }
        }
        selectEl.dataset.prev = selectEl.value;
        applyStatusInputStyle(selectEl);
        saveRowField(appId, 'work_status', selectEl.value);
    }

    // Real-time calculation of remaining balance for a row
    function calculateRowRemaining(appId) {
        const rateEl = document.getElementById(`rate_${appId}`);
        const recvEl = document.getElementById(`received_${appId}`);
        const remEl = document.getElementById(`remaining_${appId}`);
        if (!rateEl || !recvEl || !remEl) return;

        const rate = parseFloat(rateEl.value) || 0;
        const recv = parseFloat(recvEl.value) || 0;
        const rem = Math.max(0, rate - recv);

        remEl.value = '₹ ' + rem.toFixed(2);
        remEl.style.color = rem > 0 ? '#b91c1c' : '#166534';

        recalculateFollowupMetrics();
    }

    function onFollowupDeskSubServiceChange(selectEl, appId) {
        const selectedOpt = selectEl.selectedOptions[0];
        if (!selectedOpt) return;

        const newSubName = selectedOpt.getAttribute('data-sub-name') || selectedOpt.text.split('(')[0].trim();
        const newPrice = parseFloat(selectedOpt.getAttribute('data-price') || 0);
        const newDays = parseInt(selectedOpt.getAttribute('data-days') || 7);
        const newServiceId = selectedOpt.value;

        // 1. Update the Rate input with new service rate ("update vava rate new service nusar")
        const rateInput = document.getElementById(`rate_${appId}`);
        if (rateInput && !isNaN(newPrice)) {
            rateInput.value = newPrice;
            calculateRowRemaining(appId);
        }

        // 2. Update expected days badge
        const row = document.getElementById(`row-app-${appId}`);
        if (row) {
            row.dataset.sub_service = newSubName;
            if (newServiceId) row.dataset.service_id = newServiceId;
            const daysBadge = row.querySelector('td:nth-child(3) .badge');
            if (daysBadge) {
                daysBadge.innerHTML = `⏱️ ${newDays}d`;
            }
        }

        // 3. Update view text
        const viewSub = document.getElementById(`sub_view_${appId}`);
        if (viewSub) {
            viewSub.textContent = newSubName;
        }

        // 4. Update the doc eye button
        const eyeBtn = document.getElementById(`btn_doc_eye_${appId}`);
        if (eyeBtn && newServiceId) {
            const srv = window.MASTER_SERVICES ? window.MASTER_SERVICES.find(s => s.id == newServiceId) : null;
            if (srv) {
                eyeBtn.onclick = function() {
                    openDocsModalForService(srv.id, srv.main_service_name, srv.sub_service_name, newDays, newPrice);
                };
            }
        }

        // 5. Update operator dropdown for new service
        if (newServiceId) {
            updateRowOperatorOptions(appId, newServiceId);
        }

        // 6. Trigger auto-save
        saveRowField(appId, 'sub_service', newSubName);
    }

    function registerGlobalPaymentMode(mode) {
        if (!mode) return;
        const val = mode.trim();
        if (!val || val === '__NEW_PAYMENT_MODE__') return;

        let storedModes = [];
        try {
            const stored = localStorage.getItem('maha_eseva_custom_payment_modes');
            if (stored) storedModes = JSON.parse(stored);
        } catch(e) {}

        if (!storedModes.some(m => m.toLowerCase() === val.toLowerCase())) {
            storedModes.push(val);
            try {
                localStorage.setItem('maha_eseva_custom_payment_modes', JSON.stringify(storedModes));
            } catch(e) {}
        }
    }

    function onGlobalPaymentModeChange(selectEl, appId) {
        if (!selectEl) return;
        if (selectEl.value === '__NEW_PAYMENT_MODE__') {
            const custom = prompt('नवीन Payment Mode चे नाव टाका (उदा. PhonePe, Google Pay, Cheque, UPI):');
            if (custom && custom.trim()) {
                const clean = custom.trim();
                registerGlobalPaymentMode(clean);

                // Add option to all payment mode selects on page
                document.querySelectorAll('.payment-mode-select').forEach(sel => {
                    const addOption = sel.querySelector('option[value="__NEW_PAYMENT_MODE__"]');
                    const exists = Array.from(sel.options).some(o => o.value.toLowerCase() === clean.toLowerCase());
                    if (!exists) {
                        const opt = document.createElement('option');
                        opt.value = clean;
                        opt.textContent = clean;
                        if (addOption) {
                            sel.insertBefore(opt, addOption);
                        } else {
                            sel.appendChild(opt);
                        }
                    }
                });

                selectEl.value = clean;
                selectEl.dataset.prev = clean;
                saveRowField(appId, 'payment_mode', clean);
            } else {
                selectEl.value = selectEl.dataset.prev || 'Cash';
                return;
            }
        } else {
            selectEl.dataset.prev = selectEl.value;
            saveRowField(appId, 'payment_mode', selectEl.value);
        }
    }

    function initStoredGlobalPaymentModes() {
        let customList = [];
        try {
            const stored = localStorage.getItem('maha_eseva_custom_payment_modes');
            if (stored) customList = JSON.parse(stored);
        } catch(e) {}
        if (!Array.isArray(customList) || customList.length === 0) return;

        document.querySelectorAll('.payment-mode-select').forEach(sel => {
            const currentVal = sel.value;
            const addOption = sel.querySelector('option[value="__NEW_PAYMENT_MODE__"]');
            customList.forEach(m => {
                const exists = Array.from(sel.options).some(o => o.value.toLowerCase() === m.toLowerCase());
                if (!exists) {
                    const opt = document.createElement('option');
                    opt.value = m;
                    opt.textContent = m;
                    if (addOption) {
                        sel.insertBefore(opt, addOption);
                    } else {
                        sel.appendChild(opt);
                    }
                }
            });
            sel.value = currentVal;
        });
    }

    // Save individual field on change (Auto-save)
    function saveRowField(appId, field, value) {
        const row = document.getElementById(`row-app-${appId}`);
        if (!row) return;

        const rateEl = document.getElementById(`rate_${appId}`);
        const receivedEl = document.getElementById(`received_${appId}`);
        const paymentModeEl = document.getElementById(`payment_mode_${appId}`);
        const rate = rateEl ? parseFloat(rateEl.value || 0) : null;
        const received = receivedEl ? parseFloat(receivedEl.value || 0) : null;
        const paymentMode = paymentModeEl ? (paymentModeEl.value?.trim() || null) : null;
        const workDetails = document.getElementById(`work_details_${appId}`)?.value || null;
        const paymentRemarks = document.getElementById(`payment_remarks_${appId}`)?.value || null;
        const operatorId = document.getElementById(`operator_${appId}`)?.value || null;
        const followUpDate = document.getElementById(`followup_${appId}`)?.value || null;
        const statusVal = document.getElementById(`status_${appId}`)?.value || 'PENDING';

        const subSelect = document.getElementById(`sub_service_${appId}`);
        const subOpt = subSelect ? subSelect.selectedOptions[0] : null;
        const subService = subOpt ? (subOpt.getAttribute('data-sub-name') || subOpt.text.split('(')[0].trim()) : (document.getElementById(`sub_view_${appId}`)?.textContent || '').trim();
        const serviceId = subOpt ? (subOpt.value || null) : (row?.dataset.service_id || null);

        // Update dataset for instant filter evaluation
        if (subService) row.dataset.sub_service = subService;
        if (serviceId) row.dataset.service_id = serviceId;
        if (field === 'assigned_employee_id') {
            const opSel = document.getElementById(`operator_${appId}`);
            const opTxt = opSel?.selectedOptions[0]?.textContent?.trim() || '';
            row.dataset.operator = (opTxt.startsWith('--') ? '' : opTxt).toUpperCase();
        } else if (field === 'follow_up_date') {
            row.dataset.followup_date = followUpDate || '';
        } else if (field === 'work_status' || field === 'status') {
            row.dataset.status = (statusVal || '').trim().toUpperCase();
        }

        const payload = {
            application_id: appId,
            service_id: serviceId || null,
            sub_service: subService || null,
            work_details: workDetails,
            payment_remarks: paymentRemarks,
            assigned_employee_id: operatorId,
            follow_up_date: followUpDate,
            work_status: statusVal
        };
        if (rate !== null) payload.rate = rate;
        if (received !== null) payload.received = received;
        if (paymentModeEl) payload.payment_mode = paymentMode;

        fetch('{{ route("fast_entry.update_service_row") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                // Visual subtle confirmation
                row.style.transition = 'background-color 0.3s ease';
                row.style.backgroundColor = '#ecfdf5';
                setTimeout(() => { row.style.backgroundColor = ''; }, 600);

                if (res.data && res.data.sub_service) {
                    const viewSub = document.getElementById(`sub_view_${appId}`);
                    if (viewSub) viewSub.textContent = res.data.sub_service;
                }

                const viewWd = document.getElementById(`view_wd_${appId}`);
                if (viewWd && workDetails !== null) {
                    viewWd.textContent = workDetails.trim() || '-';
                    viewWd.title = workDetails;
                }
                const viewPr = document.getElementById(`view_pr_${appId}`);
                if (viewPr && paymentRemarks !== null) {
                    viewPr.textContent = paymentRemarks.trim() || '-';
                    viewPr.title = paymentRemarks;
                }

                if (window.followupFilter) {
                    window.followupFilter.refresh();
                } else {
                    recalculateFollowupMetrics();
                }
            } else {
                alert('Error updating row: ' + (res.message || 'Unknown error'));
            }
        })
        .catch(err => {
            console.error('Save error:', err);
        });
    }

    // Toggle Edit / Save Mode for a Follow-up row
    function toggleEditFollowupRow(appId) {
        const row = document.getElementById(`row-app-${appId}`);
        const btn = document.getElementById(`btn-edit-followup-${appId}`);
        if (!row || !btn) return;

        const isLocked = row.classList.contains('followup-row-locked');
        if (isLocked) {
            // Unlock row for editing
            row.classList.remove('followup-row-locked');
            row.classList.add('followup-row-unlocked');

            btn.className = 'btn-row-action btn-row-done';
            btn.innerHTML = '<i class="fa-solid fa-check"></i>';
            btn.title = 'Save and Lock this service row';

            row.querySelectorAll('input, select, textarea').forEach(el => {
                el.removeAttribute('tabindex');
            });

            const rateInput = document.getElementById(`rate_${appId}`);
            if (rateInput) {
                rateInput.focus();
                rateInput.select();
            }
        } else {
            // Save and lock row
            saveFollowupRowAndLock(appId);
        }
    }

    function saveFollowupRowAndLock(appId) {
        const row = document.getElementById(`row-app-${appId}`);
        const btn = document.getElementById(`btn-edit-followup-${appId}`);
        if (!row) return;

        // Persist row to backend
        saveRowField(appId, 'all', null);

        // Synchronize view text & minimize textareas
        const wdInput = document.getElementById(`work_details_${appId}`);
        const prInput = document.getElementById(`payment_remarks_${appId}`);
        const viewWd = document.getElementById(`view_wd_${appId}`);
        const viewPr = document.getElementById(`view_pr_${appId}`);
        if (wdInput) {
            minimizeWorkDetails(wdInput);
            if (viewWd) {
                viewWd.textContent = wdInput.value.trim() || '-';
                viewWd.title = wdInput.value;
            }
        }
        if (prInput) {
            minimizeWorkDetails(prInput);
            if (viewPr) {
                viewPr.textContent = prInput.value.trim() || '-';
                viewPr.title = prInput.value;
            }
        }

        // Lock row back (returns to minimized view)
        row.classList.remove('followup-row-unlocked');
        row.classList.add('followup-row-locked');

        row.querySelectorAll('input, select, textarea').forEach(el => {
            el.setAttribute('tabindex', '-1');
        });

        if (btn) {
            btn.className = 'btn-row-action btn-row-edit';
            btn.innerHTML = '<i class="fa-solid fa-pencil"></i>';
            btn.title = 'Click to edit service details';
        }

        const ind = document.getElementById(`saved-indicator-${appId}`);
        if (ind) {
            ind.style.display = 'inline-flex';
            setTimeout(() => { ind.style.display = 'none'; }, 2000);
        }
    }

    // Mark as completed quick action
    function markServiceComplete(appId) {
        const statusInput = document.getElementById(`status_${appId}`);
        if (statusInput) {
            statusInput.value = 'COMPLETED';
            applyStatusInputStyle(statusInput);
            saveRowField(appId, 'work_status', 'COMPLETED');
        }
    }

    // Recalculate summary metrics across all visible rows
    function recalculateFollowupMetrics() {
        let totalBilled = 0;
        let totalReceived = 0;
        let count = 0;

        const allRows = document.querySelectorAll('#followup-sheet-tbody tr[data-app-id]');
        const totalOverall = allRows.length;

        allRows.forEach(row => {
            if (row.style.display === 'none') return;
            const appId = row.getAttribute('data-app-id');
            const rate = parseFloat(document.getElementById(`rate_${appId}`)?.value || 0);
            const recv = parseFloat(document.getElementById(`received_${appId}`)?.value || 0);
            totalBilled += rate;
            totalReceived += recv;
            count++;
        });

        const remaining = Math.max(0, totalBilled - totalReceived);

        const cardCount = document.getElementById('card-total-count');
        const cardBilled = document.getElementById('card-total-billed');
        const cardReceived = document.getElementById('card-total-received');
        const cardRemaining = document.getElementById('card-total-remaining');
        const countBadge = document.getElementById('followup-count-badge');

        if (cardCount) cardCount.textContent = count;
        if (cardBilled) cardBilled.textContent = '₹ ' + totalBilled.toLocaleString('en-IN', { minimumFractionDigits: 2 });
        if (cardReceived) cardReceived.textContent = '₹ ' + totalReceived.toLocaleString('en-IN', { minimumFractionDigits: 2 });
        if (cardRemaining) {
            cardRemaining.textContent = '₹ ' + remaining.toLocaleString('en-IN', { minimumFractionDigits: 2 });
            cardRemaining.style.color = remaining > 0 ? '#b91c1c' : '#166534';
        }
        if (countBadge) {
            countBadge.textContent = (count < totalOverall)
                ? `Showing ${count} of ${totalOverall}`
                : `${totalOverall} Records`;
        }
    }

    /* ========================================================================= */
    /* REQUIRED DOCUMENTS POPUP MODAL LOGIC                                      */
    /* ========================================================================= */
    let currentSelectedModalService = null;
    let currentModalDocs = [];

    function openDocsModalForService(serviceId, serviceName, subServiceName, expectedDays, rate) {
        const modal = document.getElementById('docs-modal-overlay');
        if (!modal) return;

        const service = (window.MASTER_SERVICES && serviceId) ? window.MASTER_SERVICES.find(s => s.id == serviceId) : null;
        renderModalServiceDetails(service, serviceName, subServiceName);

        modal.classList.add('open');
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('z-index', '999999999', 'important');
    }

    function renderModalServiceDetails(service, fallbackServiceName, subServiceName) {
        currentSelectedModalService = service;
        const titleEl = document.getElementById('modal-service-title');
        const subTitleEl = document.getElementById('modal-sub-service-title');
        const docsContainer = document.getElementById('modal-docs-container');

        const sName = service ? service.main_service_name : (fallbackServiceName || 'Service');
        const subName = subServiceName || (service ? service.sub_service_name : '');

        if (titleEl) titleEl.textContent = subName ? `${sName} - ${subName}` : sName;
        if (subTitleEl) subTitleEl.textContent = 'Required Documents Checklist';

        // Render Docs
        let docs = [];
        const rawDocs = service ? (service.required_documents_json || service.required_documents) : null;

        if (rawDocs) {
            if (Array.isArray(rawDocs)) {
                docs = rawDocs;
            } else if (typeof rawDocs === 'string') {
                try {
                    const parsed = JSON.parse(rawDocs);
                    if (Array.isArray(parsed)) docs = parsed;
                } catch (e) {
                    docs = rawDocs.split(/[\n,]+/).map(d => d.trim()).filter(Boolean);
                }
            }
        }
        currentModalDocs = docs;

        if (docsContainer) {
            if (docs.length > 0) {
                docsContainer.innerHTML = docs.map(doc => {
                    const docText = typeof doc === 'object' ? (doc.name || JSON.stringify(doc)) : doc;
                    return `
                        <div class="doc-check-item" style="display: flex; align-items: flex-start; gap: 10px; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px;">
                            <i class="fa-solid fa-circle-check" style="color: #16a34a; font-size: 16px; margin-top: 2px;"></i>
                            <span style="font-size: 13.5px; font-weight: 600; color: #1e293b; line-height: 1.4;">${docText}</span>
                        </div>
                    `;
                }).join('');
            } else {
                docsContainer.innerHTML = `
                    <div style="text-align: center; padding: 24px 10px; color: #64748b;">
                        <i class="fa-solid fa-file-circle-check" style="font-size: 32px; color: #94a3b8; margin-bottom: 8px; display: block;"></i>
                        <p style="margin: 0; font-size: 13.5px; font-weight: 600;">No specific documents required for this service.</p>
                    </div>
                `;
            }
        }
    }

    function copyModalDocsToClipboard(btn) {
        if (!currentModalDocs || currentModalDocs.length === 0) {
            alert('No documents available to copy.');
            return;
        }

        const titleEl = document.getElementById('modal-service-title');
        const title = titleEl ? titleEl.textContent.trim() : 'Service';

        let text = `📄 Required Documents Checklist\n`;
        text += `Service: ${title}\n\n`;
        currentModalDocs.forEach(doc => {
            const docName = typeof doc === 'object' ? (doc.name || JSON.stringify(doc)) : doc;
            text += `• ${docName}\n`;
        });
        const branchFooterName = @json(Auth::user()?->branch?->name ?? Auth::user()?->tenant?->name ?? 'Maha E-Seva Kendra');
        text += `\n${branchFooterName}`;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(onSuccess).catch(() => fallbackCopy(text));
        } else {
            fallbackCopy(text);
        }

        function fallbackCopy(str) {
            const ta = document.createElement('textarea');
            ta.value = str;
            ta.style.position = 'fixed';
            ta.style.left = '-999999px';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try {
                document.execCommand('copy');
                onSuccess();
            } catch (err) {
                alert('Failed to copy. Please copy manually.');
            }
            ta.remove();
        }

        function onSuccess() {
            if (btn) {
                const origHtml = btn.innerHTML;
                btn.innerHTML = `<i class="fa-solid fa-check"></i> Copied to Clipboard!`;
                btn.style.backgroundColor = '#059669';
                setTimeout(() => {
                    btn.innerHTML = origHtml;
                    btn.style.backgroundColor = '#16a34a';
                }, 2500);
            }
        }
    }

    function closeDocsModal(e) {
        if (!e || e.target === document.getElementById('docs-modal-overlay') || e.target.closest('.modal-close-btn') || e.target.classList.contains('btn-secondary')) {
            const modal = document.getElementById('docs-modal-overlay');
            if (modal) {
                modal.classList.remove('open');
                modal.style.setProperty('display', 'none', 'important');
                modal.style.setProperty('opacity', '0', 'important');
                modal.style.setProperty('visibility', 'hidden', 'important');
            }
        }
    }

    // Instant Live Search on typing without having to click any button
    let followupSearchTimer = null;
    function instantFilterFollowups(query) {
        clearTimeout(followupSearchTimer);
        followupSearchTimer = setTimeout(() => {
            const q = (query || '').toLowerCase().trim();
            const rows = document.querySelectorAll('#followup-sheet-tbody tr[data-app-id]');
            let visibleCount = 0;
            rows.forEach(r => {
                const txt = r.innerText.toLowerCase();
                const match = !q || txt.includes(q);
                r.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });
            const countBadge = document.getElementById('followup-count-badge');
            if (countBadge) countBadge.innerText = `${visibleCount} Records`;
            if (typeof recalculateFollowupMetrics === 'function') {
                recalculateFollowupMetrics();
            }
        }, 120);
    }

    // =========================================================================
    // HORIZONTAL SCROLL MANAGEMENT (Top bar, Floating bar, Quick Scroll buttons)
    // =========================================================================
    function scrollSheetHorizontally(amount) {
        const wrap = document.querySelector('.sheet-table-wrap');
        if (wrap) {
            wrap.scrollBy({ left: amount, behavior: 'smooth' });
        }
    }

    (function initFollowupHorizontalScrollbars() {
        const tableWrap = document.querySelector('.sheet-table-wrap');
        const table = document.getElementById('followup-sheet-table');
        const topScroll = document.getElementById('followupTopScrollbar');
        const topInner = document.getElementById('followupTopScrollbarInner');
        const floatScroll = document.getElementById('followupFloatingScrollbar');
        const floatInner = document.getElementById('followupFloatingScrollbarInner');

        if (!tableWrap || !table) return;

        function syncScrollWidths() {
            const scrollW = table.scrollWidth;
            const clientW = tableWrap.clientWidth;
            const needsScroll = scrollW > clientW + 5;

            if (topScroll && topInner) {
                topInner.style.width = scrollW + 'px';
                topScroll.style.display = needsScroll ? 'block' : 'none';
            }

            if (floatScroll && floatInner) {
                floatInner.style.width = scrollW + 'px';
                const rect = tableWrap.getBoundingClientRect();
                floatScroll.style.left = rect.left + 'px';
                floatScroll.style.width = rect.width + 'px';

                const tableBottom = rect.bottom;
                const tableTop = rect.top;
                const windowH = window.innerHeight;
                if (needsScroll && tableBottom > windowH && tableTop < windowH - 50) {
                    floatScroll.style.display = 'block';
                } else {
                    floatScroll.style.display = 'none';
                }
            }
        }

        let isSyncing = false;
        function syncScroll(source, targets) {
            if (isSyncing) return;
            isSyncing = true;
            targets.forEach(t => {
                if (t && t !== source) t.scrollLeft = source.scrollLeft;
            });
            isSyncing = false;
        }

        if (topScroll) {
            topScroll.addEventListener('scroll', () => syncScroll(topScroll, [tableWrap, floatScroll]));
        }
        if (tableWrap) {
            tableWrap.addEventListener('scroll', () => syncScroll(tableWrap, [topScroll, floatScroll]));
            tableWrap.addEventListener('wheel', (e) => {
                if (e.shiftKey) {
                    tableWrap.scrollLeft += e.deltaY;
                    e.preventDefault();
                }
            }, { passive: false });
        }
        if (floatScroll) {
            floatScroll.addEventListener('scroll', () => syncScroll(floatScroll, [tableWrap, topScroll]));
        }

        window.addEventListener('scroll', syncScrollWidths, { passive: true });
        window.addEventListener('resize', syncScrollWidths, { passive: true });
        setTimeout(syncScrollWidths, 300);
    })();

    // =========================================================================
    // INSTANT HOVER PREVIEW TOOLTIP FOR COMPRESSED TABLE COLUMNS
    // =========================================================================
    (function initCompressedCellHoverTooltip() {
        let tooltip = document.getElementById('erpGlobalHoverTooltip');
        if (!tooltip) {
            tooltip = document.createElement('div');
            tooltip.id = 'erpGlobalHoverTooltip';
            tooltip.innerHTML = '<div class="tooltip-title"></div><div class="tooltip-body"></div>';
            document.body.appendChild(tooltip);
        }

        const titleEl = tooltip.querySelector('.tooltip-title');
        const bodyEl = tooltip.querySelector('.tooltip-body');

        document.addEventListener('mouseover', function(e) {
            const target = e.target.closest('.cell-hover-preview, [data-hover-text]');
            if (!target) return;

            const text = (target.getAttribute('data-hover-text') || target.innerText || '').trim();
            if (!text || text === '-' || text === 'None' || text === 'No Customer') return;

            const title = target.getAttribute('data-hover-title') || 'Information';
            titleEl.innerHTML = `<i class="fa-solid fa-circle-info"></i> ${title}`;
            bodyEl.textContent = text;

            tooltip.classList.add('visible');

            const rect = target.getBoundingClientRect();
            let top = rect.bottom + 8;
            let left = rect.left;

            const tipRect = tooltip.getBoundingClientRect();
            if (left + tipRect.width > window.innerWidth - 16) {
                left = window.innerWidth - tipRect.width - 16;
            }
            if (left < 16) left = 16;

            if (top + tipRect.height > window.innerHeight - 16) {
                top = Math.max(16, rect.top - tipRect.height - 8);
            }

            tooltip.style.top = `${top}px`;
            tooltip.style.left = `${left}px`;
        });

        document.addEventListener('mouseout', function(e) {
            const target = e.target.closest('.cell-hover-preview, [data-hover-text]');
            if (target) {
                tooltip.classList.remove('visible');
            }
        });
    })();

    // Quick Notes & Work Details Viewer Modal Functions
    window.openQuickNotesModal = function(title, subtitle, content, isWorkDetails = true) {
        const overlay = document.getElementById('quick-notes-modal-overlay');
        if (!overlay) return;

        currentQuickNotesAppId = appId;
        currentQuickNotesField = fieldType;
        currentQuickNotesOriginalText = (content || '').trim();

        document.getElementById('quick-notes-modal-title').textContent = title || 'Work Details';
        document.getElementById('quick-notes-modal-subtitle').textContent = subtitle || 'Double-click view & quick edit / copy';

        const icon = document.getElementById('quick-notes-icon');
        if (icon) {
            icon.className = isWorkDetails ? 'fa-solid fa-file-lines' : 'fa-solid fa-comment-dollar';
        }

        exitQuickNotesEditModeUI();

        const box = document.getElementById('quick-notes-content-box');
        box.textContent = currentQuickNotesOriginalText || '(कोणताही तपशील भरलेला नाही / No details entered)';

        const textarea = document.getElementById('quick-notes-textarea');
        if (textarea) {
            textarea.value = currentQuickNotesOriginalText;
        }

        updateQuickNotesCharCount(currentQuickNotesOriginalText);

        const copyBtn = document.getElementById('btn-copy-quick-notes');
        if (copyBtn) {
            copyBtn.style.background = '#16a34a';
            copyBtn.innerHTML = '<i class="fa-solid fa-copy"></i> <span>Copy All (सर्व कॉपी करा)</span>';
            copyBtn.dataset.textToCopy = currentQuickNotesOriginalText;
            copyBtn.style.display = currentQuickNotesOriginalText ? 'inline-flex' : 'none';
        }

        const editBtn = document.getElementById('btn-edit-quick-notes');
        if (editBtn) {
            editBtn.style.display = 'inline-flex';
        }

        overlay.style.setProperty('display', 'flex', 'important');
        overlay.classList.add('open');

        setTimeout(() => {
            if (window.getSelection && currentQuickNotesOriginalText) {
                const range = document.createRange();
                range.selectNodeContents(box);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
            }
        }, 120);
    };

    window.updateQuickNotesCharCount = function(customText = null) {
        const textarea = document.getElementById('quick-notes-textarea');
        const isEditMode = textarea && textarea.style.display !== 'none';
        const text = customText !== null ? customText : (isEditMode ? textarea.value : (currentQuickNotesOriginalText || ''));
        const charCount = document.getElementById('quick-notes-char-count');
        if (charCount) {
            charCount.textContent = text ? `${text.length} अक्षरे (characters)` : '0 अक्षरे';
        }
    };

    window.toggleQuickNotesEditMode = function() {
        const box = document.getElementById('quick-notes-content-box');
        const textarea = document.getElementById('quick-notes-textarea');
        const editBtn = document.getElementById('btn-edit-quick-notes');
        const saveBtn = document.getElementById('btn-save-quick-notes');
        const cancelBtn = document.getElementById('btn-cancel-quick-notes');
        const copyBtn = document.getElementById('btn-copy-quick-notes');
        const instrLabel = document.getElementById('quick-notes-instruction-label');

        if (box) box.style.display = 'none';
        if (textarea) {
            textarea.style.display = 'block';
            textarea.value = currentQuickNotesOriginalText;
            textarea.focus();
            textarea.setSelectionRange(textarea.value.length, textarea.value.length);
        }

        if (editBtn) editBtn.style.display = 'none';
        if (copyBtn) copyBtn.style.display = 'none';
        if (saveBtn) {
            saveBtn.style.display = 'inline-flex';
            saveBtn.style.background = '#0284c7';
            saveBtn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> <span>Save (जतन करा)</span>';
            saveBtn.disabled = false;
        }
        if (cancelBtn) cancelBtn.style.display = 'inline-flex';
        if (instrLabel) instrLabel.textContent = 'Edit Content / मजकूर बदला:';

        updateQuickNotesCharCount();
    };

    window.exitQuickNotesEditModeUI = function() {
        const box = document.getElementById('quick-notes-content-box');
        const textarea = document.getElementById('quick-notes-textarea');
        const editBtn = document.getElementById('btn-edit-quick-notes');
        const saveBtn = document.getElementById('btn-save-quick-notes');
        const cancelBtn = document.getElementById('btn-cancel-quick-notes');
        const copyBtn = document.getElementById('btn-copy-quick-notes');
        const instrLabel = document.getElementById('quick-notes-instruction-label');

        if (box) box.style.display = 'block';
        if (textarea) textarea.style.display = 'none';
        if (editBtn) editBtn.style.display = 'inline-flex';
        if (saveBtn) saveBtn.style.display = 'none';
        if (cancelBtn) cancelBtn.style.display = 'none';
        if (copyBtn) copyBtn.style.display = currentQuickNotesOriginalText ? 'inline-flex' : 'none';
        if (instrLabel) instrLabel.textContent = 'Full Content / संपूर्ण मजकूर (Select or Copy):';
    };

    window.cancelQuickNotesEditMode = function() {
        exitQuickNotesEditModeUI();
        const box = document.getElementById('quick-notes-content-box');
        if (box) {
            box.textContent = currentQuickNotesOriginalText || '(कोणताही तपशील भरलेला नाही / No details entered)';
        }
        updateQuickNotesCharCount(currentQuickNotesOriginalText);
    };

    window.saveQuickNotesContent = function() {
        const textarea = document.getElementById('quick-notes-textarea');
        if (!textarea) return;
        const newText = textarea.value.trim();
        const saveBtn = document.getElementById('btn-save-quick-notes');

        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Saving...</span>';
        }

        currentQuickNotesOriginalText = newText;

        const appId = currentQuickNotesAppId;
        if (!appId) {
            finishSaveQuickNotesUI(newText);
            return;
        }

        // 1. Update DOM inputs & view previews
        if (currentQuickNotesField === 'work_details') {
            const inp = document.getElementById(`work_details_${appId}`);
            if (inp) inp.value = newText;
            const view = document.getElementById(`view_wd_${appId}`);
            if (view) {
                view.textContent = newText || '-';
                view.title = newText;
                view.dataset.hoverText = newText;
            }
        } else if (currentQuickNotesField === 'payment_remarks') {
            const inp = document.getElementById(`payment_remarks_${appId}`);
            if (inp) inp.value = newText;
            const view = document.getElementById(`view_pr_${appId}`);
            if (view) {
                view.textContent = newText || '-';
                view.title = newText;
                view.dataset.hoverText = newText;
            }
        }

        // 2. Trigger saveRowField to persist via AJAX
        if (typeof saveRowField === 'function') {
            saveRowField(appId, currentQuickNotesField, newText);
        }

        finishSaveQuickNotesUI(newText);
    };

    window.finishSaveQuickNotesUI = function(newText) {
        const saveBtn = document.getElementById('btn-save-quick-notes');
        if (saveBtn) {
            saveBtn.style.background = '#16a34a';
            saveBtn.innerHTML = '<i class="fa-solid fa-check"></i> <span>Saved! (जतन झाले)</span>';
        }

        const box = document.getElementById('quick-notes-content-box');
        if (box) {
            box.textContent = newText || '(कोणताही तपशील भरलेला नाही / No details entered)';
        }

        const copyBtn = document.getElementById('btn-copy-quick-notes');
        if (copyBtn) {
            copyBtn.dataset.textToCopy = newText;
            copyBtn.style.display = newText ? 'inline-flex' : 'none';
        }

        setTimeout(() => {
            exitQuickNotesEditModeUI();
            updateQuickNotesCharCount(newText);
        }, 600);
    };

    window.closeQuickNotesModal = function(e) {
        if (e && e.target && e.target !== e.currentTarget && !e.target.classList.contains('modal-close-btn')) {
            return;
        }
        const overlay = document.getElementById('quick-notes-modal-overlay');
        if (overlay) {
            overlay.classList.remove('open');
            overlay.style.setProperty('display', 'none', 'important');
        }
        exitQuickNotesEditModeUI();
    };

    window.copyQuickNotesToClipboard = function(btn) {
        const text = btn.dataset.textToCopy || document.getElementById('quick-notes-content-box').textContent;
        if (!text || text.includes('कोणताही तपशील भरलेला नाही')) return;

        navigator.clipboard.writeText(text).then(() => {
            btn.style.background = '#059669';
            btn.innerHTML = '<i class="fa-solid fa-check"></i> <span>Copied! (कॉपी झाले)</span>';
            setTimeout(() => {
                btn.style.background = '#16a34a';
                btn.innerHTML = '<i class="fa-solid fa-copy"></i> <span>Copy All (सर्व कॉपी करा)</span>';
            }, 2200);
        }).catch(() => {
            const box = document.getElementById('quick-notes-content-box');
            const range = document.createRange();
            range.selectNodeContents(box);
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);
            document.execCommand('copy');
            btn.innerHTML = '<i class="fa-solid fa-check"></i> <span>Copied! (कॉपी झाले)</span>';
        });
    };

    // Double-click on Work Details or Pending Remarks to view & copy/edit full content cleanly
    document.addEventListener('dblclick', function(e) {
        const row = e.target.closest('tr[id^="row-app-"]');
        if (!row) return;

        // Ignore double clicks on buttons, links, or select dropdowns
        if (e.target.closest('button, a, select')) return;

        const appId = row.dataset.appId || row.id.replace('row-app-', '');
        if (!appId) return;

        const mainSrv = row.dataset.main_service || '';
        const subSrv = row.dataset.sub_service || '';
        const srvName = (mainSrv ? mainSrv : '') + (subSrv ? ' ➔ ' + subSrv : '');

        const td = e.target.closest('td');
        if (e.target.closest('#view_wd_' + appId) || (td && td.querySelector(`#work_details_${appId}`))) {
            const wdInput = document.getElementById(`work_details_${appId}`);
            const viewWd = document.getElementById(`view_wd_${appId}`);
            let text = (wdInput ? wdInput.value : (viewWd ? viewWd.textContent : '')) || '';
            if (text.trim() === '-') text = '';
            openQuickNotesModal('Work Details (कामाचा तपशील)', srvName || 'Followup #' + appId, text, true, appId, 'work_details');
        } else if (e.target.closest('#view_pr_' + appId) || (td && td.querySelector(`#payment_remarks_${appId}`))) {
            const prInput = document.getElementById(`payment_remarks_${appId}`);
            const viewPr = document.getElementById(`view_pr_${appId}`);
            let text = (prInput ? prInput.value : (viewPr ? viewPr.textContent : '')) || '';
            if (text.trim() === '-') text = '';
            openQuickNotesModal('Pending Remark / Notes', srvName || 'Followup #' + appId, text, false, appId, 'payment_remarks');
        }
    });

    // Save quick notes on Ctrl+Enter while editing in modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
            const textarea = document.getElementById('quick-notes-textarea');
            if (textarea && textarea.style.display !== 'none' && textarea === document.activeElement) {
                e.preventDefault();
                saveQuickNotesContent();
            }
        }
    });

    // Escape key to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const notesOverlay = document.getElementById('quick-notes-modal-overlay');
            if (notesOverlay && notesOverlay.classList.contains('open')) {
                closeQuickNotesModal();
                return;
            }
            const docsOverlay = document.getElementById('docs-modal-overlay');
            if (docsOverlay && docsOverlay.classList.contains('open')) {
                closeDocsModal();
                return;
            }
        }
    });

    function refreshAllStatusDropdowns() {
        if (typeof getGlobalStatusOrder !== 'function') return;
        const ordered = getGlobalStatusOrder();
        document.querySelectorAll('.status-select').forEach(sel => {
            const curVal = (sel.value || sel.dataset.prev || 'PENDING').trim().toUpperCase();
            const list = Array.from(new Set([...ordered, curVal])).filter(Boolean);
            let html = '';
            list.forEach(st => {
                html += `<option value="${st}" ${st === curVal ? 'selected' : ''}>${st}</option>`;
            });
            html += `<option value="__NEW_CUSTOM__">➕ Custom Status...</option>`;
            html += `<option value="__REORDER_STATUSES__">⇅ Reorder Sequence (क्रम बदला)...</option>`;
            sel.innerHTML = html;
            sel.value = curVal;
            if (typeof applyStatusInputStyle === 'function') applyStatusInputStyle(sel);
        });
    }
    document.addEventListener('DOMContentLoaded', refreshAllStatusDropdowns);
</script>
@include('partials.status_reorder_modal')
@endpush
@endsection
