@extends('layouts.app')

@section('title', $customer->name . ' (Customer Profile & Services)')

@section('content')
<style>
    /* ========================================================================= */
    /* CUSTOMER SHOW & SERVICES SPREADSHEET                                      */
    /* ========================================================================= */
    .cust-profile-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
        max-width: 100%;
        margin: 0 auto;
    }

    /* Top Compact Profile Card */
    .cust-top-banner {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 16px 20px;
        box-shadow: 0 4px 15px -2px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .cust-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .cust-avatar-info {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .cust-avatar-badge {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        font-size: 20px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(2, 132, 199, 0.25);
    }

    .cust-name-title {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.01em;
        text-transform: uppercase;
    }

    /* Details Grid Strip */
    .cust-details-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 8px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 12.5px;
    }

    .cust-info-item {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cust-info-item strong {
        color: #0f172a;
    }

    .cust-info-item i {
        color: #0284c7;
        width: 14px;
        text-align: center;
    }

    /* 4 Summary Metric Cards */
    .summary-metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }

    @media (max-width: 900px) {
        .summary-metrics-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .metric-card-box {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 12px 16px;
        box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .metric-card-box .lbl {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
    }

    .metric-card-box .val {
        font-size: 21px;
        font-weight: 800;
        font-family: var(--font-mono);
        color: #0f172a;
    }

    /* UNIFIED SERVICES EXCEL SPREADSHEET TABLE */
    .services-spreadsheet-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px -2px rgba(15, 23, 42, 0.05);
    }

    .services-card-header {
        background: #0f172a;
        color: #f8fafc;
        padding: 10px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .excel-table-scroll-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: #ffffff;
    }

    .pocket-excel-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13.5px;
    }

    .pocket-excel-table thead tr {
        background: #0f172a;
        color: #f8fafc;
    }

    .pocket-excel-table th {
        padding: 9px 8px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        border-bottom: 2px solid #334155;
        border-right: 1px solid #334155;
        white-space: nowrap;
        text-align: left;
    }

    .pocket-excel-table th:last-child {
        border-right: none;
    }

    .pocket-excel-table td {
        padding: 5px 6px;
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        font-size: 13.5px;
    }

    .pocket-excel-table td:last-child {
        border-right: none;
    }

    .pocket-excel-table tr.active-entry-row {
        background: #fffbeb !important;
        border: 2px solid #f59e0b;
    }

    .pocket-excel-table tr.active-entry-row td {
        background: #fffbeb;
        border-top: 2px solid #f59e0b;
        border-bottom: 2px solid #f59e0b;
        padding: 6px 7px;
    }

    .pocket-excel-table tbody tr.committed-row:hover {
        background: #f8fafc;
    }

    .pocket-excel-table .excel-input,
    .pocket-excel-table .excel-select {
        width: 100%;
        height: 34px;
        font-size: 13.5px;
        border: 1.5px solid #cbd5e1;
        border-radius: 5px;
        padding: 4px 6px;
        background: #ffffff;
        transition: all 0.15s ease;
    }

    /* Hide up/down number spin buttons on number inputs */
    .pocket-excel-table input[type=number]::-webkit-outer-spin-button,
    .pocket-excel-table input[type=number]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .pocket-excel-table input[type=number] {
        -moz-appearance: textfield;
    }

    .pocket-excel-table .excel-cell-input {
        width: 100%;
        height: 32px;
        font-size: 13.5px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        padding: 3px 6px;
        transition: all 0.15s ease;
    }

    /* Strict Locked Mode for Customer Committed Services */
    .pocket-excel-table tr.committed-row-locked input:not([type="checkbox"]),
    .pocket-excel-table tr.committed-row-locked select,
    .pocket-excel-table tr.committed-row-locked textarea,
    .pocket-excel-table tr.committed-row-locked .excel-cell-input,
    .pocket-excel-table tr.committed-row-locked .excel-status-input,
    .pocket-excel-table tr.committed-row-locked .excel-work-details,
    .pocket-excel-table tr.committed-row-locked .excel-operator-select,
    .pocket-excel-table tr.committed-row-locked .excel-date-input,
    .pocket-excel-table tr.committed-row-locked .payment-mode-select,
    .pocket-excel-table tr.committed-row-locked .btn-cell-history {
        pointer-events: none !important;
        user-select: none !important;
        border-color: transparent !important;
        box-shadow: none !important;
        cursor: default !important;
    }

    .pocket-excel-table tr.committed-row-locked .btn-doc-eye-small {
        pointer-events: auto !important;
        cursor: pointer !important;
        display: inline-flex !important;
    }

    .pocket-excel-table tr.committed-row-locked input.excel-cell-input,
    .pocket-excel-table tr.committed-row-locked input.excel-date-input,
    .pocket-excel-table tr.committed-row-locked textarea.excel-work-details {
        background: transparent !important;
    }

    /* Hide History Buttons When Row is Locked */
    .pocket-excel-table tr.committed-row-locked .btn-cell-history {
        display: none !important;
    }

    /* Locked Appearance for Selects */
    .pocket-excel-table tr.committed-row-locked select.payment-mode-select,
    .pocket-excel-table tr.committed-row-locked select.excel-status-input,
    .pocket-excel-table tr.committed-row-locked select.excel-operator-select,
    .pocket-excel-table tr.committed-row-locked select.excel-cell-input {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: none !important;
        background-color: transparent !important;
        border-color: transparent !important;
        padding-right: 4px !important;
        font-weight: 800 !important;
    }

    /* Keep Action Buttons strictly clickable even in locked row */
    .pocket-excel-table tr.committed-row-locked .sticky-action-td,
    .pocket-excel-table tr.committed-row-locked .sticky-action-td *,
    .pocket-excel-table tr.committed-row-locked .btn-row-action {
        pointer-events: auto !important;
        cursor: pointer !important;
    }

    /* Unlocked Editing Mode for Committed Rows */
    .pocket-excel-table tr.committed-row-unlocked {
        background-color: #f0f9ff !important;
        box-shadow: inset 0 0 0 2px #0284c7;
    }

    .pocket-excel-table tr.committed-row-unlocked td {
        background-color: #f0f9ff !important;
    }

    .pocket-excel-table tr.committed-row-unlocked input,
    .pocket-excel-table tr.committed-row-unlocked select,
    .pocket-excel-table tr.committed-row-unlocked textarea,
    .pocket-excel-table tr.committed-row-unlocked .excel-cell-input,
    .pocket-excel-table tr.committed-row-unlocked .excel-status-input,
    .pocket-excel-table tr.committed-row-unlocked .excel-operator-select,
    .pocket-excel-table tr.committed-row-unlocked .excel-date-input,
    .pocket-excel-table tr.committed-row-unlocked .payment-mode-select,
    .pocket-excel-table tr.committed-row-unlocked .excel-work-details {
        background: #ffffff !important;
        border: 1.5px solid #0284c7 !important;
        border-radius: 5px !important;
        pointer-events: auto !important;
        user-select: auto !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
    }

    .pocket-excel-table tr.committed-row-unlocked select {
        -webkit-appearance: menulist !important;
        -moz-appearance: menulist !important;
        appearance: auto !important;
        cursor: pointer !important;
    }

    .pocket-excel-table tr.committed-row-unlocked input,
    .pocket-excel-table tr.committed-row-unlocked textarea {
        cursor: text !important;
    }

    .pocket-excel-table tr.committed-row-unlocked .btn-cell-history,
    .pocket-excel-table tr.committed-row-unlocked .btn-doc-eye-small {
        cursor: pointer !important;
        pointer-events: auto !important;
        display: inline-flex !important;
    }

    .pocket-excel-table .excel-work-details {
        width: 100%;
        height: 30px;
        min-height: 30px;
        font-size: 12px;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        padding: 3px 6px;
        resize: none;
        overflow: hidden;
        line-height: 1.3;
        transition: all 0.15s ease;
    }

    .pocket-excel-table tr.committed-row:not(.committed-row-unlocked) .excel-work-details {
        height: 30px !important;
        max-height: 30px !important;
        overflow: hidden !important;
        white-space: nowrap !important;
        text-overflow: ellipsis !important;
        pointer-events: none !important;
    }

    .pocket-excel-table tr.committed-row-unlocked .excel-work-details {
        border-color: #cbd5e1;
        background: #ffffff;
        resize: vertical;
        pointer-events: auto;
    }

    .pocket-excel-table tr.committed-row-unlocked .excel-work-details:focus {
        border-color: #0284c7;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
    }

    .pocket-excel-table .excel-operator-select {
        width: 100%;
        height: 30px;
        font-size: 11.5px;
        font-weight: 600;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        padding: 3px 6px;
        color: #334155;
    }

    /* Sub-service row mode toggle */
    .pocket-excel-table tr.committed-row-locked .crow-sub-view { display: flex !important; }
    .pocket-excel-table tr.committed-row-locked .crow-sub-edit { display: none !important; }
    .pocket-excel-table tr.committed-row-unlocked .crow-sub-view { display: none !important; }
    .pocket-excel-table tr.committed-row-unlocked .crow-sub-edit { display: flex !important; }

    /* Status and Action Columns (Sticky Right like All Entries Desk) */
    .sticky-status-th {
        position: -webkit-sticky !important;
        position: sticky !important;
        right: 210px !important;
        background: #0f172a !important;
        z-index: 85 !important;
        border-left: 2px solid #334155 !important;
        box-shadow: -4px 0 8px rgba(0, 0, 0, 0.25);
        width: 195px !important;
        min-width: 195px !important;
        max-width: 195px !important;
        box-sizing: border-box !important;
    }

    .sticky-status-td {
        position: -webkit-sticky !important;
        position: sticky !important;
        right: 210px !important;
        background: #ffffff !important;
        z-index: 80 !important;
        border-left: 2px solid #cbd5e1 !important;
        box-shadow: -4px 0 8px rgba(0, 0, 0, 0.06);
        width: 195px !important;
        min-width: 195px !important;
        max-width: 195px !important;
        box-sizing: border-box !important;
    }

    .pocket-excel-table thead th.sticky-status-th {
        background: #0f172a !important;
    }

    .pocket-excel-table tr.active-entry-row td.sticky-status-td {
        background: #fffbeb !important;
        z-index: 84 !important;
    }

    .pocket-excel-table tbody tr:hover td.sticky-status-td {
        background-color: #f8fafc !important;
    }

    .pocket-excel-table tr.active-entry-row:hover td.sticky-status-td {
        background-color: #fef3c7 !important;
    }

    .pocket-excel-table tr.committed-row-unlocked td.sticky-status-td {
        background-color: #f0f9ff !important;
    }

    .sticky-action-th {
        position: -webkit-sticky !important;
        position: sticky !important;
        right: 0 !important;
        background: #0f172a !important;
        z-index: 95 !important;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.15);
        width: 210px !important;
        min-width: 210px !important;
        max-width: 210px !important;
        box-sizing: border-box !important;
        text-align: center;
    }

    .sticky-action-td {
        position: -webkit-sticky !important;
        position: sticky !important;
        right: 0 !important;
        background: #ffffff !important;
        z-index: 90 !important;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.04);
        width: 210px !important;
        min-width: 210px !important;
        max-width: 210px !important;
        box-sizing: border-box !important;
        text-align: center;
    }

    .pocket-excel-table thead th.sticky-action-th {
        background: #0f172a !important;
    }

    .pocket-excel-table tr.active-entry-row td.sticky-action-td {
        background: #fffbeb !important;
        z-index: 94 !important;
    }

    .pocket-excel-table tbody tr:hover td.sticky-action-td {
        background-color: #f8fafc !important;
    }

    .pocket-excel-table tr.active-entry-row:hover td.sticky-action-td {
        background-color: #fef3c7 !important;
    }

    .pocket-excel-table tr.committed-row-unlocked td.sticky-action-td {
        background-color: #f0f9ff !important;
    }

    /* Sub-Service Eye Icon Button */
    .btn-doc-eye {
        width: 32px;
        height: 34px;
        flex-shrink: 0;
        background: #e0f2fe;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.2s ease;
    }

    .btn-doc-eye:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .btn-doc-eye i,
    .btn-doc-eye-small i {
        pointer-events: none;
    }

    .btn-doc-eye-small {
        width: 24px;
        height: 26px;
        flex-shrink: 0;
        background: #e0f2fe;
        color: #0284c7;
        border: 1px solid #bae6fd;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 11px;
    }

    .btn-doc-eye-small:hover {
        background: #0284c7;
        color: #ffffff;
    }

    .btn-row-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        width: 27px;
        min-width: 27px;
        height: 25px;
        padding: 0;
        border-radius: 5px;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        line-height: 1;
        cursor: pointer;
        box-sizing: border-box;
    }
    .btn-row-action i {
        font-size: 11.5px;
    }

    .btn-row-edit { background: #eff6ff; color: #0284c7 !important; border: 1.5px solid #bae6fd !important; }
    .btn-row-edit:hover { background: #0284c7; color: #ffffff !important; }
    .btn-row-done { background: #16a34a !important; color: #ffffff !important; }
    .btn-row-done:hover { background: #15803d !important; }
    .btn-row-apply { background: #0284c7; color: #ffffff !important; }
    .btn-row-apply:hover { background: #0369a1; }
    .btn-row-tutorial { background: #dc2626; color: #ffffff !important; }
    .btn-row-tutorial:hover { background: #b91c1c; }
    .btn-row-receipt { background: #16a34a; color: #ffffff !important; }
    .btn-row-receipt:hover { background: #15803d; }
    .btn-row-delete { background: #fee2e2; color: #dc2626 !important; border: 1px solid #fca5a5 !important; }
    .btn-row-delete:hover { background: #dc2626; color: #ffffff !important; }
    .btn-row-view { background: #f1f5f9; color: #334155 !important; border: 1px solid #cbd5e1; }
    .btn-row-view:hover { background: #e2e8f0; }

    .saved-pulse-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 6px;
        background: #dcfce7;
        color: #166534;
        font-size: 10.5px;
        font-weight: 800;
        border-radius: 4px;
        animation: fadeInOut 1.5s forwards;
    }

    @keyframes fadeInOut {
        0% { opacity: 0; transform: scale(0.9); }
        15% { opacity: 1; transform: scale(1); }
        80% { opacity: 1; }
        100% { opacity: 0; }
    }

    /* Modal Overlay & Card for Required Docs */
    #docs-modal-overlay,
    .modal-overlay#docs-modal-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.82) !important;
        backdrop-filter: blur(5px) !important;
        -webkit-backdrop-filter: blur(5px) !important;
        z-index: 99999999 !important;
        display: none;
        align-items: center !important;
        justify-content: center !important;
        padding: 16px !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    #docs-modal-overlay.open,
    #quick-notes-modal-overlay.open {
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Work Details & Notes Quick View Modal */
    #quick-notes-modal-overlay,
    .modal-overlay#quick-notes-modal-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.82) !important;
        backdrop-filter: blur(5px) !important;
        -webkit-backdrop-filter: blur(5px) !important;
        z-index: 99999999 !important;
        display: none;
        align-items: center !important;
        justify-content: center !important;
        padding: 16px !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .docs-modal-card {
        position: relative !important;
        z-index: 100000000 !important;
        background: #ffffff !important;
        width: 100% !important;
        max-width: 540px !important;
        border-radius: 12px !important;
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.6) !important;
        border: 1.5px solid #cbd5e1 !important;
        overflow: hidden !important;
    }

    .docs-modal-header {
        background: #0f172a;
        color: #f8fafc;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .docs-modal-body {
        padding: 16px;
    }

    .docs-checklist-container {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
        max-height: 220px;
        overflow-y: auto;
    }

    .doc-check-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 6px 0;
        font-size: 12.5px;
        font-weight: 600;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
    }
    .doc-check-item:last-child {
        border-bottom: none;
    }

    /* Family Members / Beneficiaries Pills & Section */
    .fm-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #334155;
        transition: all 0.15s ease-in-out;
        user-select: none;
    }
    .fm-pill:hover {
        border-color: #0284c7;
        background: #f0f9ff;
        color: #0369a1;
    }
    .fm-pill.active {
        background: #0284c7;
        border-color: #0284c7;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
    }
    .fm-pill .fm-relation-tag {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
    }
    .fm-pill.active .fm-relation-tag {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .fm-pill .fm-count-badge {
        font-size: 10px;
        font-weight: 800;
        padding: 1px 6px;
        border-radius: 10px;
        background: #e2e8f0;
        color: #0f172a;
        font-family: var(--font-mono, monospace);
        letter-spacing: 0.3px;
    }
    .fm-pill.active .fm-count-badge {
        background: #ffffff;
        color: #0284c7;
    }
    .fm-pill .fm-delete-btn {
        background: none;
        border: none;
        color: inherit;
        opacity: 0.6;
        font-size: 15px;
        line-height: 1;
        cursor: pointer;
        padding: 0 2px;
        margin-left: 3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .fm-pill .fm-edit-btn {
        background: none;
        border: none;
        color: inherit;
        opacity: 0.65;
        font-size: 10px;
        line-height: 1;
        cursor: pointer;
        padding: 2px 4px;
        margin-left: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: all 0.15s ease;
    }
    .fm-pill .fm-edit-btn:hover {
        opacity: 1;
        color: #0284c7;
        background: rgba(255, 255, 255, 0.45);
        transform: scale(1.15);
    }
    .fm-pill .fm-delete-btn:hover {
        opacity: 1;
        color: #ef4444;
    }
</style>

<div class="cust-profile-container">

    @include('partials.services_catalog_bar', ['services' => $activeServices])

    <!-- 1. COMPACT CUSTOMER PROFILE BANNER (Above Total Billed) -->
    <div class="cust-top-banner">
        <div class="cust-header-row">
            <div class="cust-avatar-info">
                <div class="cust-avatar-badge">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <h1 class="cust-name-title">{{ $customer->name }}</h1>
                        <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-family: var(--font-mono); font-weight: 800;">
                            {{ $customer->customer_code }}
                        </span>
                        @if($customer->category)
                            <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700;">
                                <i class="fa-solid fa-layer-group" style="font-size: 10px; margin-right: 3px;"></i> {{ $customer->category->name }}
                            </span>
                        @endif
                        @if($customer->is_blacklisted)
                            <span class="badge" style="background: #fee2e2; color: #dc2626; border: 1px solid #f87171; font-weight: 800;">
                                <i class="fa-solid fa-ban"></i> BLACKLISTED
                            </span>
                        @endif
                        <span class="badge" style="background: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-weight: 800;">
                            <i class="fa-solid fa-star" style="color: #f59e0b;"></i> {{ $customer->star_rating ?? 5 }} ★
                        </span>
                    </div>
                </div>
            </div>

            <!-- Header Action Button -->
            <div style="display: flex; gap: 8px; align-items: center;">
                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-secondary btn-sm"
                   style="font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Profile
                </a>
                @if(auth()->user()?->isAdmin())
                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display: inline; margin: 0; padding: 0;"
                          onsubmit="return confirm('Are you sure you want to permanently delete customer {{ $customer->name }}? All records, applications, and documents will be deleted. This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="font-size: 12px; font-weight: 700; background: #fee2e2; color: #dc2626; border: 1.5px solid #ef4444; border-radius: 6px; padding: 6px 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;" title="Delete Customer (Admin Only)">
                            <i class="fa-solid fa-trash-can"></i> Delete Customer
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Details Strip (Clean Row Grid) -->
        <div class="cust-details-strip">
            <div class="cust-info-item" title="Mobile Number">
                <i class="fa-solid fa-phone"></i>
                <span><strong>Phone:</strong> <a href="tel:{{ $customer->mobile }}" style="color: #0284c7; text-decoration: none; font-family: var(--font-mono); font-weight: 700;">{{ $customer->mobile }}</a></span>
            </div>
            <div class="cust-info-item" title="Alternate Mobile Number">
                <i class="fa-solid fa-phone-volume"></i>
                <span><strong>Alt Phone:</strong>
                    @if($customer->alternate_mobile)
                        <a href="tel:{{ $customer->alternate_mobile }}" style="color: #0284c7; text-decoration: none; font-family: var(--font-mono); font-weight: 700;">{{ $customer->alternate_mobile }}</a>
                    @else
                        Not set
                    @endif
                </span>
            </div>
            <div class="cust-info-item" title="Email ID">
                <i class="fa-solid fa-envelope"></i>
                <span><strong>Email:</strong>
                    @if($customer->email)
                        <a href="mailto:{{ $customer->email }}" style="color: #0284c7; text-decoration: none; font-weight: 600;">{{ $customer->email }}</a>
                    @else
                        Not set
                    @endif
                </span>
            </div>
            <div class="cust-info-item" title="Birth Date / Age">
                <i class="fa-solid fa-cake-candles"></i>
                <span><strong>DOB:</strong> {{ $customer->birth_date ? $customer->birth_date->format('d M Y') : 'Not set' }}</span>
            </div>
            <div class="cust-info-item" title="Occupation">
                <i class="fa-solid fa-briefcase"></i>
                <span><strong>Work:</strong> {{ $customer->occupation ? strtoupper($customer->occupation) : 'General' }}</span>
            </div>
            <div class="cust-info-item" title="Full Address">
                <i class="fa-solid fa-location-dot"></i>
                <span><strong>Location:</strong> {{ $customer->address ?? ($customer->city ?? 'Pune') }}</span>
            </div>
            <div class="cust-info-item" title="Registration Date">
                <i class="fa-regular fa-calendar-check"></i>
                <span><strong>Registered:</strong> {{ $customer->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <!-- FAMILY MEMBERS / BENEFICIARIES STRIP (कुटुंब सदस्य / लाभार्थी) -->
        <div id="cust-family-section" style="padding: 10px 14px; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                <div style="font-size: 12px; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-users" style="color: #0284c7;"></i>
                    <span>Family Members (कुटुंब सदस्य / लाभार्थी)</span>
                    <span id="family-members-count-badge" class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 10px; font-weight: 700; padding: 1px 7px; border-radius: 10px;">
                        {{ 1 + $customer->familyMembers->count() }} Members
                    </span>
                </div>
                <button type="button" onclick="openAddFamilyMemberModal()" class="btn btn-sm"
                        style="background: #0284c7; color: #ffffff; border: none; font-weight: 700; font-size: 11px; border-radius: 6px; padding: 4px 10px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                    <i class="fa-solid fa-user-plus"></i> Add Family Member
                </button>
            </div>
            
            <div id="family-members-pills" style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                <!-- Populated dynamically via JS: Head (Self) + Family Member pills -->
            </div>
        </div>
    </div>

    <!-- 2. TOTAL BILLED & SUMMARY METRIC CARDS -->
    <div class="summary-metrics-grid">
        <div class="metric-card-box" style="border-left: 4px solid #0284c7;">
            <div class="lbl"><i class="fa-solid fa-file-invoice" style="color: #0284c7;"></i> Total Billed</div>
            <div id="metric-total-billed" class="val">₹{{ number_format($customer->total_billed, 2) }}</div>
        </div>
        <div class="metric-card-box" style="border-left: 4px solid #16a34a;">
            <div class="lbl"><i class="fa-solid fa-circle-check" style="color: #16a34a;"></i> Total Paid</div>
            <div id="metric-total-paid" class="val" style="color: #166534;">₹{{ number_format($customer->total_paid, 2) }}</div>
        </div>
        <div class="metric-card-box" style="border-left: 4px solid {{ $customer->total_outstanding > 0 ? '#dc2626' : '#16a34a' }};">
            <div class="lbl"><i class="fa-solid fa-clock-rotate-left" style="color: {{ $customer->total_outstanding > 0 ? '#dc2626' : '#16a34a' }};"></i> Outstanding Balance</div>
            <div id="metric-total-outstanding" class="val" style="color: {{ $customer->total_outstanding > 0 ? '#dc2626' : '#166534' }};">
                ₹{{ number_format($customer->total_outstanding, 2) }}
            </div>
        </div>
        <div class="metric-card-box" style="border-left: 4px solid #f59e0b;">
            <div class="lbl"><i class="fa-solid fa-folder-tree" style="color: #f59e0b;"></i> Total Services</div>
            <div id="metric-total-apps" class="val">{{ $customer->applications->count() }}</div>
        </div>
    </div>

    <!-- 3. UNIFIED CUSTOMER SERVICES SPREADSHEET (Fast Entry Style: Live Row on Top + Old Services Below) -->
    @php
        $uniqueMainServices = $activeServices->pluck('main_service_name')->filter()->unique()->sort()->values();
        $formattedApps = $customer->applications->map(function ($app) use ($customer) {
            return [
                'id' => $app->id,
                'application_number' => $app->application_number,
                'service_id' => $app->service_id,
                'service_name' => $app->service?->main_service_name ?? 'Service',
                'sub_service' => $app->sub_service ?: ($app->service?->sub_service_name ?? '-'),
                'application_date' => $app->created_at ? $app->created_at->format('d-m-Y') : 'Today',
                'application_date_time' => $app->created_at ? $app->created_at->format('d-m-Y h:i A') : ($app->application_date ? $app->application_date->format('d-m-Y') : 'Today'),
                'rate' => (float) $app->total_amount,
                'received' => (float) $app->received_amount,
                'remaining' => (float) $app->remaining_amount,
                'payment_mode' => $app->payment_mode ?: 'Cash',
                'status' => $app->work_status ?? 'PENDING',
                'expected_days' => (int) ($app->service?->expected_processing_days ?? 7),
                'main_service_name' => $app->service?->main_service_name ?? 'Service',
                'work_details' => $app->work_details ?? '',
                'payment_remarks' => $app->payment_remarks ?? '',
                'follow_up_date' => $app->follow_up_date ? $app->follow_up_date->format('Y-m-d') : '',
                'portal_link' => $app->service?->work_portal_link ?: $app->service?->service_portal_link,
                'tutorial_link' => $app->service?->video_instruction_link,
                'assigned_employee_id' => $app->assigned_employee_id,
                'operator' => $app->assignedEmployee?->user?->name ?? 'Unassigned',
                'customer_name' => $customer->name,
                'customer_mobile' => $customer->mobile,
                'family_member_id' => $app->family_member_id,
                'beneficiary_name' => $app->familyMember ? $app->familyMember->name : $customer->name,
                'beneficiary_relation' => $app->familyMember ? $app->familyMember->relation_label : 'Head (Self)',
                'show_url' => route('applications.show', $app->id),
                'receipt_url' => route('applications.receipt', $app->id),
            ];
        });
    @endphp

    <div class="services-spreadsheet-card">
        <div class="services-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-table-cells" style="color: #38bdf8;"></i>
                <span style="font-weight: 700; font-size: 13px; text-transform: uppercase;">
                    CUSTOMER SERVICES & WORK DESK (New Service Entry Row + All Customer Services Below)
                </span>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="button" id="btn-cust-combined-receipt" onclick="openCustomerCombinedReceipt()"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 6px; border: 1.5px solid #475569; background: #1e293b; color: #94a3b8; font-size: 11.5px; font-weight: 700; cursor: not-allowed;"
                        disabled title="Select services using checkboxes to print/share combined receipt">
                    <i class="fa-solid fa-receipt"></i> Combined Receipt (<span id="cust-combined-receipt-count">0</span>)
                </button>
                <div id="customer-show-filter-toolbar"></div>
                <span id="services-badge" class="badge" style="background: #1e293b; color: #38bdf8; border: 1px solid #334155; font-weight: 800; font-size: 11.5px;">
                    {{ $customer->applications->count() }} Services
                </span>
                <span style="font-size: 11.5px; color: #94a3b8; font-weight: 600;">
                    <i class="fa-solid fa-keyboard" style="color: #f59e0b;"></i> Tab across cells | Enter to save
                </span>
            </div>
        </div>

        <!-- STATUS COMBOBOX DATALIST -->
        <datalist id="status-datalist">
            <option value="IN_PROGRESS">IN_PROGRESS</option>
            <option value="PENDING">PENDING</option>
            <option value="READY">READY</option>
            <option value="DELIVERED">DELIVERED</option>
            <option value="SUBMITTED">SUBMITTED</option>
            <option value="APPROVED">APPROVED</option>
            <option value="REJECTED">REJECTED</option>
        </datalist>

        <!-- PAYMENT MODE COMBOBOX DATALIST (Supports Standard + Custom Typed Modes) -->
        <datalist id="customer_payment_mode_datalist">
            @foreach($existingPaymentModes ?? ['Cash', 'Online', 'UPI', 'Google Pay', 'PhonePe', 'Cheque', 'Bank Transfer'] as $pmode)
                <option value="{{ $pmode }}">{{ $pmode }}</option>
            @endforeach
        </datalist>

        <!-- TABLE SCROLL WRAPPER (Compact, Fits Screen Without Horizontal Scroll) -->
        <div class="excel-table-scroll-wrapper">
            <table id="customer-services-table" class="pocket-excel-table">
                <thead>
                    <tr>
                        <th style="width: 175px; min-width: 175px; padding: 8px 10px;">
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <input type="checkbox" id="cust-select-all-receipt" onchange="toggleAllCustomerReceiptChecks(this.checked)"
                                       title="Select All Services for Combined Receipt"
                                       style="width: 14px; height: 14px; cursor: pointer; accent-color: #16a34a;">
                                <span># SR Number</span>
                            </div>
                        </th>
                        <th style="min-width: 150px;">
                            <div class="excel-th-inner">
                                <span>1. Main Service *</span>
                                <button type="button" class="excel-col-filter-btn" data-col="main_service" title="Filter by Main Service">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th style="min-width: 190px;">
                            <div class="excel-th-inner">
                                <span>2. Sub Service *</span>
                                <button type="button" class="excel-col-filter-btn" data-col="sub_service" title="Filter by Sub Service">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th style="min-width: 85px; color: #38bdf8; text-align: center;">Exp. Days</th>
                        <th style="min-width: 125px; width: 130px;">3. Rate (₹) *</th>
                        <th style="min-width: 115px; width: 120px; color: #86efac;">4. Received (₹)</th>
                        <th style="min-width: 120px; width: 125px;">5. Remaining (₹)</th>
                        <th style="min-width: 125px; width: 130px; color: #c084fc; text-align: center;">6. Payment Mode</th>
                        <th style="min-width: 140px; color: #38bdf8;">7. Work Details</th>
                        <th style="min-width: 140px; color: #10b981;">8. Pending Remark</th>
                        <th style="min-width: 125px;">
                            <div class="excel-th-inner">
                                <span>9. Operator</span>
                                <button type="button" class="excel-col-filter-btn" data-col="operator" title="Filter by Operator">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th style="min-width: 125px; color: #fbbf24;">
                            <div class="excel-th-inner">
                                <span>10. Follow-Up Date</span>
                                <button type="button" class="excel-col-filter-btn" data-col="followup_date" title="Filter by Follow-Up Date">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th class="sticky-status-th" style="width: 195px; min-width: 195px; max-width: 195px; color: #f59e0b; text-align: center;">
                            <div class="excel-th-inner">
                                <span>11. Status</span>
                                <button type="button" class="excel-col-filter-btn" data-col="status" title="Filter by Status">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                                <button type="button" onclick="openStatusReorderModal()" title="Change Status Sequence (Drag & Drop)" style="background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 11px; padding: 2px 4px;">
                                    <i class="fa-solid fa-arrow-down-up-across-line"></i>
                                </button>
                            </div>
                        </th>
                        <th class="sticky-action-th" style="width: 210px; min-width: 210px; max-width: 210px; text-align: center;">Actions & Quick Links</th>
                    </tr>
                </thead>
                <tbody id="services-tbody">
                    <!-- ACTIVE EXCEL LIVE INPUT ROW (Always on Top for instant 5-second entry) -->
                    <tr id="active-service-row" class="active-entry-row">
                        <!-- SR Number Column -->
                        <td style="width: 175px; min-width: 175px; padding: 6px 10px;">
                            <span class="badge" style="background: #f59e0b; color: white; font-weight: 800; font-size: 10px; padding: 4px 6px; border-radius: 4px; font-family: var(--font-mono);">
                                <i class="fa-solid fa-plus"></i> NEW
                            </span>
                            <div style="font-size: 10.5px; color: #64748b; font-family: var(--font-mono); font-weight: 600; margin-top: 3px; white-space: nowrap;">
                                <i class="fa-regular fa-clock" style="font-size: 9px; color: #94a3b8; margin-right: 2px;"></i>Today
                            </div>
                            <div id="se-active-beneficiary-tag" style="margin-top: 4px;"></div>
                        </td>

                        <!-- 1. Main Service -->
                        <td>
                            <select id="se_main_service" class="excel-select" onchange="onMainServiceChange(this.value)"
                                    style="font-weight: 700; text-transform: uppercase;">
                                <option value="">-- Main Service --</option>
                                @foreach($uniqueMainServices as $mainName)
                                    <option value="{{ $mainName }}">{{ strtoupper($mainName) }}</option>
                                @endforeach
                            </select>
                        </td>

                        <!-- 2. Sub Service -->
                        <td style="padding: 4px 6px;">
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <select id="se_sub_service_select" class="excel-select" onchange="onSubServiceChange(this.value)" disabled
                                        style="font-weight: 600; flex: 1;">
                                    <option value="">-- Choose Sub Service --</option>
                                </select>
                                <button type="button" id="btn-view-service-docs" class="btn-doc-eye" onclick="openDocsModal(event)"
                                        title="View Required Documents">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </td>

                        <!-- Expected Days Column -->
                        <td style="text-align: center; padding: 4px 6px; white-space: nowrap;">
                            <span id="se_expected_days_badge" class="badge"
                                  style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                -
                            </span>
                        </td>

                        <!-- 3. Rate (₹) -->
                        <td>
                            <input type="number" step="0.01" id="se_rate" class="excel-input font-mono font-bold"
                                   placeholder="0.00" oninput="calculateRemaining()" onkeydown="handleActiveRowKey(event)">
                        </td>

                        <!-- 4. Received (₹) -->
                        <td>
                            <input type="number" step="0.01" id="se_received" class="excel-input font-mono font-bold"
                                   placeholder="0.00" style="color: #166534;" oninput="calculateRemaining()" onkeydown="handleActiveRowKey(event)">
                        </td>

                        <!-- 5. Remaining (₹) -->
                        <td>
                            <input type="text" id="se_remaining" class="excel-input font-mono font-bold"
                                   placeholder="₹ 0.00" readonly tabindex="-1" style="background: #f8fafc;">
                        </td>

                        <!-- 6. Payment Mode (Pending, Cash, Online, plus Add Custom...) -->
                        <td style="padding: 4px 6px;">
                            <select id="se_payment_mode" class="excel-select font-bold payment-mode-select"
                                    data-prev="Pending"
                                    onchange="onCustomerPaymentModeChange(this)"
                                    onkeydown="handleActiveRowKey(event)"
                                    style="width: 100%; height: 34px; font-size: 12px; font-weight: 700; color: #4338ca; border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 2px 6px; cursor: pointer; background: #ffffff;"
                                    title="Payment Mode: Pending, Cash, Online, or Add Custom...">
                                <option value="Pending" selected>Pending</option>
                                <option value="Cash">Cash</option>
                                <option value="Online">Online</option>
                                <option value="__NEW_PAYMENT_MODE__" style="color: #0284c7; font-weight: 800;">➕ नवीन जोडा (Add New)...</option>
                            </select>
                        </td>

                        <!-- 7. Work Details -->
                        <td>
                            <textarea id="se_work_details" class="excel-work-details"
                                      placeholder="Work details / notes..."
                                      rows="1" oninput="autoExpandWorkDetails(this)" onfocus="autoExpandWorkDetails(this)" onblur="minimizeWorkDetails(this)" onkeydown="handleActiveRowKey(event)"></textarea>
                        </td>

                        <!-- 8. Pending Remark -->
                        <td>
                            <textarea id="se_payment_remarks" class="excel-work-details"
                                      placeholder="Pending remark / notes..."
                                      rows="1" oninput="autoExpandWorkDetails(this)" onfocus="autoExpandWorkDetails(this)" onblur="minimizeWorkDetails(this)" onkeydown="handleActiveRowKey(event)"></textarea>
                        </td>

                        <!-- 9. Operator -->
                        <td>
                            <select id="se_operator" class="excel-select font-semibold" onkeydown="handleActiveRowKey(event)">
                                <option value="">-- Operator --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ Auth::user()?->employee?->id == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->user?->name ?? 'Staff #' . $emp->id }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <!-- 8. Follow-Up Date -->
                        <td>
                            <input type="date" id="se_followup" class="excel-input"
                                   value="{{ date('Y-m-d') }}"
                                   style="font-size: 11.5px; font-weight: 600; color: #475569;"
                                   title="Pick follow-up date for reminders and citizen tracking"
                                   onkeydown="handleActiveRowKey(event)">
                        </td>

                        <!-- 9. Status (Sticky Right) -->
                        <td class="sticky-status-td" style="padding: 4px 6px;">
                            <select id="se_status" class="excel-select font-bold status-select"
                                    data-prev="IN_PROGRESS"
                                    onchange="onActiveStatusSelectChange(this)"
                                    onkeydown="handleActiveRowKey(event)"
                                    style="text-align: center;">
                                <option value="IN_PROGRESS" selected>IN_PROGRESS</option>
                                <option value="PENDING">PENDING</option>
                                <option value="INQUIRY">INQUIRY</option>
                                <option value="RETURN">RETURN</option>
                                <option value="WAITING FOR DOCS">WAITING FOR DOCS</option>
                                <option value="SUBMITTED">SUBMITTED</option>
                                <option value="READY">READY</option>
                                <option value="DELIVERED">DELIVERED</option>
                                <option value="REJECTED">REJECTED</option>
                                <option value="__NEW_CUSTOM__">➕ Custom Status...</option>
                                <option value="__REORDER_STATUSES__">⇅ Reorder Sequence (क्रम बदला)...</option>
                            </select>
                        </td>

                        <!-- Actions (Sticky Right) -->
                        <td class="sticky-action-td" style="text-align: center; white-space: nowrap; padding: 4px 6px; width: 210px; min-width: 210px; max-width: 210px;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: nowrap;">
                                <button type="button" id="btn-save-service" class="btn-save-excel-row" onclick="saveActiveServiceRow()"
                                        style="height: 27px; padding: 0 10px; font-size: 11px; font-weight: 800; border-radius: 4px; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: white; border: 1px solid #c2410c; display: inline-flex; align-items: center; gap: 4px; cursor: pointer;"
                                        title="Save service entry to customer profile (Enter)">
                                    <i class="fa-solid fa-check"></i> Save
                                </button>
                                <a id="row-btn-apply" href="#" target="_blank" class="btn-row-action btn-row-apply" style="display: none;" title="Apply on Portal">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a id="row-btn-tutorial" href="#" target="_blank" class="btn-row-action btn-row-tutorial" style="display: none;" title="Watch Tutorial Video">
                                    <i class="fa-solid fa-video"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- COMMITTED ROWS WILL BE POPULATED DYNAMICALLY BELOW -->
                </tbody>
            </table>
        </div>
    </div>
</div>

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
            <button type="button" onclick="closeDocsModal()" class="btn btn-sm btn-secondary"
                    style="font-size: 12.5px; font-weight: 600; padding: 7px 16px; border-radius: 6px;">
                Close
            </button>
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

<!-- Modal: Add / Edit Family Member Popup -->
<div id="modal-add-family-member" class="modal-overlay" style="display: none;" onclick="closeAddFamilyMemberModal(event)">
    <div class="confirm-modal-card" style="position: relative; background: #ffffff; width: 100%; max-width: 490px; border-radius: 14px; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5); border: 1.5px solid #cbd5e1; overflow: hidden; animation: modalScaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);" onclick="event.stopPropagation()">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #f8fafc; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(2, 132, 199, 0.25); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i id="fm-modal-icon" class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 id="fm-modal-title" style="margin: 0; font-size: 15px; font-weight: 700; color: #ffffff;">Add Family Member</h3>
                    <p id="fm-modal-subtitle" style="margin: 2px 0 0 0; font-size: 11.5px; color: #94a3b8; font-weight: 500;">कुटुंब सदस्य / नवीन लाभार्थी जोडा</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeAddFamilyMemberModal()" title="Close" style="background: transparent; border: none; font-size: 24px; color: #94a3b8; cursor: pointer; line-height: 1; padding: 2px 6px;">
                &times;
            </button>
        </div>

        <!-- Body -->
        <form id="form-add-family-member" onsubmit="submitAddFamilyMember(event)" style="padding: 20px 22px;">
            <input type="hidden" id="fm_edit_id" value="">

            <!-- Customer Head Banner -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between;">
                <div style="font-size: 11.5px; color: #64748b; font-weight: 600;">
                    HEAD OF FAMILY: <strong style="color: #0f172a;">{{ $customer->name }}</strong>
                </div>
                <div style="font-size: 11.5px; color: #64748b; font-family: monospace;">{{ $customer->mobile }}</div>
            </div>

            <!-- Member Full Name -->
            <div style="margin-bottom: 14px;">
                <label for="fm_name" style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                    Member Full Name (पूर्ण नाव) <span style="color: #dc2626;">*</span>
                </label>
                <input type="text" id="fm_name" required class="form-control"
                       placeholder="उदा. राहुल राजेश पाटील"
                       style="height: 40px; font-size: 13.5px; font-weight: 700; border: 1.5px solid #cbd5e1; border-radius: 8px;">
            </div>

            <!-- Relation & Gender Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <!-- Relation -->
                <div>
                    <label for="fm_relation" style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                        Relationship (नाते) <span style="color: #dc2626;">*</span>
                    </label>
                    <select id="fm_relation" required class="form-control" onchange="onFamilyRelationChange(this.value)"
                            style="height: 40px; font-size: 13px; font-weight: 700; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                        <option value="">-- नाते निवडा --</option>
                        <option value="SON">Son (मुलगा)</option>
                        <option value="DAUGHTER">Daughter (मुलगी)</option>
                        <option value="WIFE">Wife (पत्नी)</option>
                        <option value="HUSBAND">Husband (पती)</option>
                        <option value="FATHER">Father (वडील)</option>
                        <option value="MOTHER">Mother (आई)</option>
                        <option value="BROTHER">Brother (भाऊ)</option>
                        <option value="SISTER">Sister (बहीण)</option>
                        <option value="OTHER">Other (इतर)</option>
                    </select>
                </div>

                <!-- Gender -->
                <div>
                    <label for="fm_gender" style="display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                        Gender (लिंग)
                    </label>
                    <select id="fm_gender" class="form-control"
                            style="height: 40px; font-size: 13px; font-weight: 600; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                        <option value="MALE">Male (पुरुष)</option>
                        <option value="FEMALE">Female (स्त्री)</option>
                        <option value="OTHER">Other (इतर)</option>
                    </select>
                </div>
            </div>

            <!-- Birth Date & Age Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <!-- Birth Date -->
                <div>
                    <label for="fm_dob" style="display: block; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                        Birth Date (जन्मतारीख)
                    </label>
                    <input type="date" id="fm_dob" class="form-control" onchange="onFamilyDobChange(this.value)"
                           style="height: 40px; font-size: 12.5px; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                </div>

                <!-- Age -->
                <div>
                    <label for="fm_age" style="display: block; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                        Age (वय)
                    </label>
                    <input type="number" id="fm_age" min="0" max="130" class="form-control" placeholder="उदा. 24"
                           style="height: 40px; font-size: 13px; font-weight: 600; border: 1.5px solid #cbd5e1; border-radius: 8px;">
                </div>
            </div>

            <!-- Member Mobile (Optional) -->
            <div style="margin-bottom: 14px;">
                <label for="fm_mobile" style="display: block; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                    Mobile Number (ऐच्छिक - स्वतंत्र असल्यास)
                </label>
                <input type="tel" id="fm_mobile" class="form-control font-mono" maxlength="15"
                       placeholder="उदा. 9822012345 (रिकामे ठेवल्यास मुख्य नंबर वापरला जाईल)"
                       style="height: 40px; font-size: 13px; border: 1.5px solid #cbd5e1; border-radius: 8px;">
            </div>

            <!-- Member Notes (Optional) -->
            <div style="margin-bottom: 18px;">
                <label for="fm_notes" style="display: block; font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                    Notes / Remarks (टीप - ऐच्छिक)
                </label>
                <input type="text" id="fm_notes" class="form-control"
                       placeholder="उदा. आधार कार्ड क्रमांक किंवा इतर तपशील..."
                       style="height: 38px; font-size: 12.5px; border: 1.5px solid #cbd5e1; border-radius: 8px;">
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 14px;">
                <button type="button" class="btn btn-secondary" onclick="closeAddFamilyMemberModal()" style="font-weight: 600; padding: 9px 16px; font-size: 12.5px; border-radius: 8px;">
                    Cancel
                </button>
                <button type="submit" id="btn-submit-family-member" class="btn btn-primary"
                        style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border-color: #0284c7; font-weight: 700; padding: 9px 20px; font-size: 13px; border-radius: 8px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);">
                    <i id="fm-submit-icon" class="fa-solid fa-check"></i> <span id="fm-submit-label">Save & Select Member</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// ==========================================
// 1. DATA MASTER & STATE
// ==========================================
const currentCustomerId = {{ $customer->id }};
window.allServices = @json($activeServices);
const allServices = window.allServices;
window.allEmployees = @json($employees);
const allEmployees = window.allEmployees;
const IS_ADMIN = {{ auth()->user()?->isAdmin() ? 'true' : 'false' }};
const CAN_DELETE_SERVICES = {{ auth()->user()?->canDeleteServices() ? 'true' : 'false' }};
let loadedApplications = {};
const initialApps = @json($formattedApps);
const currentCustomerName = @json($customer->name);
const currentCustomerMobile = @json($customer->mobile);
let currentFamilyMembers = @json($formattedFamilyMembers ?? []);
window.activeFamilyFilter = 'ALL';
window.activeBeneficiaryMemberId = null;
let currentCustomerAllApplications = [...initialApps];

// ==========================================
// FAMILY MEMBERS / BENEFICIARY MANAGEMENT
// ==========================================
function renderFamilyMembers(members) {
    const container = document.getElementById('family-members-pills');
    const countBadge = document.getElementById('family-members-count-badge');
    if (!container) return;

    const totalCount = 1 + (members ? members.length : 0);
    if (countBadge) countBadge.textContent = `${totalCount} Members`;

    const totalAppsCount = currentCustomerAllApplications.length;
    const headAppsCount = currentCustomerAllApplications.filter(a => !a.family_member_id || a.family_member_id == 0).length;

    const isAllActive = (window.activeFamilyFilter === 'ALL');
    const isHeadActive = (window.activeFamilyFilter === 'HEAD');

    let html = `
        <div class="fm-pill ${isAllActive ? 'active' : ''}" id="fm-pill-all" onclick="selectFamilyBeneficiary('ALL')" title="सर्व कुटुंबाच्या सेवा दाखवा (Show all family services)">
            <i class="fa-solid fa-users-viewfinder"></i>
            <span>सर्व कुटुंब (All)</span>
            <span class="fm-count-badge">${totalAppsCount}</span>
        </div>
        <div class="fm-pill ${isHeadActive ? 'active' : ''}" id="fm-pill-head" onclick="selectFamilyBeneficiary('HEAD')" title="Services for Head (Self)">
            <i class="fa-solid fa-user-tie"></i>
            <span id="fm-head-name">${escapeHtml(currentCustomerName)}</span>
            <span class="fm-relation-tag">Head (Self)</span>
            <span class="fm-count-badge">${headAppsCount}</span>
        </div>
    `;

    if (members && members.length > 0) {
        members.forEach(m => {
            const isActive = (window.activeFamilyFilter == m.id);
            const relationLabel = m.relation_label || m.relation;
            const mAppsCount = currentCustomerAllApplications.filter(a => a.family_member_id == m.id).length;
            html += `
                <div class="fm-pill ${isActive ? 'active' : ''}" id="fm-pill-${m.id}" onclick="selectFamilyBeneficiary(${m.id})" title="Click to view & record services for ${escapeHtml(m.name)}">
                    <i class="fa-solid fa-user"></i>
                    <span>${escapeHtml(m.name)}</span>
                    <span class="fm-relation-tag">${escapeHtml(relationLabel)}</span>
                    <span class="fm-count-badge">${mAppsCount}</span>
                    <button type="button" class="fm-edit-btn" onclick="openEditFamilyMemberModal(${m.id}, event)" title="Edit / View details of ${escapeHtml(m.name)}">
                        <i class="fa-solid fa-pencil"></i>
                    </button>
                    ${IS_ADMIN ? `<button type="button" class="fm-delete-btn" onclick="deleteFamilyMember(${m.id}, event)" title="Remove ${escapeHtml(m.name)}">&times;</button>` : ''}
                </div>
            `;
        });
    }

    container.innerHTML = html;
    updateActiveBeneficiaryIndicator();
}

function selectFamilyBeneficiary(filterKey) {
    if (filterKey === 'ALL') {
        window.activeFamilyFilter = 'ALL';
        window.activeBeneficiaryMemberId = null;
    } else if (filterKey === 'HEAD' || filterKey === null) {
        window.activeFamilyFilter = 'HEAD';
        window.activeBeneficiaryMemberId = null;
    } else {
        const memId = parseInt(filterKey);
        window.activeFamilyFilter = memId;
        window.activeBeneficiaryMemberId = memId;
    }

    renderFamilyMembers(currentFamilyMembers || []);
    updateActiveBeneficiaryIndicator();
    filterServicesTableByActiveMember();
}

function filterServicesTableByActiveMember() {
    const tbody = document.getElementById('services-tbody');
    if (!tbody) return;

    const committedRows = tbody.querySelectorAll('tr.committed-row');

    committedRows.forEach(row => {
        const appId = row.dataset.appId || row.id.replace('committed-row-', '');
        const app = loadedApplications[appId];
        if (!app) return;

        let isMatch = false;
        if (window.activeFamilyFilter === 'ALL') {
            isMatch = true;
        } else if (window.activeFamilyFilter === 'HEAD') {
            isMatch = (!app.family_member_id || app.family_member_id == 0);
        } else {
            isMatch = (app.family_member_id == window.activeFamilyFilter);
        }

        if (isMatch) {
            delete row.dataset.familyHidden;
            row.style.display = '';
        } else {
            row.dataset.familyHidden = 'true';
            row.style.display = 'none';
        }
    });

    if (window.customerShowFilter) {
        window.customerShowFilter.refresh();
    }

    // Now check actually visible rows after both family filter and column filters applied
    const visibleCount = Array.from(committedRows).filter(r => r.style.display !== 'none').length;

    let emptyRow = document.getElementById('member-empty-services-row');
    if (visibleCount === 0) {
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.id = 'member-empty-services-row';
            tbody.appendChild(emptyRow);
        }
        let memName = 'या सदस्यासाठी';
        if (window.activeFamilyFilter === 'HEAD') {
            memName = currentCustomerName;
        } else if (window.activeFamilyFilter === 'ALL') {
            memName = 'कुटुंबासाठी';
        } else if (currentFamilyMembers) {
            const m = currentFamilyMembers.find(x => x.id == window.activeFamilyFilter);
            if (m) memName = `${m.name} (${m.relation_label || m.relation})`;
        }
        emptyRow.innerHTML = `
            <td colspan="15" style="text-align: center; padding: 22px 12px; background: #f8fafc; color: #64748b; font-weight: 600; border-bottom: 1px solid #e2e8f0;">
                <i class="fa-solid fa-folder-open" style="font-size: 24px; color: #94a3b8; display: block; margin-bottom: 6px;"></i>
                <div style="font-size: 13px; color: #1e293b;"><strong>${escapeHtml(memName)}</strong> यांच्यासाठी अजून कोणतीही सेवा नोंदवलेली नाही.</div>
                <div style="font-size: 11px; color: #64748b; margin-top: 3px;">नवीन सेवा जोडण्यासाठी वरील पिवळ्या रो (New Row) मध्ये सेवा निवडून सेव्ह (Enter) करा.</div>
            </td>
        `;
        emptyRow.style.display = '';
    } else if (emptyRow) {
        emptyRow.style.display = 'none';
    }

    const badge = document.getElementById('services-count-badge');
    if (badge) {
        let filterName = 'सर्व कुटुंब';
        if (window.activeFamilyFilter === 'HEAD') {
            filterName = currentCustomerName;
        } else if (window.activeFamilyFilter !== 'ALL' && currentFamilyMembers) {
            const m = currentFamilyMembers.find(x => x.id == window.activeFamilyFilter);
            if (m) filterName = m.name;
        }
        if (window.activeFamilyFilter === 'ALL') {
            badge.innerText = `${visibleCount} SERVICES (ALL FAMILY)`;
        } else {
            badge.innerText = `${visibleCount} SERVICES (${filterName.toUpperCase()})`;
        }
    }
}

function updateActiveBeneficiaryIndicator() {
    const tag = document.getElementById('se-active-beneficiary-tag');
    if (!tag) return;

    if (window.activeBeneficiaryMemberId && currentFamilyMembers) {
        const mem = currentFamilyMembers.find(m => m.id == window.activeBeneficiaryMemberId);
        if (mem) {
            tag.innerHTML = `
                <span class="badge" style="background: #0284c7; color: white; font-size: 9.5px; font-weight: 700; padding: 2px 5px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px;" title="This service will be recorded for ${escapeHtml(mem.name)}">
                    <i class="fa-solid fa-users"></i> For: ${escapeHtml(mem.name)} (${escapeHtml(mem.relation_label || mem.relation)})
                </span>
            `;
            return;
        }
    }

    // Default: Head (Self)
    tag.innerHTML = `
        <span class="badge" style="background: #e2e8f0; color: #475569; font-size: 9.5px; font-weight: 700; padding: 2px 5px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px;" title="This service will be recorded for Head of Family">
            <i class="fa-solid fa-user-check"></i> For: ${escapeHtml(currentCustomerName)} (Self)
        </span>
    `;
}

function openAddFamilyMemberModal() {
    document.getElementById('form-add-family-member')?.reset();
    const editIdEl = document.getElementById('fm_edit_id');
    if (editIdEl) editIdEl.value = '';

    const titleEl = document.getElementById('fm-modal-title');
    const subEl = document.getElementById('fm-modal-subtitle');
    const iconEl = document.getElementById('fm-modal-icon');
    const submitLabel = document.getElementById('fm-submit-label');

    if (titleEl) titleEl.textContent = 'Add Family Member';
    if (subEl) subEl.textContent = 'कुटुंब सदस्य / नवीन लाभार्थी जोडा';
    if (iconEl) iconEl.className = 'fa-solid fa-user-plus';
    if (submitLabel) submitLabel.textContent = 'Save & Select Member';

    const modal = document.getElementById('modal-add-family-member');
    if (modal) {
        modal.classList.add('open');
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('z-index', '999999999', 'important');
        setTimeout(() => {
            document.getElementById('fm_name')?.focus();
        }, 100);
    }
}

function openEditFamilyMemberModal(memberId, e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    if (!currentFamilyMembers || !Array.isArray(currentFamilyMembers)) {
        return;
    }

    const member = currentFamilyMembers.find(m => m.id == memberId);
    if (!member) {
        alert('Family member details not found.');
        return;
    }

    const editIdEl = document.getElementById('fm_edit_id');
    if (editIdEl) editIdEl.value = member.id;
    document.getElementById('fm_name').value = member.name || '';
    document.getElementById('fm_relation').value = member.relation || '';
    document.getElementById('fm_gender').value = member.gender || 'MALE';
    document.getElementById('fm_dob').value = member.birth_date || '';
    document.getElementById('fm_age').value = member.age || '';
    document.getElementById('fm_mobile').value = member.mobile || '';
    const notesEl = document.getElementById('fm_notes');
    if (notesEl) notesEl.value = member.notes || '';

    const titleEl = document.getElementById('fm-modal-title');
    const subEl = document.getElementById('fm-modal-subtitle');
    const iconEl = document.getElementById('fm-modal-icon');
    const submitLabel = document.getElementById('fm-submit-label');

    if (titleEl) titleEl.textContent = 'Edit Family Member';
    if (subEl) subEl.textContent = 'सदस्य माहिती संपादित करा (Update Details)';
    if (iconEl) iconEl.className = 'fa-solid fa-user-pen';
    if (submitLabel) submitLabel.textContent = 'Save Changes (बदल जतन करा)';

    const modal = document.getElementById('modal-add-family-member');
    if (modal) {
        modal.classList.add('open');
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('z-index', '999999999', 'important');
        setTimeout(() => {
            document.getElementById('fm_name')?.focus();
            document.getElementById('fm_name')?.select();
        }, 100);
    }
}

function closeAddFamilyMemberModal(e) {
    if (e && e.target && e.target.id !== 'modal-add-family-member' && !e.target.classList.contains('modal-close-btn') && !e.target.closest('.modal-close-btn') && e.target.tagName !== 'BUTTON') {
        return;
    }
    const modal = document.getElementById('modal-add-family-member');
    if (modal) {
        modal.classList.remove('open');
        modal.style.setProperty('display', 'none', 'important');
        modal.style.setProperty('opacity', '0', 'important');
        modal.style.setProperty('visibility', 'hidden', 'important');
    }
}

function onFamilyRelationChange(relation) {
    const genderSel = document.getElementById('fm_gender');
    if (!genderSel) return;
    if (['SON', 'HUSBAND', 'FATHER', 'BROTHER'].includes(relation)) {
        genderSel.value = 'MALE';
    } else if (['DAUGHTER', 'WIFE', 'MOTHER', 'SISTER'].includes(relation)) {
        genderSel.value = 'FEMALE';
    }
}

function onFamilyDobChange(dobStr) {
    if (!dobStr) return;
    const dob = new Date(dobStr);
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }
    if (age >= 0 && age <= 130) {
        const ageInput = document.getElementById('fm_age');
        if (ageInput) ageInput.value = age;
    }
}

function submitAddFamilyMember(e) {
    if (e) e.preventDefault();

    const editId = document.getElementById('fm_edit_id')?.value;
    const name = document.getElementById('fm_name')?.value?.trim();
    const relation = document.getElementById('fm_relation')?.value;
    const gender = document.getElementById('fm_gender')?.value || 'MALE';
    const dob = document.getElementById('fm_dob')?.value || null;
    const age = document.getElementById('fm_age')?.value || null;
    const mobile = document.getElementById('fm_mobile')?.value?.trim() || null;
    const notes = document.getElementById('fm_notes')?.value?.trim() || null;

    if (!name) {
        alert('Please enter member full name.');
        document.getElementById('fm_name')?.focus();
        return;
    }
    if (!relation) {
        alert('Please select relationship.');
        document.getElementById('fm_relation')?.focus();
        return;
    }

    const btn = document.getElementById('btn-submit-family-member');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
    }

    const isEdit = Boolean(editId);
    const url = isEdit ? `/fast-entry/family-members/${editId}` : '{{ route("fast_entry.family_members.store") }}';
    const method = isEdit ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            customer_id: currentCustomerId,
            name: name,
            relation: relation,
            gender: gender,
            birth_date: dob,
            age: age ? parseInt(age) : null,
            mobile: mobile,
            notes: notes
        })
    })
    .then(async res => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = `<i class="fa-solid fa-check"></i> <span id="fm-submit-label">${isEdit ? 'Save Changes' : 'Save & Select Member'}</span>`;
        }
        if (res.status === 401) {
            alert('Your session has expired. Please log in again.');
            window.location.href = '{{ route("login") }}';
            return null;
        }
        return await res.json();
    })
    .then(res => {
        if (!res) return;
        if (res.success) {
            closeAddFamilyMemberModal();
            currentFamilyMembers = res.family_members || [];
            if (!isEdit) {
                const newMemId = res.member ? res.member.id : null;
                window.activeBeneficiaryMemberId = newMemId;
                window.activeFamilyFilter = newMemId ? newMemId : 'ALL';
            }
            renderFamilyMembers(currentFamilyMembers);
            filterServicesTableByActiveMember();
            if (!isEdit) {
                document.getElementById('se_main_service')?.focus();
            }
        } else {
            alert('Error: ' + (res.message || 'Failed to save family member.'));
        }
    })
    .catch(err => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = `<i class="fa-solid fa-check"></i> <span id="fm-submit-label">${isEdit ? 'Save Changes' : 'Save & Select Member'}</span>`;
        }
        alert('Network error while saving family member.');
    });
}

function deleteFamilyMember(memberId, e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    if (!IS_ADMIN) {
        alert('Unauthorized: Only administrators can remove family members.');
        return;
    }
    if (!confirm('Are you sure you want to remove this family member?')) {
        return;
    }

    fetch(`/fast-entry/family-members/${memberId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(async res => res.json())
    .then(res => {
        if (res.success) {
            if (window.activeBeneficiaryMemberId == memberId) {
                window.activeBeneficiaryMemberId = null;
            }
            if (window.activeFamilyFilter == memberId) {
                window.activeFamilyFilter = 'ALL';
            }
            currentFamilyMembers = res.family_members || [];
            renderFamilyMembers(currentFamilyMembers);
            filterServicesTableByActiveMember();
        } else {
            alert('Error: ' + (res.message || 'Failed to remove member.'));
        }
    })
    .catch(() => alert('Network error while deleting member.'));
}

// Status storage key
const STATUS_STORAGE_KEY = 'maha_eseva_service_statuses';
const DEFAULT_SERVICE_STATUSES = {
    'DEFAULT': ['IN_PROGRESS', 'PENDING', 'READY', 'DELIVERED', 'SUBMITTED', 'APPROVED', 'REJECTED'],
    'PAN CARD': ['IN_PROGRESS', 'PENDING', 'DOCS_RECEIVED', 'NSDL_SUBMITTED', 'ACK_GENERATED', 'UNDER_VERIFICATION', 'PAN_ALLOTTED', 'READY', 'DELIVERED', 'REJECTED'],
    'VOTER ID': ['IN_PROGRESS', 'PENDING', 'FORM_6_SUBMITTED', 'BLO_VERIFICATION', 'ACCEPTED', 'EPIC_GENERATED', 'READY', 'DELIVERED', 'REJECTED'],
    'SHOP ACT': ['IN_PROGRESS', 'PENDING', 'INTIMATION_FILED', 'APPLICATION_SUBMITTED', 'FEE_PAID', 'CERTIFICATE_GENERATED', 'READY', 'DELIVERED', 'REJECTED'],
    'RATION CARD': ['IN_PROGRESS', 'PENDING', 'DOCS_UPLOADED', 'TAHSIL_SUBMISSION', 'INSPECTION_PENDING', 'APPROVED', 'READY', 'DELIVERED', 'REJECTED'],
    'AADHAAR': ['IN_PROGRESS', 'PENDING', 'UPDATE_APPOINTMENT', 'ENROLLMENT_DONE', 'UNDER_PROCESS', 'GENERATED', 'READY', 'DELIVERED'],
    'DRIVING LICENSE': ['IN_PROGRESS', 'PENDING', 'LEARNER_APPLIED', 'SLOT_BOOKED', 'TEST_PASSED', 'DL_APPROVED', 'SMART_CARD_PRINTED', 'READY', 'DELIVERED'],
    'INCOME CERTIFICATE': ['IN_PROGRESS', 'PENDING', 'TALATHI_REPORT', 'CIRCLE_OFFICER_APPROVED', 'TAHSILDAR_SIGN_PENDING', 'APPROVED', 'READY', 'DELIVERED'],
    'CASTE CERTIFICATE': ['IN_PROGRESS', 'PENDING', 'DOCS_SCRUTINY', 'SDO_SUBMISSION', 'VERIFICATION_PENDING', 'APPROVED', 'READY', 'DELIVERED']
};

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// ==========================================
// 2. STATUS COMBOBOX PERSISTENCE
// ==========================================
function getSavedStatusesForService(serviceName) {
    const rawKey = (serviceName || 'DEFAULT').trim().toUpperCase();
    let stored = {};
    try {
        stored = JSON.parse(localStorage.getItem(STATUS_STORAGE_KEY) || '{}');
    } catch(e) {
        stored = {};
    }

    const baseList = DEFAULT_SERVICE_STATUSES[rawKey] || DEFAULT_SERVICE_STATUSES['DEFAULT'];
    const customList = Array.isArray(stored[rawKey]) ? stored[rawKey] : [];
    return Array.from(new Set([...baseList, ...customList]));
}

function getSavedCustomerPaymentModes() {
    let modes = ['Pending', 'Cash', 'Online'];
    try {
        const stored = localStorage.getItem('maha_eseva_custom_payment_modes');
        if (stored) {
            const parsed = JSON.parse(stored);
            if (Array.isArray(parsed)) {
                parsed.forEach(m => {
                    if (m && !modes.some(x => x.toLowerCase() === m.toLowerCase())) {
                        modes.push(m);
                    }
                });
            }
        }
    } catch(e) {}
    return modes;
}

function registerCustomerPaymentMode(mode) {
    if (!mode) return;
    const val = mode.trim();
    if (!val || val === '__NEW_PAYMENT_MODE__') return;

    let storedModes = [];
    try {
        const stored = localStorage.getItem('maha_eseva_custom_payment_modes');
        if (stored) storedModes = JSON.parse(stored);
    } catch(e) {}
    if (!Array.isArray(storedModes)) storedModes = [];

    if (!storedModes.some(m => m.toLowerCase() === val.toLowerCase())) {
        storedModes.push(val);
        try {
            localStorage.setItem('maha_eseva_custom_payment_modes', JSON.stringify(storedModes));
        } catch(e) {}
    }
}

function getCustomerPaymentModeOptionsHtml(selectedVal = 'Pending') {
    const list = getSavedCustomerPaymentModes();
    const current = (selectedVal || 'Pending').trim();

    if (current && !list.some(m => m.toLowerCase() === current.toLowerCase())) {
        list.push(current);
    }

    let html = '';
    list.forEach(m => {
        const isSel = (m.toLowerCase() === current.toLowerCase()) ? 'selected' : '';
        html += `<option value="${escapeHtml(m)}" ${isSel}>${escapeHtml(m)}</option>`;
    });
    html += '<option value="__NEW_PAYMENT_MODE__" style="color: #0284c7; font-weight: 800;">➕ नवीन जोडा (Add New)...</option>';
    return html;
}

function renderActiveCustomerPaymentModeOptions(selectedVal = 'Pending') {
    const selectEl = document.getElementById('se_payment_mode');
    if (!selectEl) return;
    selectEl.innerHTML = getCustomerPaymentModeOptionsHtml(selectedVal);
    selectEl.dataset.prev = selectedVal;
}

function onCustomerPaymentModeChange(selectEl, appId = null) {
    if (!selectEl) return;
    if (selectEl.value === '__NEW_PAYMENT_MODE__') {
        const custom = prompt('नवीन Payment Mode चे नाव टाका (उदा. PhonePe, Google Pay, Cheque, UPI):');
        if (custom && custom.trim()) {
            const clean = custom.trim();
            registerCustomerPaymentMode(clean);

            // Update all payment mode selects on page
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
            if (appId) {
                autoSaveCommittedRow(appId);
            }
        } else {
            selectEl.value = selectEl.dataset.prev || 'Cash';
            return;
        }
    } else {
        selectEl.dataset.prev = selectEl.value;
        if (appId) {
            autoSaveCommittedRow(appId);
        }
    }
}

function initCustomerPaymentModes() {
    renderActiveCustomerPaymentModeOptions('Cash');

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

function recordCustomStatusForService(serviceName, val) {
    if (!val) return;
    const clean = val.trim().toUpperCase();
    if (!clean) return;

    const rawKey = (serviceName || 'DEFAULT').trim().toUpperCase();
    let stored = {};
    try {
        stored = JSON.parse(localStorage.getItem(STATUS_STORAGE_KEY) || '{}');
    } catch(e) {
        stored = {};
    }

    if (!Array.isArray(stored[rawKey])) {
        stored[rawKey] = [];
    }

    const baseList = DEFAULT_SERVICE_STATUSES[rawKey] || DEFAULT_SERVICE_STATUSES['DEFAULT'];
    if (!baseList.includes(clean) && !stored[rawKey].includes(clean)) {
        stored[rawKey].push(clean);
        localStorage.setItem(STATUS_STORAGE_KEY, JSON.stringify(stored));
    }

    updateStatusDatalistForService(rawKey);
}

function updateStatusDatalistForService(serviceName) {
    const datalist = document.getElementById('status-datalist');
    if (!datalist) return;
    const list = getSavedStatusesForService(serviceName);
    datalist.innerHTML = list.map(st => `<option value="${escapeHtml(st)}"></option>`).join('');
}

function ensureServiceStatusDatalist(serviceName) {
    const safeId = 'status-datalist-' + encodeURIComponent(serviceName || 'DEFAULT').replace(/%/g, '_');
    let datalist = document.getElementById(safeId);
    if (!datalist) {
        datalist = document.createElement('datalist');
        datalist.id = safeId;
        document.body.appendChild(datalist);
    }
    const list = getSavedStatusesForService(serviceName);
    datalist.innerHTML = list.map(st => `<option value="${escapeHtml(st)}"></option>`).join('');
    return safeId;
}

function applyStatusInputStyle(el) {
    if (!el) return;
    const val = (el.value || '').trim().toUpperCase();

    if (!val) {
        el.style.background = '#ffffff';
        el.style.color = '#334155';
        el.style.borderColor = '#cbd5e1';
    } else if (val.includes('READY') || val.includes('DONE') || val.includes('APPROVED') || val.includes('DELIVERED')) {
        el.style.background = '#dcfce7';
        el.style.color = '#166534';
        el.style.borderColor = '#86efac';
    } else if (val.includes('PEND') || val.includes('REJECT') || val.includes('CANCEL')) {
        el.style.background = '#fee2e2';
        el.style.color = '#dc2626';
        el.style.borderColor = '#fca5a5';
    } else if (val.includes('PROG') || val.includes('HOLD') || val.includes('WAIT') || val.includes('SUBMIT')) {
        el.style.background = '#fef3c7';
        el.style.color = '#b45309';
        el.style.borderColor = '#fde68a';
    } else {
        el.style.background = '#f3e8ff';
        el.style.color = '#6b21a8';
        el.style.borderColor = '#d8b4fe';
    }
}

function renderStatusOptionsHtml(currentStatus, serviceName) {
    const cleanCur = (currentStatus || 'PENDING').trim().toUpperCase();
    const serviceStatuses = (typeof getSavedStatusesForService === 'function' && serviceName) ? (getSavedStatusesForService(serviceName) || []) : [];
    const orderedList = (typeof getGlobalStatusOrder === 'function') ? getGlobalStatusOrder() : [
        'IN_PROGRESS',
        'PENDING',
        'INQUIRY',
        'RETURN',
        'WAITING FOR DOCS',
        'SUBMITTED',
        'READY',
        'DELIVERED',
        'REJECTED'
    ];
    const allStatuses = Array.from(new Set([...orderedList, ...serviceStatuses, cleanCur])).filter(Boolean);

    let html = '';
    allStatuses.forEach(st => {
        const isSel = (st === cleanCur) ? 'selected' : '';
        html += `<option value="${escapeHtml(st)}" ${isSel}>${escapeHtml(st)}</option>`;
    });
    html += `<option value="__NEW_CUSTOM__">➕ Custom Status...</option>`;
    html += `<option value="__REORDER_STATUSES__">⇅ Reorder Sequence (क्रम बदला)...</option>`;
    return html;
}

function refreshAllStatusDropdowns() {
    const seStatus = document.getElementById('se_status');
    if (seStatus) {
        const curVal = seStatus.value || seStatus.dataset.prev || 'IN_PROGRESS';
        seStatus.innerHTML = renderStatusOptionsHtml(curVal);
        seStatus.value = curVal;
        applyStatusInputStyle(seStatus);
    }
    document.querySelectorAll('.status-select').forEach(sel => {
        if (sel.id !== 'se_status') {
            const curVal = sel.value || sel.dataset.prev || 'PENDING';
            sel.innerHTML = renderStatusOptionsHtml(curVal);
            sel.value = curVal;
            applyStatusInputStyle(sel);
        }
    });
}

function onCommittedStatusSelectChange(selectEl, appId) {
    if (!selectEl) return;
    if (selectEl.value === '__REORDER_STATUSES__') {
        selectEl.value = selectEl.dataset.prev || 'PENDING';
        applyStatusInputStyle(selectEl);
        openStatusReorderModal();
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
    autoSaveCommittedRow(appId);
}

function onActiveStatusSelectChange(selectEl) {
    if (!selectEl) return;
    if (selectEl.value === '__REORDER_STATUSES__') {
        selectEl.value = selectEl.dataset.prev || 'IN_PROGRESS';
        applyStatusInputStyle(selectEl);
        openStatusReorderModal();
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
            selectEl.value = selectEl.dataset.prev || 'IN_PROGRESS';
            applyStatusInputStyle(selectEl);
            return;
        }
    }
    selectEl.dataset.prev = selectEl.value;
    applyStatusInputStyle(selectEl);
}

// ==========================================
// 3. COMMITTED ROWS GENERATION & AUTO-SAVE
// ==========================================
function isEmployeeAllowedForService(emp, serviceId = null, mainServiceName = null) {
    if (!emp) return false;
    const srvList = emp.services || [];
    if (!srvList || srvList.length === 0) return true; // Unrestricted staff

    if (serviceId) {
        const sId = parseInt(serviceId, 10);
        if (srvList.some(s => parseInt(s.id, 10) === sId)) return true;
    }

    if (mainServiceName) {
        const mName = String(mainServiceName).trim().toUpperCase();
        if (srvList.some(s => (s.main_service_name || '').trim().toUpperCase() === mName)) return true;
    }

    return false;
}

function getEmployeeOptionsHtml(selectedEmployeeId, serviceId = null, mainServiceName = null) {
    let html = '<option value="">-- Unassigned --</option>';
    const empList = window.allEmployees || (typeof allEmployees !== 'undefined' ? allEmployees : []);
    (empList || []).forEach(emp => {
        const isAllowed = isEmployeeAllowedForService(emp, serviceId, mainServiceName);
        const isSel = selectedEmployeeId && (emp.id == selectedEmployeeId);

        if (isAllowed || isSel || (!serviceId && !mainServiceName)) {
            html += `<option value="${emp.id}" ${isSel ? 'selected' : ''}>${escapeHtml(emp.user ? emp.user.name : (emp.name || 'Staff #' + emp.id))}</option>`;
        }
    });
    return html;
}

function updateActiveRowOperatorOptions(serviceId = null, mainServiceName = null) {
    const opSelect = document.getElementById('se_operator');
    if (!opSelect) return;
    const curVal = opSelect.value;
    opSelect.innerHTML = getEmployeeOptionsHtml(curVal, serviceId, mainServiceName);
}

function getAppPortalLink(app) {
    if (app.portal_link && app.portal_link.trim() !== '') return app.portal_link.trim();
    return `https://www.google.com/search?q=${encodeURIComponent(app.service_name + ' ' + (app.sub_service || '') + ' official portal online apply')}`;
}

function getAppTutorialLink(app) {
    if (app.tutorial_link && app.tutorial_link.trim() !== '') return app.tutorial_link.trim();
    return `https://www.youtube.com/results?search_query=${encodeURIComponent(app.service_name + ' ' + (app.sub_service || '') + ' online apply tutorial')}`;
}

function getCommittedRowInnerHtml(app) {
    const rateNum = typeof app.rate === 'number' ? app.rate : (parseFloat(app.rate) || 0);
    const recNum = typeof app.received === 'number' ? app.received : (parseFloat(app.received) || 0);
    const remNum = Math.max(0, rateNum - recNum);
    const remColor = remNum > 0 ? '#dc2626' : '#166534';
    const currentStatus = (app.status || '').toUpperCase();
    const serviceName = (app.main_service_name || app.service_name || 'DEFAULT').trim().toUpperCase();
    const datalistId = ensureServiceStatusDatalist(serviceName);

    return `
        <td class="font-mono" style="width: 175px; min-width: 175px; white-space: nowrap; user-select: text; cursor: default; padding: 6px 10px;">
            <div style="display: flex; align-items: center; gap: 6px; font-weight: 800; color: #0f172a; font-size: 12.5px; line-height: 1.25;">
                <input type="checkbox" class="cust-receipt-chk" value="${app.id}" onchange="updateCustomerCombinedReceiptBtn()"
                       title="Select for Combined Receipt"
                       style="width: 14px; height: 14px; cursor: pointer; accent-color: #16a34a; flex-shrink: 0;">
                <span>${escapeHtml(app.application_number)}</span>
            </div>
            <div style="font-size: 10.5px; color: #64748b; font-weight: 600; margin-top: 3px; white-space: nowrap;">
                <i class="fa-regular fa-clock" style="font-size: 9px; color: #94a3b8; margin-right: 2px;"></i>${escapeHtml(app.application_date_time || app.application_date || 'Today')}
            </div>
            ${app.beneficiary_name && app.beneficiary_name !== currentCustomerName ? `
                <div style="margin-top: 4px;">
                    <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 9.5px; font-weight: 700; padding: 2px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="Beneficiary: ${escapeHtml(app.beneficiary_name)} (${escapeHtml(app.beneficiary_relation || 'Family')})">
                        <i class="fa-solid fa-users" style="font-size: 9px; flex-shrink: 0;"></i> <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">For: ${escapeHtml(app.beneficiary_name)}</span>
                    </span>
                </div>
            ` : ''}
        </td>
        <td style="font-weight: 700; color: #0f172a;">
            ${escapeHtml(app.service_name)}
        </td>
        <td style="padding: 4px 6px; min-width: 170px;">
            <div class="crow-sub-view" style="display: flex; align-items: center; justify-content: space-between; gap: 4px; width: 100%;">
                <span id="crow_view_sub_${app.id}" style="font-weight: 600; color: #0284c7; font-size: 12px; line-height: 1.25; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    ${escapeHtml(app.sub_service || '-')}
                </span>
                <div style="display: flex; align-items: center; gap: 3px; flex-shrink: 0;">
                    <button type="button" class="btn-doc-eye-small" onclick="openDocsModalForApp(${app.id})" title="View Required Documents">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'sub_service', event)" title="Sub Service Change History">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </button>
                </div>
            </div>
            <div class="crow-sub-edit" style="display: none; align-items: center; gap: 4px; width: 100%;">
                <select id="crow_sub_${app.id}" class="excel-cell-input font-bold" style="flex: 1; height: 28px; font-size: 11.5px; padding: 2px 4px; border: 1.5px solid #0284c7; border-radius: 4px; color: #0369a1; background: #f0f9ff;"
                        onchange="onCustomerRowSubServiceChange(this, ${app.id})">
                    ${renderCustomerSubServiceOptionsHtml(app)}
                </select>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'sub_service', event)" title="Sub Service Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td style="text-align: center; padding: 4px 6px; white-space: nowrap;">
            <span class="badge" style="background: #f1f5f9; color: #0369a1; border: 1px solid #cbd5e1; font-weight: 700; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                ⏱️ ${app.expected_days ? app.expected_days + ' Days' : '-'}
            </span>
        </td>
        <td style="padding: 4px 6px;">
            <div style="display: flex; align-items: center; gap: 4px;">
                <input type="number" step="0.01" id="crow_rate_${app.id}" class="excel-cell-input font-mono font-bold" style="flex: 1;"
                       value="${rateNum}"
                       tabindex="-1"
                       title="Rate (Click Edit to change)"
                       oninput="calcCommittedRemaining(${app.id})"
                       onchange="autoSaveCommittedRow(${app.id})"
                       onkeydown="handleCommittedKey(event, ${app.id})">
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'rate', event)" title="Rate Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <input type="number" step="0.01" id="crow_received_${app.id}" class="excel-cell-input font-mono font-bold"
                   value="${recNum}"
                   tabindex="-1"
                   style="color: #166534;"
                   title="Received (Click Edit to change)"
                   oninput="calcCommittedRemaining(${app.id})"
                   onchange="autoSaveCommittedRow(${app.id})"
                   onkeydown="handleCommittedKey(event, ${app.id})">
        </td>
        <td class="font-mono font-bold" style="padding: 4px 6px; white-space: nowrap;">
            <span id="crow_rem_${app.id}" style="color: ${remColor}; font-size: 13.5px;">
                ₹ ${remNum.toFixed(2)}
            </span>
        </td>
        <td style="padding: 4px 6px; text-align: center;">
            <select id="crow_payment_mode_${app.id}" class="excel-cell-input font-bold payment-mode-select"
                    data-app-id="${app.id}"
                    data-prev="${escapeHtml(app.payment_mode || 'Cash')}"
                    tabindex="-1"
                    style="width: 100%; height: 28px; font-size: 11.5px; font-weight: 700; color: #4338ca; border-radius: 4px; padding: 2px 4px;"
                    title="Payment Mode (Cash, Online, or Add Custom...)"
                    onchange="onCustomerPaymentModeChange(this, ${app.id})"
                    onkeydown="handleCommittedKey(event, ${app.id})">
                ${getCustomerPaymentModeOptionsHtml(app.payment_mode || 'Cash')}
            </select>
        </td>
        <td style="padding: 4px 6px;">
            <textarea id="crow_work_details_${app.id}" class="excel-work-details"
                      placeholder="Work details..."
                      rows="1"
                      tabindex="-1"
                      title="${escapeHtml(app.work_details || '')}"
                      oninput="autoExpandWorkDetails(this)"
                      onfocus="autoExpandWorkDetails(this)"
                      onblur="minimizeWorkDetails(this)"
                      onchange="autoSaveCommittedRow(${app.id})"
                      onkeydown="handleCommittedKey(event, ${app.id})">${escapeHtml(app.work_details || '')}</textarea>
        </td>
        <td style="padding: 4px 6px;">
            <textarea id="crow_payment_remarks_${app.id}" class="excel-work-details"
                      placeholder="Pending remark..."
                      rows="1"
                      tabindex="-1"
                      title="${escapeHtml(app.payment_remarks || '')}"
                      oninput="autoExpandWorkDetails(this)"
                      onfocus="autoExpandWorkDetails(this)"
                      onblur="minimizeWorkDetails(this)"
                      onchange="autoSaveCommittedRow(${app.id})"
                      onkeydown="handleCommittedKey(event, ${app.id})">${escapeHtml(app.payment_remarks || '')}</textarea>
        </td>
        <td style="padding: 4px 6px;">
            <div style="display: flex; align-items: center; gap: 4px;">
                <select id="crow_operator_${app.id}" class="excel-operator-select" style="flex: 1;"
                        tabindex="-1"
                        title="Operator"
                        onchange="autoSaveCommittedRow(${app.id})">
                    ${getEmployeeOptionsHtml(app.assigned_employee_id, app.service_id, app.service_name)}
                </select>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'assigned_employee_id', event)" title="Operator Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <div style="display: flex; align-items: center; gap: 4px;">
                <input type="date" id="crow_followup_${app.id}" class="excel-date-input" style="flex: 1;"
                       value="${escapeHtml(app.follow_up_date || '')}"
                       tabindex="-1"
                       title="Expected Follow-up Date"
                       onchange="autoSaveCommittedRow(${app.id})"
                       onblur="autoSaveCommittedRow(${app.id})">
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'follow_up_date', event)" title="Follow-Up Date Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td class="sticky-status-td" style="padding: 4px 6px;">
            <div style="display: flex; align-items: center; gap: 4px;">
                <select id="crow_status_${app.id}" class="excel-status-input font-bold status-select" style="flex: 1; min-width: 0;"
                        tabindex="-1"
                        data-prev="${escapeHtml(currentStatus)}"
                        onchange="onCommittedStatusSelectChange(this, ${app.id})">
                    ${renderStatusOptionsHtml(currentStatus, serviceName)}
                </select>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'work_status', event)" title="Status Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td class="sticky-action-td" style="text-align: center; white-space: nowrap; padding: 4px 6px;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 3.5px; flex-wrap: nowrap;">
                <button type="button" id="btn-edit-row-${app.id}" class="btn-row-action btn-row-edit" onclick="toggleEditCustomerRow(${app.id})" title="Click to edit service details">
                    <i class="fa-solid fa-pencil"></i>
                </button>
                <a href="${getAppPortalLink(app)}" target="_blank" class="btn-row-action btn-row-apply" title="Apply Online">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
                <a href="${getAppTutorialLink(app)}" target="_blank" class="btn-row-action btn-row-tutorial" title="Watch Video Tutorial">
                    <i class="fa-solid fa-video"></i>
                </a>
                <button type="button" class="btn-row-action btn-row-receipt" onclick="openReceiptModal(${app.id})" title="View Citizen Receipt (पावती)">
                    <i class="fa-solid fa-receipt"></i>
                </button>
                ${CAN_DELETE_SERVICES ? `
                <button type="button" class="btn-row-action btn-row-delete" onclick="deleteCustomerServiceRow(${app.id})" title="Delete Service Application">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
                ` : ''}
                <span id="saved-indicator-${app.id}" class="saved-pulse-badge" style="display: none;">
                    <i class="fa-solid fa-check"></i>
                </span>
            </div>
        </td>
    `;
}

function deleteCustomerServiceRow(appId) {
    if (!CAN_DELETE_SERVICES) {
        alert('Unauthorized: You do not have permission to delete service applications.');
        return;
    }

    const app = (window.loadedApplications && window.loadedApplications[appId]) || (window.committedApplications && window.committedApplications.find(a => a.id == appId));
    const appNum = app ? (app.application_number || `ID #${appId}`) : `ID #${appId}`;
    const sName = app ? (app.service_name || 'Service') : 'Service';

    if (!confirm(`Are you sure you want to delete this service application?\n\nApplication: ${appNum} (${sName})\n\nThis will permanently remove this service entry. This action cannot be undone.`)) {
        return;
    }

    fetch(`/fast-entry/service-row/${appId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            const row = document.getElementById(`committed-row-${appId}`);
            if (row) row.remove();
            if (window.loadedApplications && window.loadedApplications[appId]) {
                delete window.loadedApplications[appId];
            }
            if (window.committedApplications) {
                window.committedApplications = window.committedApplications.filter(a => a.id != appId);
            }
            window.location.reload();
        } else {
            alert(res.message || 'Failed to delete service application.');
        }
    })
    .catch(err => {
        alert('Server error while deleting service application.');
    });
}

function toggleEditCustomerRow(appId) {
    const row = document.getElementById(`committed-row-${appId}`);
    const btn = document.getElementById(`btn-edit-row-${appId}`);
    if (!row || !btn) return;

    const isLocked = row.classList.contains('committed-row-locked');
    if (isLocked) {
        // Unlock row for editing
        row.classList.remove('committed-row-locked');
        row.classList.add('committed-row-unlocked');

        btn.className = 'btn-row-action btn-row-done';
        btn.innerHTML = '<i class="fa-solid fa-check"></i>';
        btn.title = 'Save and Lock this service row';

        // Enable inputs for tabbing
        row.querySelectorAll('input, select, textarea').forEach(el => {
            el.removeAttribute('tabindex');
        });

        const rateInput = document.getElementById(`crow_rate_${appId}`);
        if (rateInput) {
            rateInput.focus();
            rateInput.select();
        }
    } else {
        // Save and lock row back
        saveCustomerRowAndLock(appId);
    }
}

function saveCustomerRowAndLock(appId) {
    const row = document.getElementById(`committed-row-${appId}`);
    const btn = document.getElementById(`btn-edit-row-${appId}`);
    if (!row) return;

    // Persist row to backend
    autoSaveCommittedRow(appId);

    // Lock row back
    row.classList.remove('committed-row-unlocked');
    row.classList.add('committed-row-locked');

    minimizeWorkDetails(document.getElementById(`crow_work_details_${appId}`));
    minimizeWorkDetails(document.getElementById(`crow_payment_remarks_${appId}`));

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

function openReceiptModal(appId) {
    const app = (window.loadedApplications && window.loadedApplications[appId]) 
             || (window.committedApplications && window.committedApplications.find(a => a.id == appId));
    if (app && window.showReceiptModal) {
        window.showReceiptModal({
            ...app,
            customer_name: app.customer_name || '{{ addslashes($customer->name) }}',
            customer_mobile: app.customer_mobile || '{{ $customer->mobile }}',
            receipt_url: `/applications/${appId}/receipt`
        });
    } else {
        window.open(`/applications/${appId}/receipt`, '_blank');
    }
}

function toggleAllCustomerReceiptChecks(checked) {
    document.querySelectorAll('.cust-receipt-chk').forEach(chk => {
        const row = chk.closest('tr');
        if (!row || row.style.display !== 'none') {
            chk.checked = checked;
        }
    });
    updateCustomerCombinedReceiptBtn();
}

function updateCustomerCombinedReceiptBtn() {
    const checked = document.querySelectorAll('.cust-receipt-chk:checked');
    const btn = document.getElementById('btn-cust-combined-receipt');
    const cnt = document.getElementById('cust-combined-receipt-count');
    if (cnt) cnt.textContent = checked.length;
    if (btn) {
        if (checked.length > 0) {
            btn.disabled = false;
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#15803d';
            btn.style.color = '#ffffff';
            btn.style.cursor = 'pointer';
        } else {
            btn.disabled = true;
            btn.style.background = '#1e293b';
            btn.style.borderColor = '#475569';
            btn.style.color = '#94a3b8';
            btn.style.cursor = 'not-allowed';
        }
    }
}

function openCustomerCombinedReceipt() {
    const ids = Array.from(document.querySelectorAll('.cust-receipt-chk:checked')).map(c => c.value);
    const apps = ids.map(id => (typeof loadedApplications !== 'undefined' && loadedApplications[id]) || (window.committedApplications && window.committedApplications.find(a => a.id == id))).filter(Boolean);
    if (window.openCombinedReceiptModal) {
        window.openCombinedReceiptModal({
            name: @json($customer->name),
            code: @json($customer->customer_code),
            mobile: @json($customer->mobile)
        }, apps);
    }
}

function getEmployeeName(empId, fallback = '') {
    if (!empId) return (fallback || '').toUpperCase();
    const empList = window.allEmployees || (typeof allEmployees !== 'undefined' ? allEmployees : []);
    const emp = (empList || []).find(e => e.id == empId);
    if (!emp) return (fallback || '').toUpperCase();
    const name = (emp.user && emp.user.name) ? emp.user.name : (emp.name || fallback || '');
    return name.toUpperCase();
}

function createCommittedRowElement(app) {
    const tr = document.createElement('tr');
    tr.className = 'committed-row committed-row-locked';
    tr.id = 'committed-row-' + app.id;
    tr.dataset.appId = app.id;
    tr.dataset.main_service = (app.service_name || app.main_service_name || '').trim();
    tr.dataset.sub_service = (app.sub_service || '').trim();
    tr.dataset.status = (app.status || '').trim().toUpperCase();
    tr.dataset.operator = getEmployeeName(app.assigned_employee_id, app.operator);
    tr.dataset.followup_date = (app.follow_up_date || '').trim();
    tr.innerHTML = getCommittedRowInnerHtml(app);

    setTimeout(() => {
        const input = tr.querySelector(`#crow_status_${app.id}`);
        if (input) applyStatusInputStyle(input);
        const wd = tr.querySelector(`#crow_work_details_${app.id}`);
        if (wd) autoExpandWorkDetails(wd);
    }, 0);

    return tr;
}

function handleCommittedKey(e, appId) {
    if (e.key === 'Enter') {
        e.preventDefault();
        saveCustomerRowAndLock(appId);
    }
}

function calcCommittedRemaining(appId) {
    const rateEl = document.getElementById(`crow_rate_${appId}`);
    const recEl = document.getElementById(`crow_received_${appId}`);
    const remEl = document.getElementById(`crow_rem_${appId}`);

    const rate = parseFloat(rateEl ? rateEl.value : 0) || 0;
    const rec = parseFloat(recEl ? recEl.value : 0) || 0;
    const rem = Math.max(0, rate - rec);

    if (remEl) {
        remEl.innerText = `₹ ${rem.toFixed(2)}`;
        remEl.style.color = rem > 0 ? '#dc2626' : '#166534';
    }
}

function renderCustomerSubServiceOptionsHtml(app) {
    const mainName = (app.main_service_name || app.service_name || '').trim();
    const currentSub = (app.sub_service || '').trim();
    const currentServiceId = app.service_id;

    let siblings = [];
    if (typeof allServices !== 'undefined' && Array.isArray(allServices)) {
        siblings = allServices.filter(s => (s.main_service_name || '').trim().toLowerCase() === mainName.toLowerCase());
        if (siblings.length === 0 && currentServiceId) {
            const srv = allServices.find(s => s.id == currentServiceId);
            if (srv) {
                siblings = allServices.filter(s => (s.main_service_name || '').trim().toLowerCase() === (srv.main_service_name || '').trim().toLowerCase());
            }
        }
    }

    let hasSelected = false;
    let html = '';
    if (siblings && siblings.length > 0) {
        siblings.forEach(s => {
            const isMatch = (currentServiceId && s.id == currentServiceId) ||
                            (!currentServiceId && (s.sub_service_name || '').trim().toLowerCase() === currentSub.toLowerCase());
            if (isMatch) hasSelected = true;
            const price = parseFloat(s.price || 0);
            const days = parseInt(s.expected_processing_days || 7);
            html += `<option value="${s.id}" data-sub-name="${escapeHtml(s.sub_service_name)}" data-price="${price}" data-days="${days}" ${isMatch ? 'selected' : ''}>
                ${escapeHtml(s.sub_service_name)} (₹${price.toFixed(0)})
            </option>`;
        });
    }

    if (!hasSelected && currentSub) {
        html = `<option value="" data-sub-name="${escapeHtml(currentSub)}" selected>${escapeHtml(currentSub)}</option>` + html;
    }

    return html;
}

function onCustomerRowSubServiceChange(selectEl, appId) {
    const selectedOption = selectEl.selectedOptions[0];
    if (!selectedOption) return;

    const newServiceId = selectedOption.value;
    const newSubName = selectedOption.getAttribute('data-sub-name') || selectedOption.text.split('(')[0].trim();
    const newPrice = parseFloat(selectedOption.getAttribute('data-price') || 0);
    const expDays = parseInt(selectedOption.getAttribute('data-days') || 7);

    // 1. Update the Rate input with new service rate ("update vava rate new service nusar")
    const rateInput = document.getElementById(`crow_rate_${appId}`);
    if (rateInput && !isNaN(newPrice)) {
        rateInput.value = newPrice;
        calcCommittedRemaining(appId);
        const viewRate = document.getElementById(`crow_view_rate_${appId}`);
        if (viewRate) viewRate.textContent = `₹ ${newPrice.toFixed(2)}`;
    }

    // 2. Update expected days badge
    const row = document.getElementById(`committed-row-${appId}`);
    if (row) {
        row.dataset.sub_service = newSubName;
        if (newServiceId) row.dataset.service_id = newServiceId;
        const daysBadge = row.querySelector('.badge:has(⏱️), td:nth-child(4) .badge');
        if (daysBadge) {
            daysBadge.innerHTML = `⏱️ ${expDays} Days`;
        }
    }

    // 3. Update view text
    const viewSub = document.getElementById(`crow_view_sub_${appId}`);
    if (viewSub) {
        viewSub.textContent = newSubName;
    }

    // 4. Update in loadedApplications cache
    if (window.loadedApplications && window.loadedApplications[appId]) {
        window.loadedApplications[appId].sub_service = newSubName;
        window.loadedApplications[appId].service_id = newServiceId;
        if (!isNaN(newPrice)) {
            window.loadedApplications[appId].rate = newPrice;
        }
        window.loadedApplications[appId].expected_days = expDays;
    }

    // 5. Trigger auto-save
    autoSaveCommittedRow(appId);
}

function autoSaveCommittedRow(appId) {
    const rateInput = document.getElementById(`crow_rate_${appId}`);
    const receivedInput = document.getElementById(`crow_received_${appId}`);
    const statusInput = document.getElementById(`crow_status_${appId}`);
    const operatorSelect = document.getElementById(`crow_operator_${appId}`);
    const subSelect = document.getElementById(`crow_sub_${appId}`);
    const subOpt = subSelect ? subSelect.selectedOptions[0] : null;
    const subInput = subSelect || document.getElementById(`crow_view_sub_${appId}`);
    const workDetailsInput = document.getElementById(`crow_work_details_${appId}`);
    const paymentRemarksInput = document.getElementById(`crow_payment_remarks_${appId}`);
    const followupInput = document.getElementById(`crow_followup_${appId}`);

    if (!rateInput) return;

    const rate = rateInput.value;
    const received = receivedInput ? (receivedInput.value || 0) : 0;
    const status = statusInput ? (statusInput.value.trim().toUpperCase() || 'PENDING') : 'PENDING';
    const operator = operatorSelect ? operatorSelect.value : null;
    const subService = subOpt ? (subOpt.getAttribute('data-sub-name') || subOpt.text.split('(')[0].trim()) : (subInput ? (subInput.tagName === 'INPUT' ? subInput.value.trim() : (subInput.textContent || '').trim()) : '');
    const serviceId = subOpt ? (subOpt.value || null) : null;
    const workDetails = workDetailsInput ? workDetailsInput.value.trim() : null;
    const paymentRemarks = paymentRemarksInput ? paymentRemarksInput.value.trim() : null;
    const paymentModeInput = document.getElementById(`crow_payment_mode_${appId}`);
    const paymentMode = paymentModeInput ? paymentModeInput.value.trim() : null;
    const followupDate = followupInput ? (followupInput.value || null) : null;

    const rowEl = document.getElementById(`committed-row-${appId}`);
    if (rowEl) {
        if (subService) rowEl.dataset.sub_service = subService;
        if (serviceId) rowEl.dataset.service_id = serviceId;
        if (status) rowEl.dataset.status = status;
        if (operatorSelect) {
            const opText = operatorSelect.selectedOptions[0]?.textContent?.trim() || '';
            rowEl.dataset.operator = (opText.startsWith('--') ? '' : opText);
        }
        if (followupDate !== undefined) rowEl.dataset.followup_date = followupDate || '';
        if (window.customerShowFilter) window.customerShowFilter.refresh();
    }

    if (!rate || parseFloat(rate) < 0) {
        rateInput.style.borderColor = '#dc2626';
        alert('Please enter a valid rate!');
        rateInput.focus();
        return;
    }
    rateInput.style.borderColor = '';

    const payload = {
        _token: '{{ csrf_token() }}',
        application_id: appId,
        service_id: serviceId || null,
        rate: rate,
        received: received,
        work_status: status,
        assigned_employee_id: operator || null,
        sub_service: subService || null,
        work_details: workDetails,
        payment_remarks: paymentRemarks,
        payment_mode: paymentMode,
        follow_up_date: followupDate,
    };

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
            const d = res.data;
            if (loadedApplications[appId]) {
                loadedApplications[appId] = {
                    ...loadedApplications[appId],
                    service_id: d.service_id,
                    service_name: d.service_name || d.main_service_name,
                    rate: parseFloat(d.rate.replace(/,/g, '')),
                    received: parseFloat(d.received.replace(/,/g, '')),
                    remaining: parseFloat(d.remaining.replace(/,/g, '')),
                    status: d.status,
                    operator: d.operator,
                    sub_service: d.sub_service,
                    expected_days: d.expected_days,
                    work_details: d.work_details,
                    payment_remarks: d.payment_remarks,
                    payment_mode: d.payment_mode || 'Cash',
                    follow_up_date: d.follow_up_date,
                    assigned_employee_id: d.assigned_employee_id
                };
            }

            if (d.payment_mode) {
                registerCustomerPaymentMode(d.payment_mode);
            }

            const viewSub = document.getElementById(`crow_view_sub_${appId}`);
            if (viewSub && d.sub_service) {
                viewSub.textContent = d.sub_service;
            }

            calcCommittedRemaining(appId);
            recalculateCustomerMetrics();

            if (statusInput) {
                recordCustomStatusForService(d.main_service_name || 'DEFAULT', statusInput.value);
                applyStatusInputStyle(statusInput);
            }

            // Pulse checkmark
            const indicator = document.getElementById(`saved-indicator-${appId}`);
            if (indicator) {
                indicator.style.display = 'inline-flex';
                setTimeout(() => { indicator.style.display = 'none'; }, 1500);
            }
        } else {
            alert('Update Error: ' + res.message);
        }
    })
    .catch(err => {
        console.error(err);
    });
}

// ==========================================
// 4. ACTIVE ROW SERVICE SELECTION & SAVE
// ==========================================
function onMainServiceChange(mainName) {
    const subSelect = document.getElementById('se_sub_service_select');
    subSelect.innerHTML = '<option value="">-- Choose Sub Service --</option>';

    updateStatusDatalistForService(mainName || 'DEFAULT');
    const seStatus = document.getElementById('se_status');
    if (seStatus) {
        seStatus.value = '';
        applyStatusInputStyle(seStatus);
    }

    if (!mainName) {
        subSelect.disabled = true;
        resetActiveRowFields();
        updateActiveRowOperatorOptions(null, null);
        return;
    }

    updateActiveRowOperatorOptions(null, mainName);

    const matched = allServices.filter(s => s.main_service_name === mainName);
    matched.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.text = s.sub_service_name + ' (₹' + parseFloat(s.price).toFixed(0) + ')';
        subSelect.appendChild(opt);
    });

    subSelect.disabled = false;

    if (matched.length === 1) {
        subSelect.value = matched[0].id;
        onSubServiceChange(matched[0].id);
    } else {
        resetActiveRowFields();
        subSelect.focus();
    }
}

function getTodayIsoDate() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function onSubServiceChange(serviceId) {
    if (!serviceId) {
        resetActiveRowFields();
        return;
    }

    const srv = allServices.find(s => s.id == serviceId);
    if (!srv) return;

    updateActiveRowOperatorOptions(srv.id, srv.main_service_name);

    // By default Follow-up Date is always Today's Date
    const followUpInput = document.getElementById('se_followup');
    if (followUpInput) {
        followUpInput.value = getTodayIsoDate();
    }

    const price = parseFloat(srv.price) || 0;
    document.getElementById('se_rate').value = price;
    document.getElementById('se_received').value = 0;
    calculateRemaining();

    const days = parseInt(srv.expected_processing_days) || 7;
    const expBadge = document.getElementById('se_expected_days_badge');
    if (expBadge) {
        expBadge.innerText = days + ' Days';
        expBadge.title = `Expected Processing: ${days} Days`;
    }

    const rowBtnApply = document.getElementById('row-btn-apply');
    const rowBtnTutorial = document.getElementById('row-btn-tutorial');
    const workUrl = srv.work_portal_link || srv.service_portal_link;
    const tutorialUrl = srv.video_instruction_link;

    if (rowBtnApply) {
        rowBtnApply.href = workUrl && workUrl.trim() !== '' ? workUrl.trim() : `https://www.google.com/search?q=${encodeURIComponent(srv.main_service_name + ' ' + (srv.sub_service_name || '') + ' official portal online apply')}`;
        rowBtnApply.style.display = 'inline-flex';
    }

    if (rowBtnTutorial) {
        rowBtnTutorial.href = tutorialUrl && tutorialUrl.trim() !== '' ? tutorialUrl.trim() : `https://www.youtube.com/results?search_query=${encodeURIComponent(srv.main_service_name + ' ' + (srv.sub_service_name || '') + ' online apply tutorial')}`;
        rowBtnTutorial.style.display = 'inline-flex';
    }

    document.getElementById('se_received').focus();
    document.getElementById('se_received').select();
}

function calculateRemaining() {
    const rate = parseFloat(document.getElementById('se_rate').value) || 0;
    const received = parseFloat(document.getElementById('se_received').value) || 0;
    const rem = Math.max(0, rate - received);

    const remEl = document.getElementById('se_remaining');
    remEl.value = '₹ ' + rem.toFixed(2);
    remEl.style.color = rem > 0 ? '#dc2626' : '#166534';
}

function resetActiveRowFields() {
    const expBadge = document.getElementById('se_expected_days_badge');
    if (expBadge) expBadge.innerText = '-';

    const rowBtnApply = document.getElementById('row-btn-apply');
    if (rowBtnApply) rowBtnApply.style.display = 'none';

    const rowBtnTutorial = document.getElementById('row-btn-tutorial');
    if (rowBtnTutorial) rowBtnTutorial.style.display = 'none';

    document.getElementById('se_rate').value = '';
    document.getElementById('se_received').value = '';
    document.getElementById('se_remaining').value = '';
    if (document.getElementById('se_payment_mode')) {
        document.getElementById('se_payment_mode').value = 'Pending';
        document.getElementById('se_payment_mode').dataset.prev = 'Pending';
    }
    document.getElementById('se_work_details').value = '';
    document.getElementById('se_work_details').style.height = '30px';
    document.getElementById('se_payment_remarks').value = '';
    document.getElementById('se_payment_remarks').style.height = '30px';
    document.getElementById('se_followup').value = getTodayIsoDate();
    updateActiveRowOperatorOptions(null, null);
}

function handleActiveRowKey(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        saveActiveServiceRow();
    }
}

function saveActiveServiceRow() {
    const subSel = document.getElementById('se_sub_service_select');
    const serviceId = subSel ? subSel.value : '';

    if (!serviceId) {
        alert('Please select a service first!');
        document.getElementById('se_main_service').focus();
        return;
    }

    const rate = document.getElementById('se_rate').value;
    if (!rate || parseFloat(rate) < 0) {
        alert('Please enter a valid rate!');
        document.getElementById('se_rate').focus();
        return;
    }

    const btnSave = document.getElementById('btn-save-service');
    btnSave.disabled = true;
    btnSave.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    const srv = allServices.find(s => s.id == serviceId);
    const mainServiceName = srv ? srv.main_service_name : '';
    const statusVal = document.getElementById('se_status').value.trim().toUpperCase() || 'IN_PROGRESS';

    const payload = {
        _token: '{{ csrf_token() }}',
        customer_id: currentCustomerId,
        family_member_id: window.activeBeneficiaryMemberId || null,
        service_id: serviceId,
        sub_service: srv ? srv.sub_service_name : '',
        rate: rate,
        received: document.getElementById('se_received').value || 0,
        payment_mode: document.getElementById('se_payment_mode') ? document.getElementById('se_payment_mode').value.trim() : 'Pending',
        work_details: document.getElementById('se_work_details').value.trim() || null,
        payment_remarks: document.getElementById('se_payment_remarks').value.trim() || null,
        follow_up_date: document.getElementById('se_followup').value || null,
        work_status: statusVal,
        assigned_employee_id: document.getElementById('se_operator').value || null,
    };

    fetch('{{ route("fast_entry.store_service_entry") }}', {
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
        btnSave.disabled = false;
        btnSave.innerHTML = '<i class="fa-solid fa-check"></i> Save';

        if (res.success) {
            const d = res.data;
            recordCustomStatusForService(mainServiceName, statusVal);
            if (payload.payment_mode) {
                registerCustomerPaymentMode(payload.payment_mode);
            }

            const newApp = {
                id: d.id,
                application_number: d.application_number,
                service_id: serviceId,
                service_name: d.service_name,
                sub_service: d.sub_service,
                rate: parseFloat(d.rate.replace(/,/g, '')),
                received: parseFloat(d.received.replace(/,/g, '')),
                remaining: parseFloat(d.remaining.replace(/,/g, '')),
                payment_mode: d.payment_mode || payload.payment_mode || 'Cash',
                status: d.status,
                expected_days: d.expected_days,
                main_service_name: d.main_service_name || mainServiceName,
                work_details: d.work_details,
                payment_remarks: d.payment_remarks || payload.payment_remarks || '',
                follow_up_date: d.follow_up_date,
                portal_link: d.portal_link,
                tutorial_link: d.tutorial_link,
                operator: d.operator,
                assigned_employee_id: payload.assigned_employee_id,
                family_member_id: d.family_member_id || window.activeBeneficiaryMemberId || null,
                beneficiary_name: d.beneficiary_name || currentCustomerName,
                beneficiary_relation: d.beneficiary_relation || 'Head (Self)',
                show_url: d.show_url,
                receipt_url: d.receipt_url || `/applications/${d.id}/receipt`,
                customer_name: '{{ addslashes($customer->name) }}',
                customer_mobile: '{{ addslashes($customer->mobile) }}',
                application_date: 'Today',
                application_date_time: d.formatted_date_time || (new Date().toLocaleDateString('en-GB') + ' ' + new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }))
            };

            loadedApplications[newApp.id] = newApp;
            currentCustomerAllApplications.unshift(newApp);

            // Insert committed row right below active input row
            const tr = createCommittedRowElement(newApp);
            const activeRow = document.getElementById('active-service-row');
            activeRow.parentNode.insertBefore(tr, activeRow.nextSibling);

            renderFamilyMembers(currentFamilyMembers);
            filterServicesTableByActiveMember();

            // Reset active row
            document.getElementById('se_main_service').value = '';
            subSel.innerHTML = '<option value="">-- Choose Sub Service --</option>';
            subSel.disabled = true;
            resetActiveRowFields();

            const stInput = document.getElementById('se_status');
            if (stInput) {
                stInput.value = '';
                applyStatusInputStyle(stInput);
            }

            recalculateCustomerMetrics();
            document.getElementById('se_main_service').focus();
        } else {
            alert('Error: ' + res.message);
        }
    })
    .catch(err => {
        btnSave.disabled = false;
        btnSave.innerHTML = '<i class="fa-solid fa-check"></i> Save';
        console.error(err);
        alert('An error occurred while saving the service. Please try again.');
    });
}

function recalculateCustomerMetrics() {
    let totalBilled = 0;
    let totalPaid = 0;
    let appCount = 0;

    Object.values(loadedApplications).forEach(app => {
        totalBilled += (parseFloat(app.rate) || 0);
        totalPaid += (parseFloat(app.received) || 0);
        appCount++;
    });

    const outstanding = Math.max(0, totalBilled - totalPaid);

    const bEl = document.getElementById('metric-total-billed');
    const pEl = document.getElementById('metric-total-paid');
    const oEl = document.getElementById('metric-total-outstanding');
    const aEl = document.getElementById('metric-total-apps');
    const sBadge = document.getElementById('services-badge');

    if (bEl) bEl.innerText = `₹${totalBilled.toFixed(2)}`;
    if (pEl) pEl.innerText = `₹${totalPaid.toFixed(2)}`;
    if (oEl) {
        oEl.innerText = `₹${outstanding.toFixed(2)}`;
        oEl.style.color = outstanding > 0 ? '#dc2626' : '#166534';
    }
    if (aEl) aEl.innerText = appCount;
    if (sBadge) sBadge.innerText = `${appCount} Services`;
}

function autoExpandWorkDetails(el) {
    if (!el) return;
    el.style.height = 'auto';
    el.style.height = Math.min(Math.max(el.scrollHeight, 30), 140) + 'px';
    el.title = el.value;
}

function minimizeWorkDetails(el) {
    if (!el) return;
    el.style.height = '30px';
}

// ==========================================
// 5. REQUIRED DOCUMENTS POPUP MODAL
// ==========================================
let currentModalDocs = [];
let currentSelectedModalService = null;

function openDocsModal(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    const subSelect = document.getElementById('se_sub_service_select');
    const mainService = document.getElementById('se_main_service')?.value;
    const serviceId = subSelect ? subSelect.value : null;

    let srv = null;
    if (serviceId) {
        srv = allServices.find(s => s.id == serviceId);
    }
    if (!srv && mainService) {
        srv = allServices.find(s => s.main_service_name === mainService);
    }
    if (!srv) {
        alert('कृपया आधी Main Service आणि Sub Service निवडा! (Please select a service first.)');
        return;
    }
    openDocsModalWithService(srv);
}

function openDocsModalForApp(appId) {
    const app = loadedApplications[appId];
    if (!app) return;
    let srv = allServices.find(s => s.id == app.service_id);
    if (!srv) {
        srv = allServices.find(s => s.main_service_name === app.service_name && s.sub_service_name === app.sub_service);
    }
    if (!srv) {
        srv = allServices.find(s => s.main_service_name === app.service_name);
    }
    if (!srv && allServices && allServices.length > 0) {
        srv = allServices[0];
    }
    if (!srv) {
        alert('Information not available for this service.');
        return;
    }
    openDocsModalWithService(srv);
}

function onModalServiceSwitch(serviceId) {
    const srv = allServices.find(s => s.id == serviceId);
    if (srv) {
        openDocsModalWithService(srv);
    }
}

function applyModalServiceToActiveRow() {
    if (!currentSelectedModalService) return;
    const srv = currentSelectedModalService;
    const mainSel = document.getElementById('se_main_service');
    if (mainSel) {
        mainSel.value = srv.main_service_name;
        onMainServiceChange(srv.main_service_name);
        setTimeout(() => {
            const subSel = document.getElementById('se_sub_service_select');
            if (subSel) {
                subSel.value = srv.id;
                onSubServiceChange(srv.id);
            }
        }, 60);
    }
    closeDocsModal();
}

function openDocsModalWithService(srv) {
    currentSelectedModalService = srv;

    const modalTitle = document.getElementById('modal-service-title');
    const modalSubTitle = document.getElementById('modal-sub-service-title');
    const modalDays = document.getElementById('modal-service-days');
    const modalRate = document.getElementById('modal-service-rate');
    const docsContainer = document.getElementById('modal-docs-container');
    const btnPortal = document.getElementById('modal-btn-portal');
    const btnTutorial = document.getElementById('modal-btn-tutorial');
    const switcher = document.getElementById('modal-service-switcher');

    const mainName = srv.main_service_name || 'Service';
    const subName = srv.sub_service_name || '';
    const days = parseInt(srv.expected_processing_days) || 7;
    const price = parseFloat(srv.price) || 0;

    if (modalTitle) modalTitle.innerText = subName ? `${mainName} - ${subName}` : mainName;
    if (modalSubTitle) modalSubTitle.innerText = 'Required Documents Checklist';

    let docsArr = [];
    const rawDocs = srv ? (srv.required_documents_json || srv.required_documents) : null;
    if (rawDocs) {
        if (Array.isArray(rawDocs)) {
            docsArr = rawDocs;
        } else if (typeof rawDocs === 'string') {
            try {
                const parsed = JSON.parse(rawDocs);
                if (Array.isArray(parsed)) docsArr = parsed;
            } catch(e) {
                docsArr = rawDocs.split(/[\n,]+/).map(s => s.trim()).filter(Boolean);
            }
        }
    }
    currentModalDocs = docsArr;

    if (docsContainer) {
        if (docsArr.length > 0) {
            docsContainer.innerHTML = docsArr.map(doc => {
                const docText = typeof doc === 'object' ? (doc.name || JSON.stringify(doc)) : doc;
                return `
                    <div class="doc-check-item" style="display: flex; align-items: flex-start; gap: 10px; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px;">
                        <i class="fa-solid fa-circle-check" style="color: #16a34a; font-size: 16px; margin-top: 2px;"></i>
                        <span style="font-size: 13.5px; font-weight: 600; color: #1e293b; line-height: 1.4;">${escapeHtml(docText)}</span>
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

    const overlay = document.getElementById('docs-modal-overlay');
    if (overlay) {
        overlay.classList.add('open');
        overlay.style.setProperty('display', 'flex', 'important');
        overlay.style.setProperty('opacity', '1', 'important');
        overlay.style.setProperty('visibility', 'visible', 'important');
        overlay.style.setProperty('z-index', '999999999', 'important');
    }
}

function closeDocsModal(e) {
    if (e && e.target && e.target.id !== 'docs-modal-overlay' && !e.target.classList.contains('modal-close-btn') && !e.target.closest('.modal-close-btn') && e.target.tagName !== 'BUTTON') {
        return;
    }
    const overlay = document.getElementById('docs-modal-overlay');
    if (overlay) {
        overlay.classList.remove('open');
        overlay.style.setProperty('display', 'none', 'important');
        overlay.style.setProperty('opacity', '0', 'important');
        overlay.style.setProperty('visibility', 'hidden', 'important');
    }
}

function copyModalDocsToClipboard(btn) {
    if (!currentModalDocs || currentModalDocs.length === 0) {
        alert('No documents available to copy.');
        return;
    }

    const srv = currentSelectedModalService;
    const mainName = srv ? (srv.main_service_name || 'Service') : 'Service';
    const subName = srv ? (srv.sub_service_name || '') : '';
    const title = subName ? `${mainName} - ${subName}` : mainName;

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

// Close modal on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const overlay = document.getElementById('docs-modal-overlay');
        if (overlay) {
            overlay.classList.remove('open');
            overlay.style.setProperty('display', 'none', 'important');
        }
    }
});

// ==========================================
// 6. INITIAL LOAD BOOTSTRAP
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    initCustomerPaymentModes();
    const tbody = document.getElementById('services-tbody');
    const activeRow = document.getElementById('active-service-row');

    renderFamilyMembers(currentFamilyMembers);

    if (initialApps && initialApps.length > 0) {
        initialApps.forEach(app => {
            loadedApplications[app.id] = app;
            const tr = createCommittedRowElement(app);
            tbody.appendChild(tr);
        });
    }

    filterServicesTableByActiveMember();

    updateStatusDatalistForService('DEFAULT');
    const seStatus = document.getElementById('se_status');
    if (seStatus) {
        seStatus.value = '';
        applyStatusInputStyle(seStatus);
    }

    const seFollowup = document.getElementById('se_followup');
    if (seFollowup && !seFollowup.value) {
        seFollowup.value = getTodayIsoDate();
    }

    if (window.ExcelTableFilter) {
        window.customerShowFilter = new ExcelTableFilter({
            table: '#customer-services-table',
            rowSelector: 'tbody tr.committed-row',
            ignoreRowSelector: '#active-service-row',
            clearBtnContainer: '#customer-show-filter-toolbar',
            columns: {
                'main_service': { label: 'Main Service', type: 'text' },
                'sub_service': { label: 'Sub Service', type: 'text' },
                'status': { label: 'Status', type: 'text' },
                'operator': { label: 'Operator', type: 'text' },
                'followup_date': { label: 'Follow-Up Date', type: 'date' }
            },
            onFilterChange: function({ visibleCount, totalCount, activeFilterCount }) {
                const badge = document.getElementById('services-badge');
                if (badge) {
                    if (activeFilterCount > 0) {
                        badge.innerText = `${visibleCount} of ${totalCount} Services`;
                    } else {
                        badge.innerText = `${totalCount} Services`;
                    }
                }
            }
        });
    }
});

// Quick Notes & Work Details Viewer & Editor Modal Functions
let currentQuickNotesAppId = null;
let currentQuickNotesField = null; // 'work_details' or 'payment_remarks'
let currentQuickNotesOriginalText = '';

function openQuickNotesModal(title, subtitle, content, isWorkDetails = true, appId = null, fieldType = 'work_details') {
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
}

function updateQuickNotesCharCount(customText = null) {
    const textarea = document.getElementById('quick-notes-textarea');
    const isEditMode = textarea && textarea.style.display !== 'none';
    const text = customText !== null ? customText : (isEditMode ? textarea.value : (currentQuickNotesOriginalText || ''));
    const charCount = document.getElementById('quick-notes-char-count');
    if (charCount) {
        charCount.textContent = text ? `${text.length} अक्षरे (characters)` : '0 अक्षरे';
    }
}

function toggleQuickNotesEditMode() {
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
}

function exitQuickNotesEditModeUI() {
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
}

function cancelQuickNotesEditMode() {
    exitQuickNotesEditModeUI();
    const box = document.getElementById('quick-notes-content-box');
    if (box) {
        box.textContent = currentQuickNotesOriginalText || '(कोणताही तपशील भरलेला नाही / No details entered)';
    }
    updateQuickNotesCharCount(currentQuickNotesOriginalText);
}

function saveQuickNotesContent() {
    const textarea = document.getElementById('quick-notes-textarea');
    if (!textarea) return;
    const newText = textarea.value.trim();
    const saveBtn = document.getElementById('btn-save-quick-notes');

    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Saving...</span>';
    }

    currentQuickNotesOriginalText = newText;

    // 1. If it's an active top row entry
    if (currentQuickNotesAppId === 'ACTIVE_ROW') {
        if (currentQuickNotesField === 'work_details') {
            const el = document.getElementById('se_work_details');
            if (el) el.value = newText;
        } else if (currentQuickNotesField === 'payment_remarks') {
            const el = document.getElementById('se_payment_remarks');
            if (el) el.value = newText;
        }
        finishSaveQuickNotesUI(newText);
        return;
    }

    const appId = currentQuickNotesAppId;
    if (!appId) {
        finishSaveQuickNotesUI(newText);
        return;
    }

    // 2. Update memory models
    if (window.loadedApplications && window.loadedApplications[appId]) {
        window.loadedApplications[appId][currentQuickNotesField] = newText;
    }
    if (window.currentCustomerAllApplications) {
        const item = window.currentCustomerAllApplications.find(a => a.id == appId);
        if (item) item[currentQuickNotesField] = newText;
    }

    // 3. Update DOM inputs & view previews
    if (currentQuickNotesField === 'work_details') {
        const inp = document.getElementById(`crow_work_details_${appId}`);
        if (inp) inp.value = newText;
        const view = document.getElementById(`crow_view_wd_${appId}`);
        if (view) {
            view.textContent = newText || '-';
            view.title = newText;
            view.dataset.hoverText = newText;
        }
    } else if (currentQuickNotesField === 'payment_remarks') {
        const inp = document.getElementById(`crow_payment_remarks_${appId}`);
        if (inp) inp.value = newText;
        const view = document.getElementById(`crow_view_pr_${appId}`);
        if (view) {
            view.textContent = newText || '-';
            view.title = newText;
            view.dataset.hoverText = newText;
        }
    }

    // 4. Trigger autoSaveCommittedRow to persist via AJAX
    if (typeof autoSaveCommittedRow === 'function') {
        autoSaveCommittedRow(appId);
    }

    finishSaveQuickNotesUI(newText);
}

function finishSaveQuickNotesUI(newText) {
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
}

function closeQuickNotesModal(e) {
    if (e && e.target && e.target !== e.currentTarget && !e.target.classList.contains('modal-close-btn')) {
        return;
    }
    const overlay = document.getElementById('quick-notes-modal-overlay');
    if (overlay) {
        overlay.classList.remove('open');
        overlay.style.setProperty('display', 'none', 'important');
    }
    exitQuickNotesEditModeUI();
}

function copyQuickNotesToClipboard(btn) {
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
}

// Double-click on Work Details or Pending Remarks to view & copy/edit full content cleanly
document.addEventListener('dblclick', function(e) {
    // 1. Check committed row
    const row = e.target.closest('tr.committed-row');
    if (row) {
        if (e.target.closest('button, a, select')) return;
        const appId = row.dataset.appId || row.id.replace('committed-row-', '');
        if (!appId) return;

        const mainSrv = row.dataset.main_service || '';
        const subSrv = row.dataset.sub_service || '';
        const srvName = (mainSrv ? mainSrv : '') + (subSrv ? ' ➔ ' + subSrv : '');

        const td = e.target.closest('td');
        if (e.target.closest(`#crow_work_details_${appId}`) || (td && td.querySelector(`#crow_work_details_${appId}`))) {
            const wdInput = document.getElementById(`crow_work_details_${appId}`);
            const text = (wdInput ? wdInput.value : '') || '';
            openQuickNotesModal('Work Details (कामाचा तपशील)', srvName || 'Application Details', text, true, appId, 'work_details');
        } else if (e.target.closest(`#crow_payment_remarks_${appId}`) || (td && td.querySelector(`#crow_payment_remarks_${appId}`))) {
            const prInput = document.getElementById(`crow_payment_remarks_${appId}`);
            const text = (prInput ? prInput.value : '') || '';
            openQuickNotesModal('Pending Remark / Notes', srvName || 'Application Details', text, false, appId, 'payment_remarks');
        }
        return;
    }

    // 2. Check active new-service entry row on top
    const activeRow = e.target.closest('#active-service-row');
    if (activeRow) {
        if (e.target.closest('button, a, select')) return;
        const srvSelect = document.getElementById('se_service_id');
        const srvName = srvSelect ? (srvSelect.options[srvSelect.selectedIndex]?.text || '') : 'New Entry';

        const td = e.target.closest('td');
        if (e.target.closest('#se_work_details') || (td && td.querySelector('#se_work_details'))) {
            const text = document.getElementById('se_work_details')?.value || '';
            openQuickNotesModal('Work Details (कामाचा तपशील)', srvName, text, true, 'ACTIVE_ROW', 'work_details');
        } else if (e.target.closest('#se_payment_remarks') || (td && td.querySelector('#se_payment_remarks'))) {
            const text = document.getElementById('se_payment_remarks')?.value || '';
            openQuickNotesModal('Pending Remark / Notes', srvName, text, false, 'ACTIVE_ROW', 'payment_remarks');
        }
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
        const fmOverlay = document.getElementById('modal-add-family-member');
        if (fmOverlay && fmOverlay.style.display !== 'none') {
            closeAddFamilyMemberModal();
            return;
        }
    }
});
refreshAllStatusDropdowns();
</script>
@include('partials.status_reorder_modal')
@endpush
@include('partials.combined_receipt_modal')
@endsection
