@php
    $catalogServices = $services ?? ($activeServices ?? collect());
    $uniqueCatalogMainServices = $catalogServices->pluck('main_service_name')->filter()->unique()->sort()->values();
@endphp

<!-- SERVICES MASTER CATALOG & RATES (Shared Compact Toolbar Strip) -->
<div class="pocket-card" style="border: 1.5px solid #cbd5e1; margin-bottom: 14px; background: #ffffff; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); overflow: hidden;">
    <!-- Catalog Header -->
    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 7px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
        <div style="font-size: 12.5px; font-weight: 800; color: #ffffff; display: flex; align-items: center; gap: 8px; letter-spacing: 0.3px;">
            <i class="fa-solid fa-layer-group" style="color: #38bdf8; font-size: 13.5px;"></i>
            <span>SERVICES MASTER CATALOG &amp; RATES</span>
            <span class="badge" style="background: #334155; color: #38bdf8; font-size: 10px; font-weight: 700; border-radius: 6px; padding: 2px 7px;">
                {{ $catalogServices->count() }} Services
            </span>
        </div>
        <div style="font-size: 11px; color: #94a3b8; font-weight: 600;">
            <i class="fa-solid fa-bolt" style="color: #f59e0b; margin-right: 4px;"></i> Instant Rates, Processing Days &amp; Documents Checklist
        </div>
    </div>

    <!-- Integrated Single-Row Catalog Strip -->
    <div style="padding: 10px 16px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; align-items: flex-end; gap: 12px; flex-wrap: wrap;">
        <!-- 1. MAIN SERVICES -->
        <div style="flex: 1.2; min-width: 210px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px;">
                <i class="fa-solid fa-folder-open" style="color: #0284c7; margin-right: 4px;"></i> Main Services
            </label>
            <select id="shared_catalog_main_service_select" onchange="onSharedCatalogMainChange(this.value)"
                    style="width: 100%; height: 35px; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 6px; border: 1.5px solid #cbd5e1; background: #ffffff; color: #0f172a; outline: none; cursor: pointer;">
                <option value="">-- Choose Main Service --</option>
                @foreach($uniqueCatalogMainServices as $mainName)
                    <option value="{{ $mainName }}">{{ strtoupper($mainName) }}</option>
                @endforeach
            </select>
        </div>

        <!-- 2. SUB SERVICE -->
        <div style="flex: 1.4; min-width: 240px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px;">
                <i class="fa-solid fa-tag" style="color: #0284c7; margin-right: 4px;"></i> Sub Service
            </label>
            <select id="shared_catalog_sub_service_select" onchange="onSharedCatalogSubChange(this.value)" disabled
                    style="width: 100%; height: 35px; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 6px; border: 1.5px solid #cbd5e1; background: #f1f5f9; color: #64748b; outline: none; cursor: not-allowed;">
                <option value="">-- Choose Sub Service --</option>
            </select>
        </div>

        <!-- 3. DOCUMENTS -->
        <div style="min-width: 125px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                <i class="fa-solid fa-file-lines" style="color: #0284c7; margin-right: 3px;"></i> Documents
            </label>
            <button type="button" id="shared_cat_doc_btn" onclick="openSharedCatalogDocs()" disabled
                    title="View Required Documents for Selected Service"
                    style="width: 100%; height: 35px; padding: 0 12px; background: #f1f5f9; border: 1.5px solid #cbd5e1; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 700; cursor: not-allowed; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="fa-solid fa-eye" style="font-size: 13.5px;"></i>
                <span>Documents</span>
            </button>
        </div>

        <!-- 4. APPLY (Portal Link) -->
        <div style="min-width: 105px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                <i class="fa-solid fa-arrow-up-right-from-square" style="color: #0284c7; margin-right: 3px;"></i> Apply
            </label>
            <button type="button" id="shared_cat_apply_btn" onclick="openSharedCatalogPortal()" disabled
                    title="Open Official Portal for Selected Service"
                    style="width: 100%; height: 35px; padding: 0 12px; background: #f1f5f9; border: 1.5px solid #cbd5e1; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 700; cursor: not-allowed; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 12.5px;"></i>
                <span>Apply</span>
            </button>
        </div>

        <!-- 5. RATE -->
        <div style="min-width: 120px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                <i class="fa-solid fa-indian-rupee-sign" style="color: #16a34a; margin-right: 2px;"></i> Rate
            </label>
            <div id="shared_cat_rate_box" style="height: 35px; padding: 0 10px; background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-family: var(--font-mono); font-size: 14.5px; font-weight: 800; color: #64748b;">
                ₹ 0.00
            </div>
        </div>

        <!-- 6. DAYS -->
        <div style="min-width: 105px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                <i class="fa-regular fa-clock" style="color: #0284c7; margin-right: 3px;"></i> Days
            </label>
            <div id="shared_cat_days_box" style="height: 35px; padding: 0 10px; background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #64748b; gap: 4px;">
                <span id="shared_cat_days_text">--</span>
            </div>
        </div>

        <!-- 7. RESET -->
        <div style="min-width: 90px;">
            <label style="display: block; font-size: 11px; font-weight: 800; color: transparent; margin-bottom: 4px; user-select: none;">
                Reset
            </label>
            <button type="button" onclick="resetSharedCatalogSelection()" title="Reset Service Selection"
                    style="width: 100%; height: 35px; padding: 0 12px; background: #ffffff; color: #dc2626; border: 1.5px solid #fca5a5; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>
</div>

<!-- Shared Catalog Documents Modal -->
<div id="shared_catalog_docs_backdrop" onclick="closeSharedCatalogDocs()" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); z-index: 9998;"></div>
<div id="shared_catalog_docs_modal" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 94%; max-width: 560px; max-height: 85vh; background: #ffffff; border-radius: 14px; box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.25); border: 1.5px solid #cbd5e1; z-index: 9999; flex-direction: column; overflow: hidden;">
    <div style="background: #0f172a; color: #ffffff; padding: 13px 18px; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h4 id="shared_catalog_docs_title" style="margin: 0; font-size: 15px; font-weight: 800; color: #ffffff;">Required Documents</h4>
            <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">Required Documents Checklist</div>
        </div>
        <button type="button" onclick="closeSharedCatalogDocs()" style="background: transparent; border: none; color: #ffffff; font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
    </div>
    <div id="shared_catalog_docs_body" style="padding: 16px 18px; overflow-y: auto; max-height: 60vh;"></div>
    <div style="padding: 12px 18px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
        <button type="button" id="shared_catalog_docs_copy_btn" onclick="copySharedCatalogDocs(this)" style="padding: 7px 15px; border-radius: 7px; border: 1.5px solid #3b82f6; background: #eff6ff; color: #1d4ed8; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-regular fa-copy"></i> Copy Documents List
        </button>
        <button type="button" onclick="closeSharedCatalogDocs()" style="padding: 7px 16px; border-radius: 7px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-size: 12.5px; font-weight: 700; cursor: pointer;">Close</button>
    </div>
</div>

<script>
const sharedCatalogServicesList = @json($catalogServices->values());
let currentSharedCatalogService = null;
let currentSharedCatalogDocsArr = [];

function escapeSharedCatalogHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function onSharedCatalogMainChange(mainName) {
    const subSel = document.getElementById('shared_catalog_sub_service_select');
    if (!subSel) return;

    subSel.innerHTML = '<option value="">-- Choose Sub Service --</option>';
    currentSharedCatalogService = null;

    if (!mainName) {
        subSel.disabled = true;
        subSel.style.background = '#f1f5f9';
        subSel.style.borderColor = '#cbd5e1';
        subSel.style.color = '#64748b';
        subSel.style.cursor = 'not-allowed';
        renderSharedCatalogDetails(null);
        return;
    }

    const matched = sharedCatalogServicesList.filter(s => s.main_service_name === mainName);
    matched.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = s.sub_service_name;
        subSel.appendChild(opt);
    });

    subSel.disabled = false;
    subSel.style.background = '#ffffff';
    subSel.style.borderColor = '#0284c7';
    subSel.style.color = '#0f172a';
    subSel.style.cursor = 'pointer';

    if (matched.length === 1) {
        subSel.value = matched[0].id;
        onSharedCatalogSubChange(matched[0].id);
    } else {
        renderSharedCatalogDetails(null);
    }
}

function onSharedCatalogSubChange(serviceId) {
    if (!serviceId) {
        currentSharedCatalogService = null;
        renderSharedCatalogDetails(null);
        return;
    }
    const srv = sharedCatalogServicesList.find(s => s.id == serviceId) || null;
    currentSharedCatalogService = srv;
    renderSharedCatalogDetails(srv);
}

function renderSharedCatalogDetails(srv) {
    const docBtn = document.getElementById('shared_cat_doc_btn');
    const applyBtn = document.getElementById('shared_cat_apply_btn');
    const rateBox = document.getElementById('shared_cat_rate_box');
    const daysBox = document.getElementById('shared_cat_days_box');
    const daysText = document.getElementById('shared_cat_days_text');

    if (!srv) {
        if (docBtn) {
            docBtn.disabled = true;
            docBtn.style.background = '#f1f5f9';
            docBtn.style.borderColor = '#cbd5e1';
            docBtn.style.color = '#94a3b8';
            docBtn.style.cursor = 'not-allowed';
            docBtn.style.boxShadow = 'none';
        }
        if (applyBtn) {
            applyBtn.disabled = true;
            applyBtn.style.background = '#f1f5f9';
            applyBtn.style.borderColor = '#cbd5e1';
            applyBtn.style.color = '#94a3b8';
            applyBtn.style.cursor = 'not-allowed';
            applyBtn.style.boxShadow = 'none';
            applyBtn.title = 'Open Official Portal for Selected Service';
        }
        if (rateBox) {
            rateBox.textContent = '₹ 0.00';
            rateBox.style.background = '#f8fafc';
            rateBox.style.borderColor = '#cbd5e1';
            rateBox.style.color = '#64748b';
        }
        if (daysBox) {
            daysBox.style.background = '#f8fafc';
            daysBox.style.borderColor = '#cbd5e1';
            daysBox.style.color = '#64748b';
        }
        if (daysText) daysText.textContent = '--';
        return;
    }

    const price = parseFloat(srv.price > 0 ? srv.price : ((parseFloat(srv.govt_fee) || 0) + (parseFloat(srv.service_charge) || 0))) || 0;
    const days = srv.expected_processing_days || 7;

    if (docBtn) {
        docBtn.disabled = false;
        docBtn.style.background = '#eff6ff';
        docBtn.style.borderColor = '#3b82f6';
        docBtn.style.color = '#1d4ed8';
        docBtn.style.cursor = 'pointer';
        docBtn.style.boxShadow = '0 1px 3px rgba(37, 99, 235, 0.25)';
    }

    const workUrl = srv.work_portal_link || srv.service_portal_link;
    if (applyBtn) {
        if (workUrl) {
            applyBtn.disabled = false;
            applyBtn.style.background = '#0284c7';
            applyBtn.style.borderColor = '#0369a1';
            applyBtn.style.color = '#ffffff';
            applyBtn.style.cursor = 'pointer';
            applyBtn.style.boxShadow = '0 1px 3px rgba(2, 132, 199, 0.3)';
            applyBtn.title = 'Apply Now on Official Portal';
        } else {
            applyBtn.disabled = true;
            applyBtn.style.background = '#f1f5f9';
            applyBtn.style.borderColor = '#cbd5e1';
            applyBtn.style.color = '#94a3b8';
            applyBtn.style.cursor = 'not-allowed';
            applyBtn.style.boxShadow = 'none';
            applyBtn.title = 'No portal link configured for this service';
        }
    }

    if (rateBox) {
        rateBox.textContent = '₹ ' + price.toFixed(2);
        rateBox.style.background = '#f0fdf4';
        rateBox.style.borderColor = '#86efac';
        rateBox.style.color = '#166534';
    }

    if (daysBox) {
        daysBox.style.background = '#e0f2fe';
        daysBox.style.borderColor = '#7dd3fc';
        daysBox.style.color = '#0369a1';
    }
    if (daysText) daysText.textContent = days + ' Days';
}

function openSharedCatalogDocs() {
    if (!currentSharedCatalogService) {
        alert('Please choose a Sub Service first to view required documents.');
        return;
    }

    const srv = currentSharedCatalogService;
    const titleEl = document.getElementById('shared_catalog_docs_title');
    const bodyEl = document.getElementById('shared_catalog_docs_body');
    const mainName = srv.main_service_name || 'Service';
    const subName = srv.sub_service_name || '';

    if (titleEl) {
        titleEl.textContent = subName ? `${mainName} - ${subName}` : mainName;
    }

    let docsArr = [];
    const rawDocs = srv.required_documents_json || srv.required_documents;
    if (rawDocs) {
        if (Array.isArray(rawDocs)) {
            docsArr = rawDocs;
        } else if (typeof rawDocs === 'string') {
            try {
                const parsed = JSON.parse(rawDocs);
                if (Array.isArray(parsed)) docsArr = parsed;
            } catch (e) {
                docsArr = rawDocs.split(/[\n,]+/).map(s => s.trim()).filter(Boolean);
            }
        }
    }

    currentSharedCatalogDocsArr = docsArr;

    if (bodyEl) {
        if (docsArr.length > 0) {
            bodyEl.innerHTML = docsArr.map(doc => {
                const docText = typeof doc === 'object' ? (doc.name || JSON.stringify(doc)) : doc;
                return `<div style="display: flex; align-items: flex-start; gap: 10px; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px;">
                    <i class="fa-solid fa-circle-check" style="color: #16a34a; font-size: 16px; margin-top: 2px;"></i>
                    <span style="font-size: 13.5px; font-weight: 600; color: #1e293b; line-height: 1.4;">${escapeSharedCatalogHtml(docText)}</span>
                </div>`;
            }).join('');
        } else {
            bodyEl.innerHTML = `<div style="text-align: center; padding: 24px 10px; color: #64748b;">
                <i class="fa-solid fa-file-circle-check" style="font-size: 32px; color: #94a3b8; margin-bottom: 8px; display: block;"></i>
                <p style="margin: 0; font-size: 13.5px; font-weight: 600;">No specific documents required for this service.</p>
            </div>`;
        }
    }

    document.getElementById('shared_catalog_docs_backdrop').style.display = 'block';
    document.getElementById('shared_catalog_docs_modal').style.display = 'flex';
}

function closeSharedCatalogDocs() {
    document.getElementById('shared_catalog_docs_backdrop').style.display = 'none';
    document.getElementById('shared_catalog_docs_modal').style.display = 'none';
}

function copySharedCatalogDocs(btn) {
    if (!currentSharedCatalogService) return;
    const mainName = currentSharedCatalogService.main_service_name || 'Service';
    const subName = currentSharedCatalogService.sub_service_name || '';
    const header = subName ? `*${mainName} - ${subName}*` : `*${mainName}*`;

    const lines = currentSharedCatalogDocsArr.map((doc, idx) => {
        const docText = typeof doc === 'object' ? (doc.name || JSON.stringify(doc)) : doc;
        return `${idx + 1}. ${docText}`;
    });

    const textToCopy = lines.length > 0
        ? `${header}\nRequired Documents:\n${lines.join('\n')}`
        : `${header}\nNo specific documents required.`;

    const onCopied = () => {
        if (btn) {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
            btn.style.background = '#dcfce7';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#15803d';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#eff6ff';
                btn.style.borderColor = '#3b82f6';
                btn.style.color = '#1d4ed8';
            }, 1800);
        }
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(textToCopy).then(onCopied).catch(() => {});
    } else {
        const ta = document.createElement('textarea');
        ta.value = textToCopy;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        onCopied();
    }
}

function openSharedCatalogPortal() {
    if (!currentSharedCatalogService) {
        alert('Please choose a Sub Service first.');
        return;
    }
    const workUrl = currentSharedCatalogService.work_portal_link || currentSharedCatalogService.service_portal_link;
    if (!workUrl) {
        alert('या सेवेसाठी पोर्टल लिंक (Portal URL) सेव्ह केलेली नाही.');
        return;
    }
    window.open(workUrl, '_blank', 'noopener,noreferrer');
}

function resetSharedCatalogSelection() {
    const mainSel = document.getElementById('shared_catalog_main_service_select');
    if (mainSel) mainSel.value = '';
    onSharedCatalogMainChange('');
}
</script>
