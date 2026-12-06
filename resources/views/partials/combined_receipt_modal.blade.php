<!-- Shared Combined Multi-Service Receipt Modal -->
<div id="combinedReceiptBackdrop" onclick="closeCombinedReceiptModal()" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(2px); z-index: 9998;"></div>
<div id="combinedReceiptModal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 95%; max-width: 780px; max-height: 90vh; background: #ffffff; border-radius: 14px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); border: 1.5px solid #cbd5e1; z-index: 9999; flex-direction: column; overflow: hidden;">
    <!-- Modal Header -->
    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-receipt" style="color: #38bdf8; font-size: 18px;"></i>
            <div>
                <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #ffffff;">Combined Service Receipt (एकत्रित पावती)</h3>
                <div id="combinedReceiptSubTitle" style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">Selected Services Summary</div>
            </div>
        </div>
        <button type="button" onclick="closeCombinedReceiptModal()" style="background: transparent; border: none; color: #ffffff; font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
    </div>

    <!-- Printable Receipt Body -->
    <div id="combinedReceiptPrintableArea" style="padding: 20px 24px; overflow-y: auto; max-height: 66vh; background: #ffffff;">
        <!-- Center & Customer Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
            <div>
                <div style="font-size: 18px; font-weight: 800; color: #0f172a;">
                    {{ Auth::user()?->branch?->name ?? Auth::user()?->tenant?->name ?? 'Maha E-Seva Kendra' }}
                </div>
                <div style="font-size: 12px; color: #475569; margin-top: 2px;">Official Customer Service Receipt</div>
            </div>
            <div style="text-align: right; font-size: 12px; color: #334155;">
                <div><strong>Date:</strong> <span id="cr-date"></span></div>
                <div><strong>Total Services:</strong> <span id="cr-count">0</span></div>
            </div>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 12.5px;">
            <div><strong>Customer:</strong> <span id="cr-cust-name" style="color: #0f172a; font-weight: 700;"></span></div>
            <div><strong>Code:</strong> <span id="cr-cust-code" style="font-family: var(--font-mono); color: #0284c7; font-weight: 700;"></span></div>
            <div><strong>Mobile:</strong> <span id="cr-cust-mobile" style="font-family: var(--font-mono); font-weight: 700;"></span></div>
        </div>

        <!-- Services Table -->
        <table style="width: 100%; border-collapse: collapse; font-size: 12.5px; margin-bottom: 16px;">
            <thead>
                <tr style="background: #f1f5f9; color: #1e293b; text-align: left;">
                    <th style="padding: 8px 10px; border: 1px solid #cbd5e1; width: 36px;">#</th>
                    <th style="padding: 8px 10px; border: 1px solid #cbd5e1;">SR Number</th>
                    <th style="padding: 8px 10px; border: 1px solid #cbd5e1;">Service &amp; Sub-Service</th>
                    <th style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: right;">Rate (₹)</th>
                    <th style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: right;">Received (₹)</th>
                    <th style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: right;">Remaining (₹)</th>
                </tr>
            </thead>
            <tbody id="cr-table-body"></tbody>
        </table>

        <!-- Totals Box -->
        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px;">
            <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 14px; text-align: right;">
                <div style="font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase;">Total Billed</div>
                <div id="cr-total-billed" style="font-size: 17px; font-weight: 800; color: #0f172a; font-family: var(--font-mono); margin-top: 2px;">₹ 0.00</div>
            </div>
            <div style="background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 10px 14px; text-align: right;">
                <div style="font-size: 11px; font-weight: 700; color: #166534; text-transform: uppercase;">Total Received</div>
                <div id="cr-total-received" style="font-size: 17px; font-weight: 800; color: #15803d; font-family: var(--font-mono); margin-top: 2px;">₹ 0.00</div>
            </div>
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 10px 14px; text-align: right;">
                <div style="font-size: 11px; font-weight: 700; color: #991b1b; text-transform: uppercase;">Balance Due</div>
                <div id="cr-total-remaining" style="font-size: 17px; font-weight: 800; color: #dc2626; font-family: var(--font-mono); margin-top: 2px;">₹ 0.00</div>
            </div>
        </div>
    </div>

    <!-- Modal Footer Actions -->
    <div style="padding: 12px 22px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <button type="button" onclick="closeCombinedReceiptModal()" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 13px; font-weight: 700; cursor: pointer;">
            बंद करा (Close)
        </button>
        <div style="display: flex; gap: 10px; align-items: center;">
            <button type="button" onclick="shareCombinedReceiptWhatsApp()" style="padding: 8px 16px; border-radius: 8px; border: none; background: #16a34a; color: #ffffff; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp Share
            </button>
            <button type="button" onclick="printCombinedReceipt()" style="padding: 8px 18px; border-radius: 8px; border: none; background: #0284c7; color: #ffffff; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-print"></i> Print Receipt
            </button>
        </div>
    </div>
</div>

<script>
let currentCombinedReceiptData = null;

function crEscapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

window.openCombinedReceiptModal = function(customerInfo, selectedApps) {
    if (!selectedApps || selectedApps.length === 0) {
        alert('कृपया एकत्रित पावतीसाठी किमान 1 किंवा अधिक सेवा (Checkbox) निवडा!');
        return;
    }

    const custName = (customerInfo && customerInfo.name) ? customerInfo.name : 'Customer';
    const custCode = (customerInfo && customerInfo.code) ? customerInfo.code : '-';
    const custMobile = (customerInfo && customerInfo.mobile) ? customerInfo.mobile : '';

    document.getElementById('cr-cust-name').textContent = custName;
    document.getElementById('cr-cust-code').textContent = custCode;
    document.getElementById('cr-cust-mobile').textContent = custMobile || '-';
    document.getElementById('cr-date').textContent = new Date().toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    document.getElementById('cr-count').textContent = selectedApps.length;
    document.getElementById('combinedReceiptSubTitle').textContent = `${selectedApps.length} Selected Service(s) for ${custName}`;

    let totalBilled = 0;
    let totalReceived = 0;
    let totalRemaining = 0;

    const tbody = document.getElementById('cr-table-body');
    tbody.innerHTML = selectedApps.map((app, idx) => {
        const rate = parseFloat(app.rate ?? app.total_amount ?? 0) || 0;
        const rec = parseFloat(app.received ?? app.received_amount ?? 0) || 0;
        const rem = Math.max(0, rate - rec);
        totalBilled += rate;
        totalReceived += rec;
        totalRemaining += rem;

        const mainSrv = app.main_service_name || app.service_name || 'Service';
        const subSrv = app.sub_service ? ` - ${app.sub_service}` : '';
        const benHtml = (app.beneficiary_name && app.beneficiary_name !== custName)
            ? `<div style="font-size: 11px; color: #0369a1; margin-top: 2px;">For: ${crEscapeHtml(app.beneficiary_name)}</div>`
            : '';

        return `<tr>
            <td style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: center;">${idx + 1}</td>
            <td style="padding: 8px 10px; border: 1px solid #cbd5e1; font-family: var(--font-mono); font-weight: 700; white-space: nowrap;">${crEscapeHtml(app.application_number || ('#' + app.id))}</td>
            <td style="padding: 8px 10px; border: 1px solid #cbd5e1;">
                <div style="font-weight: 700; color: #0f172a;">${crEscapeHtml(mainSrv + subSrv)}</div>
                ${benHtml}
            </td>
            <td style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: right; font-family: var(--font-mono); font-weight: 600;">₹ ${rate.toFixed(2)}</td>
            <td style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: right; font-family: var(--font-mono); font-weight: 700; color: #15803d;">₹ ${rec.toFixed(2)}</td>
            <td style="padding: 8px 10px; border: 1px solid #cbd5e1; text-align: right; font-family: var(--font-mono); font-weight: 700; color: ${rem > 0 ? '#dc2626' : '#15803d'};">₹ ${rem.toFixed(2)}</td>
        </tr>`;
    }).join('');

    document.getElementById('cr-total-billed').textContent = '₹ ' + totalBilled.toFixed(2);
    document.getElementById('cr-total-received').textContent = '₹ ' + totalReceived.toFixed(2);
    document.getElementById('cr-total-remaining').textContent = '₹ ' + totalRemaining.toFixed(2);

    currentCombinedReceiptData = {
        custName,
        custCode,
        custMobile,
        apps: selectedApps,
        totalBilled,
        totalReceived,
        totalRemaining
    };

    document.getElementById('combinedReceiptBackdrop').style.display = 'block';
    document.getElementById('combinedReceiptModal').style.display = 'flex';
};

function closeCombinedReceiptModal() {
    document.getElementById('combinedReceiptBackdrop').style.display = 'none';
    document.getElementById('combinedReceiptModal').style.display = 'none';
}

function printCombinedReceipt() {
    const content = document.getElementById('combinedReceiptPrintableArea')?.innerHTML;
    if (!content) return;
    const win = window.open('', '_blank', 'width=850,height=700');
    if (!win) {
        alert('Popup blocked! Please allow popups to print.');
        return;
    }
    win.document.write(`<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Combined Service Receipt</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 24px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; }
        @media print { body { margin: 10px; } }
    </style>
</head>
<body>${content}</body>
</html>`);
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); }, 250);
}

function shareCombinedReceiptWhatsApp() {
    if (!currentCombinedReceiptData) return;
    const d = currentCombinedReceiptData;
    const cleanPhone = (d.custMobile || '').replace(/[^0-9]/g, '');
    if (cleanPhone.length < 10) {
        alert('ग्राहकाचा वैध मोबाईल नंबर उपलब्ध नाही.');
        return;
    }

    const lines = d.apps.map((app, i) => {
        const srv = (app.main_service_name || app.service_name || 'Service') + (app.sub_service ? ' - ' + app.sub_service : '');
        const rate = parseFloat(app.rate ?? app.total_amount ?? 0) || 0;
        const rec = parseFloat(app.received ?? app.received_amount ?? 0) || 0;
        return `${i + 1}. ${srv} (${app.application_number || ''}) - Bill: ₹${rate.toFixed(0)}, Paid: ₹${rec.toFixed(0)}`;
    }).join('\n');

    const msg = `*{{ Auth::user()?->branch?->name ?? Auth::user()?->tenant?->name ?? 'Maha E-Seva Kendra' }}*\n` +
        `नमस्कार *${d.custName}*,\nतुमच्या खालील ${d.apps.length} सेवांची एकत्रित पावती:\n\n` +
        `${lines}\n\n` +
        `*एकूण बिल:* ₹${d.totalBilled.toFixed(2)}\n` +
        `*जमा रक्कम:* ₹${d.totalReceived.toFixed(2)}\n` +
        `*येणे बाकी:* ₹${d.totalRemaining.toFixed(2)}\n\nधन्यवाद!`;

    const waPhone = cleanPhone.length === 10 ? '91' + cleanPhone : cleanPhone;
    window.open(`https://wa.me/${waPhone}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener,noreferrer');
}
</script>
