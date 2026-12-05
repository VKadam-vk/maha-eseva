<!-- Quick Cash Receive & Spend Modal -->
<div class="modal fade" id="cashAdjustmentModal" tabindex="-1" aria-labelledby="cashAdjustmentModalLabel" aria-hidden="true" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 1055; overflow-x: hidden; overflow-y: auto; outline: 0;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px; margin: 1.75rem auto;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 10px 10px -5px rgba(0, 0, 0, 0.08); overflow: hidden; background: #ffffff;">
            <div id="cashModalHeader" style="padding: 16px 20px; color: #ffffff; display: flex; align-items: center; justify-content: space-between; background: #10b981;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i id="cashModalIcon" class="fa-solid fa-circle-plus" style="font-size: 20px;"></i>
                    <h5 class="modal-title" id="cashAdjustmentModalLabel" style="font-size: 16px; font-weight: 700; margin: 0;">Receive RS (+ पैसे जमा)</h5>
                </div>
                <button type="button" onclick="closeCashModal()" aria-label="Close" style="filter: brightness(0) invert(1); opacity: 0.85; cursor: pointer; border: none; background: transparent; font-size: 18px; color: #fff;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form id="cashAdjustmentForm" onsubmit="submitCashAdjustment(event)">
                @csrf
                <input type="hidden" name="type" id="cash_adj_type" value="RECEIVE">

                <div class="modal-body" style="padding: 22px 20px 18px;">
                    <!-- Amount Input -->
                    <div style="margin-bottom: 18px;">
                        <label for="cash_adj_amount" style="font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">
                            रक्कम (Amount in ₹) <span style="color: #ef4444;">*</span>
                        </label>
                        <div style="position: relative;">
                            <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 800; font-size: 18px; color: #64748b;">₹</span>
                            <input type="number" step="any" min="0.01" name="amount" id="cash_adj_amount" class="form-control" placeholder="उदा. 5, 10, 100" required
                                   style="padding-left: 35px; height: 46px; font-size: 18px; font-weight: 800; border-radius: 8px; border: 2px solid #cbd5e1; width: 100%;">
                        </div>
                    </div>

                    <!-- Reason Input -->
                    <div style="margin-bottom: 6px;">
                        <label for="cash_adj_reason" style="font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">
                            कारण / तपशील (Reason / Note) <span style="font-size: 11px; font-weight: 500; color: #94a3b8;">(ऐच्छिक)</span>
                        </label>
                        <input type="text" name="reason" id="cash_adj_reason" class="form-control" placeholder="उदा. Xerox / चहा / कागद / इतर..."
                               style="height: 42px; font-size: 13.5px; border-radius: 8px; border: 1.5px solid #cbd5e1; width: 100%;">
                    </div>
                </div>

                <div class="modal-footer" style="padding: 12px 20px 16px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" class="btn btn-secondary" onclick="closeCashModal()" style="font-weight: 600; padding: 8px 16px; border-radius: 6px; font-size: 13px;">
                        रद्द करा (Cancel)
                    </button>
                    <button type="submit" id="cashSubmitBtn" class="btn" style="background: #10b981; color: #ffffff; font-weight: 700; padding: 8px 22px; border-radius: 6px; font-size: 13.5px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-check"></i> <span id="cashSubmitBtnText">जतन करा (Save)</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="cashModalBackdrop" onclick="closeCashModal()" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.6); z-index: 1050; backdrop-filter: blur(2px);"></div>

<script>
function openCashModal(type) {
    const modal = document.getElementById('cashAdjustmentModal');
    const backdrop = document.getElementById('cashModalBackdrop');
    const typeInput = document.getElementById('cash_adj_type');
    const header = document.getElementById('cashModalHeader');
    const label = document.getElementById('cashAdjustmentModalLabel');
    const icon = document.getElementById('cashModalIcon');
    const submitBtn = document.getElementById('cashSubmitBtn');
    const amountInput = document.getElementById('cash_adj_amount');
    const reasonInput = document.getElementById('cash_adj_reason');

    if (!modal) return;

    typeInput.value = type;
    amountInput.value = '';
    reasonInput.value = '';

    if (type === 'RECEIVE') {
        header.style.background = '#10b981';
        label.innerHTML = 'Receive RS (+ पैसे जमा)';
        icon.className = 'fa-solid fa-circle-plus';
        submitBtn.style.background = '#10b981';
        amountInput.style.borderColor = '#10b981';
    } else {
        header.style.background = '#ef4444';
        label.innerHTML = 'Spend RS (- खर्च नोंदवा)';
        icon.className = 'fa-solid fa-circle-minus';
        submitBtn.style.background = '#ef4444';
        amountInput.style.borderColor = '#ef4444';
    }

    modal.style.display = 'block';
    backdrop.style.display = 'block';
    document.body.style.overflow = 'hidden';

    setTimeout(() => {
        if (amountInput) amountInput.focus();
    }, 150);
}

function closeCashModal() {
    const modal = document.getElementById('cashAdjustmentModal');
    const backdrop = document.getElementById('cashModalBackdrop');
    if (modal) {
        modal.style.display = 'none';
    }
    if (backdrop) {
        backdrop.style.display = 'none';
    }
    document.body.style.overflow = '';
}

function submitCashAdjustment(e) {
    e.preventDefault();
    const submitBtn = document.getElementById('cashSubmitBtn');
    const btnText = document.getElementById('cashSubmitBtnText');
    const amount = document.getElementById('cash_adj_amount').value;
    const reason = document.getElementById('cash_adj_reason').value;
    const type = document.getElementById('cash_adj_type').value;

    if (!amount || parseFloat(amount) <= 0) {
        alert('कृपया वैध रक्कम टाका.');
        return;
    }

    submitBtn.disabled = true;
    btnText.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> सेव्ह करत आहे...';

    fetch("{{ route('cash_adjustments.store') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            type: type,
            amount: amount,
            reason: reason
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closeCashModal();
            window.location.reload();
        } else {
            alert(data.message || 'काहीतरी त्रुटी आली. कृपया पुन्हा प्रयत्न करा.');
            submitBtn.disabled = false;
            btnText.innerHTML = 'जतन करा (Save)';
        }
    })
    .catch(err => {
        console.error(err);
        alert('सर्व्हरशी संपर्क होऊ शकला नाही.');
        submitBtn.disabled = false;
        btnText.innerHTML = 'जतन करा (Save)';
    });
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCashModal();
        closeCashHistoryModal();
    }
});
</script>

<!-- Cash History Modal -->
<div id="cashHistoryBackdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); z-index: 9998;" onclick="closeCashHistoryModal()"></div>
<div id="cashHistoryModal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 95%; max-width: 760px; max-height: 88vh; background: #ffffff; border-radius: 14px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); z-index: 9999; overflow: hidden; flex-direction: column;">
    <div style="padding: 16px 22px; background: #1e293b; color: #ffffff; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-clock-rotate-left" style="font-size: 18px; color: #94a3b8;"></i>
            <div>
                <h3 style="margin: 0; font-size: 17px; font-weight: 700;">Receive / Spend Cash History</h3>
                <div style="font-size: 12px; color: #cbd5e1;">शाखेतील सर्व Receive RS (+) आणि Spend RS (-) नोंदी</div>
            </div>
        </div>
        <button type="button" onclick="closeCashHistoryModal()" style="background: transparent; border: none; color: #ffffff; font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
    </div>

    <!-- Summary Bar -->
    <div style="padding: 14px 22px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px;">
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 10px 14px;">
            <div style="font-size: 11px; font-weight: 700; color: #065f46; text-transform: uppercase;">Total Received (+)</div>
            <div id="cashHistoryTotalReceived" style="font-size: 20px; font-weight: 800; color: #047857; margin-top: 2px;">₹0.00</div>
        </div>
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 10px 14px;">
            <div style="font-size: 11px; font-weight: 700; color: #991b1b; text-transform: uppercase;">Total Spent (-)</div>
            <div id="cashHistoryTotalSpent" style="font-size: 20px; font-weight: 800; color: #b91c1c; margin-top: 2px;">₹0.00</div>
        </div>
    </div>

    <!-- History Table -->
    <div style="padding: 0; overflow-y: auto; max-height: 55vh;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="background: #f1f5f9; color: #475569; text-align: left; position: sticky; top: 0; z-index: 1;">
                    <th style="padding: 10px 16px; border-bottom: 1px solid #e2e8f0; font-weight: 700;">Date &amp; Time</th>
                    <th style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 700;">Type</th>
                    <th style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 700;">Amount</th>
                    <th style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 700;">Reason</th>
                    <th style="padding: 10px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 700;">User</th>
                    <th style="padding: 10px 16px; border-bottom: 1px solid #e2e8f0; font-weight: 700; text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody id="cashHistoryTableBody">
                <tr>
                    <td colspan="6" style="padding: 28px; text-align: center; color: #64748b;">लोड होत आहे...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="padding: 12px 22px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
        <button type="button" onclick="closeCashHistoryModal()" style="padding: 8px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-weight: 600; font-size: 13px; cursor: pointer;">बंद करा (Close)</button>
    </div>
</div>

<script>
function escapeCashHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function openCashHistoryModal() {
    document.getElementById('cashHistoryBackdrop').style.display = 'block';
    document.getElementById('cashHistoryModal').style.display = 'flex';
    loadCashHistory();
}

function closeCashHistoryModal() {
    document.getElementById('cashHistoryBackdrop').style.display = 'none';
    document.getElementById('cashHistoryModal').style.display = 'none';
}

function loadCashHistory() {
    const tbody = document.getElementById('cashHistoryTableBody');
    tbody.innerHTML = '<tr><td colspan="6" style="padding: 28px; text-align: center; color: #64748b;">लोड होत आहे...</td></tr>';

    fetch("{{ route('cash_adjustments.index') }}", {
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            tbody.innerHTML = '<tr><td colspan="6" style="padding: 28px; text-align: center; color: #dc2626;">माहिती लोड करता आली नाही.</td></tr>';
            return;
        }

        const totalRec = Number(data.total_received || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const totalSp = Number(data.total_spent || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('cashHistoryTotalReceived').textContent = '₹' + totalRec;
        document.getElementById('cashHistoryTotalSpent').textContent = '₹' + totalSp;

        const items = data.items || [];
        if (items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" style="padding: 32px; text-align: center; color: #64748b;">अद्याप कोणतीही Receive / Spend नोंद नाही.</td></tr>';
            return;
        }

        tbody.innerHTML = items.map(item => {
            const isReceive = item.type === 'RECEIVE';
            const badgeBg = isReceive ? '#dcfce7' : '#fee2e2';
            const badgeColor = isReceive ? '#166534' : '#991b1b';
            const sign = isReceive ? '+' : '-';
            const amtColor = isReceive ? '#059669' : '#dc2626';
            const formattedAmt = Number(item.amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            return `<tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 10px 16px; color: #334155; white-space: nowrap;">${escapeCashHtml(item.date_time)}</td>
                <td style="padding: 10px 12px;">
                    <span style="display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; background: ${badgeBg}; color: ${badgeColor};">
                        ${isReceive ? 'RECEIVE (+)' : 'SPEND (-)'}
                    </span>
                </td>
                <td style="padding: 10px 12px; font-weight: 700; color: ${amtColor}; white-space: nowrap;">${sign} ₹${formattedAmt}</td>
                <td style="padding: 10px 12px; color: #1e293b;">${escapeCashHtml(item.reason)}</td>
                <td style="padding: 10px 12px; color: #475569; white-space: nowrap;">${escapeCashHtml(item.user_name)}</td>
                <td style="padding: 10px 16px; text-align: right;">
                    <button type="button" onclick="deleteCashAdjustment(${Number(item.id)})" title="Delete Entry" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 6px; padding: 5px 9px; font-size: 12px; cursor: pointer;">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        }).join('');
    })
    .catch(err => {
        console.error(err);
        tbody.innerHTML = '<tr><td colspan="6" style="padding: 28px; text-align: center; color: #dc2626;">सर्व्हरशी संपर्क होऊ शकला नाही.</td></tr>';
    });
}

function deleteCashAdjustment(id) {
    if (!confirm('ही नोंद कायमची हटवायची (Delete) आहे का?')) {
        return;
    }

    fetch(`{{ url('/cash-adjustments') }}/${id}`, {
        method: 'DELETE',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'नोंद हटवता आली नाही.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('सर्व्हरशी संपर्क होऊ शकला नाही.');
    });
}
</script>

