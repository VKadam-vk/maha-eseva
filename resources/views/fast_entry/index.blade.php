@extends('layouts.app')

@section('title', 'Fast Daily Entry & Service Work')

@section('content')
<style>
    .fast-entry-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        max-width: 1650px;
        margin: 0 auto;
    }

    /* Top Grid (Pocket Pay Inspired 2-Column Split) */
    .pocket-top-grid {
        display: grid;
        grid-template-columns: minmax(360px, 460px);
        gap: 20px;
        align-items: stretch;
        transition: all 0.25s ease;
    }

    .pocket-top-grid.has-customer {
        grid-template-columns: 380px 1fr;
    }

    @media (max-width: 1024px) {
        .pocket-top-grid,
        .pocket-top-grid.has-customer {
            grid-template-columns: 1fr;
        }
    }

    .pocket-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        box-shadow: 0 4px 15px -2px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .pocket-card-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: #ffffff;
        padding: 13px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #1e3a8a;
    }

    .pocket-card-header .card-title {
        font-size: 14.5px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: 0.02em;
    }

    .pocket-card-body {
        padding: 18px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Left Form Elements */
    .pocket-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        display: block;
    }

    .pocket-label.required::after {
        content: " *";
        color: #dc2626;
        font-weight: 800;
    }

    .pocket-input {
        width: 100%;
        height: 42px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .pocket-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
        outline: none;
    }

    .pocket-btn-group {
        display: flex;
        gap: 12px;
        margin-top: 16px;
    }

    .btn-go {
        flex: 1;
        height: 42px;
        background: #0284c7;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 14.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.3);
    }

    .btn-go:hover {
        background: #0369a1;
        transform: translateY(-1px);
    }

    .btn-reset {
        height: 42px;
        padding: 0 18px;
        background: #ffffff;
        color: #dc2626;
        border: 1.5px solid #f87171;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-reset:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }

    .pocket-hint-note {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 14px;
        line-height: 1.4;
        background: #f8fafc;
        border-left: 3px solid #0284c7;
        padding: 8px 12px;
        border-radius: 0 6px 6px 0;
    }

    /* Right Details Card Elements */
    .cust-empty-state {
        text-align: center;
        padding: 24px 20px;
        color: #94a3b8;
    }

    .cust-empty-state .empty-icon {
        font-size: 34px;
        color: #cbd5e1;
        margin-bottom: 8px;
    }

    .cust-empty-state .empty-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 4px;
    }

    .cust-empty-state .empty-desc {
        font-size: 12px;
        max-width: 360px;
        margin: 0 auto;
        line-height: 1.4;
    }

    .details-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 10px;
    }

    @media (min-width: 1100px) {
        .details-summary-grid {
            grid-template-columns: repeat(4, 1fr);
        }
        .summary-item-span-2 {
            grid-column: span 2;
        }
    }

    @media (max-width: 768px) {
        .details-summary-grid {
            grid-template-columns: 1fr;
        }
        .summary-item-span-2 {
            grid-column: span 1;
        }
    }

    .summary-item {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 11px;
        display: flex;
        flex-direction: column;
        gap: 3px;
        transition: all 0.2s ease;
        position: relative;
        min-width: 0;
    }

    .summary-item:hover {
        border-color: #cbd5e1;
        background: #f1f5f9;
    }

    .summary-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .summary-val {
        font-size: 14px;
        color: #0f172a;
        font-weight: 700;
        word-break: break-all;
    }

    /* Inline Edit Inputs for Profile: View Mode vs Edit Mode */
    .inline-edit-input {
        width: 100%;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        padding: 3px 6px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        transition: all 0.15s ease;
    }

    .inline-edit-select {
        width: 100%;
        border: 1px solid transparent;
        border-radius: 5px;
        background: transparent;
        padding: 2px 4px;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    /* When NOT in editing mode */
    #cust-loaded-state:not(.is-editing) .inline-edit-input,
    #cust-loaded-state:not(.is-editing) .inline-edit-select {
        border-color: transparent !important;
        background: transparent !important;
        box-shadow: none !important;
        color: #0f172a !important;
        padding-left: 0 !important;
        font-weight: 700 !important;
        opacity: 1 !important;
    }

    #cust-loaded-state:not(.is-editing) .inline-edit-input {
        pointer-events: auto !important;
        user-select: text !important;
        -webkit-user-select: text !important;
        cursor: text !important;
        outline: none !important;
    }

    #cust-loaded-state:not(.is-editing) .inline-edit-select {
        pointer-events: none !important;
        cursor: default !important;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    #cust-loaded-state:not(.is-editing) #rating-item-box .star-clickable-group {
        cursor: default;
        pointer-events: none;
    }

    /* When in editing mode */
    #cust-loaded-state.is-editing .inline-edit-input,
    #cust-loaded-state.is-editing .inline-edit-select {
        border: 1.5px solid #0284c7 !important;
        background: #ffffff !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15) !important;
        pointer-events: auto !important;
        cursor: text !important;
        outline: none;
    }

    #cust-loaded-state.is-editing .inline-edit-select {
        -webkit-appearance: auto;
        -moz-appearance: auto;
        appearance: auto;
        cursor: pointer !important;
    }

    .inline-edit-select:hover, .inline-edit-select:focus {
        border-color: #cbd5e1;
        background: #ffffff;
        outline: none;
    }

    /* Star Clickable Picker in Card */
    .star-clickable-group {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 2px;
        cursor: pointer;
    }

    .star-icon {
        font-size: 17px;
        color: #f59e0b;
        cursor: pointer;
        transition: transform 0.15s ease;
    }

    .star-icon:hover {
        transform: scale(1.25);
    }

    .star-icon.inactive {
        color: #cbd5e1;
    }

    .rating-badge {
        font-size: 12px;
        font-weight: 800;
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
        padding: 1px 7px;
        border-radius: 5px;
        margin-left: 6px;
    }

    /* Auto-save notification tag */
    .save-indicator {
        position: absolute;
        right: 8px;
        top: 8px;
        font-size: 10.5px;
        font-weight: 700;
        color: #16a34a;
        display: none;
    }

    /* Pocket Badges */
    .pocket-badge-neutral {
        font-size: 11.5px;
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 600;
    }

    .pocket-badge-active {
        font-size: 11.5px;
        background: #22c55e;
        color: #ffffff;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 700;
    }

    /* ========================================================================= */
    /* UNIFIED EXCEL SPREADSHEET TABLE                                           */
    /* ========================================================================= */
    .excel-table-scroll-wrapper {
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        overflow-x: auto;
        position: relative;
        -webkit-overflow-scrolling: touch;
        box-shadow: 0 4px 15px -2px rgba(15, 23, 42, 0.05);
    }

    .pocket-excel-table {
        width: 100%;
        min-width: 1450px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13.5px;
    }

    .pocket-excel-table thead tr {
        background: #0f172a;
        color: #f8fafc;
    }

    .pocket-excel-table th {
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 2px solid #334155;
        border-right: 1px solid #334155;
        white-space: nowrap;
    }

    .pocket-excel-table th:last-child {
        border-right: none;
    }

    .pocket-excel-table tbody tr {
        background: #ffffff;
        transition: background 0.15s ease;
    }

    .pocket-excel-table tbody tr.committed-row:hover {
        background: #f0f9ff;
    }

    .pocket-excel-table td {
        padding: 8px 10px;
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
    }

    .pocket-excel-table td:last-child {
        border-right: none;
    }

    /* Active Excel Input Row */
    .pocket-excel-table tr.active-entry-row {
        background: #fffbeb !important;
        border: 2px solid #f59e0b;
    }

    .pocket-excel-table tr.active-entry-row td {
        background: #fffbeb;
        border-top: 2px solid #f59e0b;
        border-bottom: 2px solid #f59e0b;
        padding: 6px 8px;
    }

    /* ========================================================================= */
    /* ========================================================================= */
    /* STICKY RIGHT STATUS & ACTIONS COLUMNS (FREEZE PANES ON RIGHT SIDE)        */
    /* ========================================================================= */
    .pocket-excel-table .sticky-col-status {
        position: -webkit-sticky !important;
        position: sticky !important;
        right: 260px !important;
        min-width: 155px !important;
        width: 155px !important;
        max-width: 155px !important;
        box-sizing: border-box !important;
    }

    .pocket-excel-table .sticky-col-actions {
        position: -webkit-sticky !important;
        position: sticky !important;
        right: 0 !important;
        min-width: 260px !important;
        width: 260px !important;
        max-width: 260px !important;
        box-sizing: border-box !important;
    }

    .pocket-excel-table th.sticky-col-status {
        z-index: 34 !important;
        background: #0f172a !important;
        color: #f59e0b !important;
        border-left: 1.5px solid #334155 !important;
        border-right: 1.5px solid #334155 !important;
        box-shadow: -4px 0 10px -2px rgba(0, 0, 0, 0.4) !important;
    }

    .pocket-excel-table th.sticky-col-actions {
        z-index: 35 !important;
        background: #0f172a !important;
        color: #ffffff !important;
        border-left: 1.5px solid #334155 !important;
    }

    .pocket-excel-table tr.active-entry-row td.sticky-col-status {
        z-index: 24 !important;
        background: #fffbeb !important;
        border-left: 1.5px solid #f59e0b !important;
        border-right: 1.5px solid #fde68a !important;
        border-top: 2px solid #f59e0b !important;
        border-bottom: 2px solid #f59e0b !important;
    }

    .pocket-excel-table tr.active-entry-row td.sticky-col-actions {
        z-index: 25 !important;
        background: #fffbeb !important;
        border-left: 1.5px solid #fde68a !important;
        border-top: 2px solid #f59e0b !important;
        border-bottom: 2px solid #f59e0b !important;
    }

    .pocket-excel-table tbody tr.committed-row td.sticky-col-status {
        z-index: 19 !important;
        background: #ffffff !important;
        border-left: 1.5px solid #cbd5e1 !important;
        border-right: 1.5px solid #e2e8f0 !important;
        box-shadow: -4px 0 8px -2px rgba(15, 23, 42, 0.08) !important;
    }

    .pocket-excel-table tbody tr.committed-row td.sticky-col-actions {
        z-index: 20 !important;
        background: #ffffff !important;
        border-left: 1.5px solid #e2e8f0 !important;
    }

    .pocket-excel-table tbody tr.committed-row:hover td.sticky-col-status,
    .pocket-excel-table tbody tr.committed-row:hover td.sticky-col-actions {
        background: #f0f9ff !important;
    }

    .pocket-excel-table tbody tr.committed-row.unlocked-row td.sticky-col-status,
    .pocket-excel-table tbody tr.committed-row.unlocked-row td.sticky-col-actions {
        background: #f0fdf4 !important;
    }

    .pocket-excel-table tbody tr.newly-saved-row-pulse td.sticky-col-status,
    .pocket-excel-table tbody tr.newly-saved-row-pulse td.sticky-col-actions {
        background: #dcfce7 !important;
    }

    .pocket-excel-table .excel-input,
    .pocket-excel-table .excel-select {
        width: 100%;
        height: 34px;
        font-size: 13.5px;
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 4px 8px;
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

    .pocket-excel-table .excel-input:focus,
    .pocket-excel-table .excel-select:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
        outline: none;
        background: #ffffff;
    }

    /* Direct Inline Excel Cell Inputs & Selects for Committed Rows */
    .pocket-excel-table tbody tr.committed-row td:has(.excel-cell-input) {
        cursor: text;
    }

    .pocket-excel-table .excel-cell-input {
        width: 100%;
        height: 34px;
        font-size: 13.5px;
        border: 1px solid transparent;
        border-radius: 6px;
        padding: 4px 8px;
        background: transparent;
        color: #0f172a;
        transition: all 0.15s ease;
    }

    .pocket-excel-table .excel-cell-input:hover {
        border-color: #cbd5e1;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .pocket-excel-table .excel-cell-input:focus {
        border-color: #0284c7;
        background: #ffffff;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
        outline: none;
    }

    .pocket-excel-table .excel-status-select {
        height: 32px;
        font-size: 11.5px;
        font-weight: 800;
        border-radius: 6px;
        padding: 3px 8px;
        cursor: pointer;
        border: 1.5px solid transparent;
        transition: all 0.15s ease;
        background: #f1f5f9;
    }

    .pocket-excel-table .excel-status-select:hover {
        filter: brightness(0.97);
        border-color: #94a3b8;
    }

    .pocket-excel-table .excel-status-select:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.25);
    }

    .pocket-excel-table .excel-operator-select {
        width: 100%;
        height: 34px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid transparent;
        border-radius: 6px;
        background: transparent;
        padding: 4px 8px;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .pocket-excel-table .excel-operator-select:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }

    .pocket-excel-table .excel-operator-select:focus {
        border-color: #0284c7;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
    }

    .saved-pulse-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 3px 7px;
        background: #dcfce7;
        color: #166534;
        font-size: 11px;
        font-weight: 800;
        border-radius: 5px;
        margin-left: 5px;
        animation: fadeInOut 1.5s forwards;
    }

    @keyframes fadeInOut {
        0% { opacity: 0; transform: scale(0.9); }
        15% { opacity: 1; transform: scale(1); }
        80% { opacity: 1; }
        100% { opacity: 0; }
    }

    /* Committed Row Locked vs Unlocked Mode */
    .pocket-excel-table tr.committed-row.locked-row {
        background: #ffffff;
    }
    .pocket-excel-table tr.committed-row.locked-row:hover {
        background: #f8fafc;
    }
    .pocket-excel-table tr.committed-row.unlocked-row {
        background: #f0fdf4 !important;
        box-shadow: inset 0 0 0 2px #22c55e !important;
    }

    .crow-view-mode {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .crow-edit-mode {
        display: none !important;
        align-items: center;
        gap: 4px;
    }
    .unlocked-row .crow-view-mode {
        display: none !important;
    }
    .unlocked-row .crow-edit-mode {
        display: flex !important;
    }

    .crow-view-text {
        font-size: 13px;
        color: #0f172a;
        font-weight: 600;
        user-select: text;
    }
    .crow-view-rate {
        font-size: 13.5px;
        color: #0f172a;
        font-weight: 800;
        font-family: var(--font-mono, monospace);
    }
    .crow-view-notes {
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 12px;
        color: #334155;
        font-weight: 500;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 4px;
        transition: background-color 0.15s ease, color 0.15s ease;
        user-select: text;
    }
    .crow-view-notes:hover {
        background-color: #f1f5f9;
        color: #0284c7;
    }
    .crow-view-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .btn-row-action.btn-row-edit {
        background: #eff6ff;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
        font-weight: 700;
    }
    .btn-row-action.btn-row-edit:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }
    .btn-row-action.btn-row-done {
        background: #16a34a !important;
        color: #ffffff !important;
        border: 1.5px solid #15803d !important;
        font-weight: 800;
    }
    .btn-row-action.btn-row-done:hover {
        background: #15803d !important;
    }

    .pocket-badge-danger {
        background: #fee2e2 !important;
        color: #dc2626 !important;
        border: 1px solid #f87171 !important;
    }

    @keyframes pulseNewSavedRow {
        0% { background-color: #86efac; }
        50% { background-color: #bbf7d0; }
        100% { background-color: transparent; }
    }
    .newly-saved-row-pulse {
        animation: pulseNewSavedRow 2s ease-out;
    }

    /* Sub-Service Eye Icon Button */
    .btn-doc-eye {
        width: 32px;
        height: 34px;
        flex-shrink: 0;
        background: #e0f2fe;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 13.5px;
        transition: all 0.2s ease;
    }

    .btn-doc-eye:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
    }

    /* Modal Overlay & Card for Required Docs & New Customer Confirmation */
    #docs-modal-overlay,
    .modal-overlay#docs-modal-overlay,
    #quick-notes-modal-overlay,
    .modal-overlay#quick-notes-modal-overlay,
    #new-customer-confirm-modal,
    .modal-overlay#new-customer-confirm-modal {
        position: fixed !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.82) !important;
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
    .modal-overlay#quick-notes-modal-overlay.open,
    #new-customer-confirm-modal.open,
    .modal-overlay#new-customer-confirm-modal.open {
        display: flex !important;
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
    }

    .docs-modal-card {
        position: relative !important;
        z-index: 100000000 !important;
        background: #ffffff !important;
        width: 100% !important;
        max-width: 560px !important;
        border-radius: 12px !important;
        box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.6) !important;
        border: 1.5px solid #cbd5e1 !important;
        overflow: hidden !important;
        animation: modalScaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .btn-doc-eye i,
    .btn-doc-eye-small i {
        pointer-events: none;
    }

    @keyframes modalScaleIn {
        from { opacity: 0; transform: scale(0.94); }
        to { opacity: 1; transform: scale(1); }
    }

    .docs-modal-header {
        background: #0f172a;
        color: #f8fafc;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-close-btn {
        background: transparent;
        border: none;
        font-size: 24px;
        color: #94a3b8;
        cursor: pointer;
        line-height: 1;
        padding: 2px 6px;
        border-radius: 6px;
        transition: all 0.15s ease;
    }

    .modal-close-btn:hover {
        color: #ffffff;
        background: #334155;
    }

    .docs-modal-body {
        padding: 18px 20px;
    }

    .docs-checklist-container {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        max-height: 240px;
        overflow-y: auto;
    }

    .doc-check-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 7px 0;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
    }

    .doc-check-item:last-child {
        border-bottom: none;
    }

    /* Status Input in Committed Rows */
    .pocket-excel-table .excel-status-input {
        width: 100%;
        height: 32px;
        font-size: 11.5px;
        font-weight: 800;
        border-radius: 6px;
        padding: 3px 8px;
        cursor: text;
        border: 1.5px solid transparent;
        transition: all 0.15s ease;
        text-transform: uppercase;
        background: #f1f5f9;
    }

    .pocket-excel-table .excel-status-input:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }

    .pocket-excel-table .excel-status-input:focus {
        border-color: #0284c7;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.25);
    }

    /* Work Details auto-expanding and resizable textarea */
    .pocket-excel-table .excel-work-details {
        width: 100%;
        min-width: 160px;
        max-width: 320px;
        min-height: 34px;
        height: 34px;
        resize: both;
        font-size: 12px;
        font-family: inherit;
        font-weight: 500;
        color: #1e293b;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 5px 8px;
        line-height: 1.35;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        overflow-y: auto;
        box-sizing: border-box;
    }

    .pocket-excel-table .excel-work-details:hover {
        border-color: #94a3b8;
    }

    .pocket-excel-table .excel-work-details:focus {
        border-color: #0284c7;
        outline: none;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
    }

    /* Date Input */
    .pocket-excel-table .excel-date-input {
        width: 100%;
        min-width: 120px;
        height: 34px;
        font-size: 11.5px;
        font-family: var(--font-mono, monospace);
        font-weight: 600;
        color: #334155;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 4px 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .pocket-excel-table .excel-date-input:hover {
        border-color: #94a3b8;
    }

    .pocket-excel-table .excel-date-input:focus {
        border-color: #0284c7;
        outline: none;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.2);
    }

    /* Row Action Buttons (Edit, Apply, Tutorial, Receipt) */
    .btn-row-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        font-size: 11.5px;
        font-weight: 700;
        padding: 0;
        width: 27px;
        min-width: 27px;
        height: 25px;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        line-height: 1;
        border: 1px solid transparent;
        box-sizing: border-box;
    }

    .btn-row-action i {
        font-size: 11.5px;
    }

    .btn-row-apply {
        background: #0284c7;
        color: #ffffff;
        border-color: #0369a1;
    }

    .btn-row-apply:hover {
        background: #0369a1;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(2, 132, 199, 0.35);
    }

    .btn-row-tutorial {
        background: #dc2626;
        color: #ffffff;
        border-color: #b91c1c;
    }

    .btn-row-tutorial:hover {
        background: #b91c1c;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(220, 38, 38, 0.35);
    }

    .btn-row-action.btn-row-receipt {
        background: #16a34a;
        color: #ffffff;
        border-color: #15803d;
    }

    .btn-row-action.btn-row-receipt:hover {
        background: #15803d;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(22, 163, 74, 0.35);
    }

    .btn-row-action.btn-row-delete {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .btn-row-action.btn-row-delete:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #b91c1c;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(220, 38, 38, 0.35);
    }

    .btn-row-view {
        background: #f1f5f9;
        color: #334155;
        border-color: #cbd5e1;
    }

    .btn-row-view:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .btn-doc-eye-small {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        background: #e0f2fe;
        color: #0284c7;
        border: 1px solid #bae6fd;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 10px;
        transition: all 0.15s ease;
    }

    .btn-doc-eye-small:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .btn-save-excel-row {
        height: 27px;
        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        color: white;
        border: 1px solid #c2410c;
        font-weight: 800;
        font-size: 11px;
        padding: 0 10px;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(234, 88, 12, 0.25);
        cursor: pointer;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s ease;
    }

    .btn-save-excel-row:hover {
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(234, 88, 12, 0.35);
    }

    /* Alert Banner */
    .save-alert-banner {
        display: none;
        background: #ecfdf5;
        border: 1.5px solid #86efac;
        color: #14532d;
        border-radius: 10px;
        padding: 12px 18px;
        align-items: center;
        justify-content: space-between;
        animation: fadeIn 0.3s ease;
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

<div class="fast-entry-container">
    <!-- ========================================================================= -->
    <!-- TOP ADVERTISING & ANNOUNCEMENT BANNER (Dynamic from Admin Settings)       -->
    <!-- ========================================================================= -->
    @php
        $tenant = Auth::user()->tenant;
        $adSettings = $tenant?->settings_json ?? [];
        $isAdEnabled = !array_key_exists('advertising_banner_enabled', $adSettings) || !empty($adSettings['advertising_banner_enabled']);
        $adTag = !empty($adSettings['advertising_banner_tag']) ? $adSettings['advertising_banner_tag'] : 'ADVERTISING';
        $defaultAdText = '📢 महा ई-सेवा केंद्र विशेष सूचना / जाहिरात: नवीन पॅन कार्ड (२ तासांत), आधार अपडेट, उत्पन्न दाखला, डोमिसाईल, नॉन-क्रिमिलेअर, लाडकी बहीण योजना, शेतकरी सन्मान निधी, रेशन कार्ड ई-केवायसी व सर्व शासकीय योजनांचे अर्ज आपल्या केंद्रावर जलद गतीने भरून मिळतील! त्वरित संपर्क साधा.';
        $adText = !empty($adSettings['advertising_banner_text']) ? $adSettings['advertising_banner_text'] : $defaultAdText;
        $adVisibility = $adSettings['advertising_banner_visibility'] ?? 'ALL';
        $allowedEmpIds = array_map('intval', (array) ($adSettings['advertising_banner_employee_ids'] ?? []));

        $user = Auth::user();
        $shouldShowAdBanner = false;

        if ($isAdEnabled) {
            if ($user->isSuperAdmin() || $user->isBusinessOwner()) {
                $shouldShowAdBanner = true;
            } elseif ($adVisibility === 'ALL') {
                $shouldShowAdBanner = true;
            } elseif ($adVisibility === 'SPECIFIC') {
                $currentEmpId = $user->employee?->id;
                if ($currentEmpId && in_array((int)$currentEmpId, $allowedEmpIds, true)) {
                    $shouldShowAdBanner = true;
                }
            }
        }
    @endphp

    @if($shouldShowAdBanner)
    <div class="advertising-banner-card" style="margin-bottom: 12px; background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #fde68a 100%); border: 1.5px solid #fcd34d; border-radius: 8px; padding: 7px 14px; box-shadow: 0 2px 5px rgba(245, 158, 11, 0.12); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 10px; flex: 1; min-width: 280px;">
            <span class="badge" style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px; text-transform: uppercase; box-shadow: 0 1px 3px rgba(194, 65, 12, 0.35); display: inline-flex; align-items: center; gap: 5px; flex-shrink: 0;">
                <i class="fa-solid fa-bullhorn" style="font-size: 11px;"></i> {{ $adTag }}
            </span>
            <div style="flex: 1; overflow: hidden; white-space: nowrap;">
                <marquee behavior="scroll" direction="left" scrollamount="6" onmouseover="this.stop();" onmouseout="this.start();" style="font-size: 12.5px; font-weight: 700; color: #9a3412; vertical-align: middle;">
                    {{ $adText }}
                </marquee>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
            <span style="font-size: 11px; font-weight: 700; color: #9a3412; background: rgba(255,255,255,0.7); padding: 3px 8px; border-radius: 5px; border: 1px solid #fed7aa;">
                <i class="fa-solid fa-bolt" style="font-size: 10.5px; color: #ea580c; margin-right: 3px;"></i> Fast Counter
            </span>
        </div>
    </div>
    @endif

    <!-- Top Header -->
    <div class="page-header" style="margin-bottom: 0;">
        <div>
            <h1 class="page-title" style="display: flex; align-items: center; gap: 10px;">
                <span style="display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 10px; background: #e0f2fe; color: #0284c7;">
                    <i class="fa-solid fa-bolt" style="font-size: 18px;"></i>
                </span>
                High-Speed Counter & Service Entry System
            </h1>
            <p class="page-subtitle" style="margin-top: 4px;">
                Fast Customer Lookup, Auto-CRM Registration & Continuous Excel Service Spreadsheet
            </p>
        </div>

        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <a href="{{ route('customers.index') }}" class="btn btn-secondary" style="font-weight: 600; padding: 8px 16px;">
                <i class="fa-solid fa-users" style="color: #0284c7;"></i> Open Customers CRM <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
            </a>
            <span class="badge" style="background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; font-size: 12.5px; padding: 7px 14px; font-weight: 600;">
                <i class="fa-solid fa-keyboard" style="color: #16a34a; margin-right: 4px;"></i> <strong>Enter</strong> in Row to Save & Next
            </span>
        </div>
    </div>

    <!-- Alert Notification Banner -->
    <div id="save-alert" class="save-alert-banner">
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="display: inline-flex; width: 32px; height: 32px; border-radius: 50%; background: #22c55e; color: white; align-items: center; justify-content: center; font-size: 14px;">
                <i class="fa-solid fa-check"></i>
            </span>
            <div>
                <strong id="alert-title" style="font-size: 14px;">Action Success</strong>
                <div id="alert-desc" style="font-size: 12.5px; color: #166534;">Customer details loaded.</div>
            </div>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('save-alert').style.display='none'" style="font-size: 12px;">
                <i class="fa-solid fa-xmark"></i> Dismiss
            </button>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- SERVICES MASTER CATALOG & RATES (Compact Aligned Toolbar Strip)           -->
    <!-- ========================================================================= -->
    @php
        $uniqueMainServices = $services->pluck('main_service_name')->filter()->unique()->sort()->values();
    @endphp
    <div class="pocket-card" style="border: 1.5px solid #cbd5e1; margin-bottom: 10px; background: #ffffff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); overflow: hidden;">
        <!-- Catalog Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 7px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <div style="font-size: 12.5px; font-weight: 800; color: #ffffff; display: flex; align-items: center; gap: 8px; letter-spacing: 0.3px;">
                <i class="fa-solid fa-layer-group" style="color: #38bdf8; font-size: 13.5px;"></i>
                <span>SERVICES MASTER CATALOG & RATES</span>
                <span class="badge" style="background: #334155; color: #38bdf8; font-size: 10px; font-weight: 700; border-radius: 6px; padding: 2px 7px;">
                    {{ $services->count() }} Services
                </span>
            </div>
            <div style="font-size: 11px; color: #94a3b8; font-weight: 600;">
                <i class="fa-solid fa-bolt" style="color: #f59e0b; margin-right: 4px;"></i> Instant Rates, Processing Days & Documents Checklist
            </div>
        </div>

        <!-- Integrated Single-Row Catalog Strip (MAIN SERVICES | SUB SERVICE | DOCUMENTS | RATE | DAYS | RESET) -->
        <div style="padding: 10px 16px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; align-items: flex-end; gap: 12px; flex-wrap: wrap;">
            <!-- 1. MAIN SERVICES -->
            <div style="flex: 1.2; min-width: 210px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px;">
                    <i class="fa-solid fa-folder-open" style="color: #0284c7; margin-right: 4px;"></i> Main Services
                </label>
                <select id="catalog_main_service_select" onchange="onCatalogMainSelectChange(this.value)"
                        style="width: 100%; height: 35px; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 6px; border: 1.5px solid #cbd5e1; background: #ffffff; color: #0f172a; outline: none; cursor: pointer; transition: all 0.15s ease;">
                    <option value="">-- Choose Main Service --</option>
                    @foreach($uniqueMainServices as $mainName)
                        <option value="{{ $mainName }}">{{ strtoupper($mainName) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 2. SUB SERVICE -->
            <div style="flex: 1.4; min-width: 240px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px;">
                    <i class="fa-solid fa-tag" style="color: #0284c7; margin-right: 4px;"></i> Sub Service
                </label>
                <select id="catalog_sub_service_select" onchange="onCatalogSubSelectChange(this.value)" disabled
                        style="width: 100%; height: 35px; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 6px; border: 1.5px solid #cbd5e1; background: #f1f5f9; color: #64748b; outline: none; cursor: not-allowed; transition: all 0.15s ease;">
                    <option value="">-- Choose Sub Service --</option>
                </select>
            </div>

            <!-- 3. DOCUMENTS (Eye Button) -->
            <div style="min-width: 125px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                    <i class="fa-solid fa-file-lines" style="color: #0284c7; margin-right: 3px;"></i> Documents
                </label>
                <button type="button" id="cat-view-doc-btn" onclick="openCatalogServiceDocs()" disabled
                        title="View Required Documents for Selected Service"
                        style="width: 100%; height: 35px; padding: 0 12px; background: #f1f5f9; border: 1.5px solid #cbd5e1; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 700; cursor: not-allowed; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s ease;">
                    <i class="fa-solid fa-eye" style="font-size: 13.5px;"></i>
                    <span>Documents</span>
                </button>
            </div>

            <!-- 3b. APPLY (Portal Link Button) -->
            <div style="min-width: 105px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                    <i class="fa-solid fa-arrow-up-right-from-square" style="color: #0284c7; margin-right: 3px;"></i> Apply
                </label>
                <button type="button" id="cat-view-apply-btn" onclick="openCatalogServicePortal()" disabled
                        title="Open Official Portal for Selected Service"
                        style="width: 100%; height: 35px; padding: 0 12px; background: #f1f5f9; border: 1.5px solid #cbd5e1; border-radius: 6px; color: #94a3b8; font-size: 12px; font-weight: 700; cursor: not-allowed; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s ease;">
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 12.5px;"></i>
                    <span>Apply</span>
                </button>
            </div>

            <!-- 4. RATE -->
            <div style="min-width: 120px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                    <i class="fa-solid fa-indian-rupee-sign" style="color: #16a34a; margin-right: 2px;"></i> Rate
                </label>
                <div id="cat-view-rate-box" style="height: 35px; padding: 0 10px; background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-family: var(--font-mono); font-size: 14.5px; font-weight: 800; color: #64748b; transition: all 0.2s ease;">
                    ₹ 0.00
                </div>
            </div>

            <!-- 5. DAYS -->
            <div style="min-width: 105px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.4px; text-align: center;">
                    <i class="fa-regular fa-clock" style="color: #0284c7; margin-right: 3px;"></i> Days
                </label>
                <div id="cat-view-days-box" style="height: 35px; padding: 0 10px; background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #64748b; gap: 4px; transition: all 0.2s ease;">
                    <span id="cat-view-days-text">--</span>
                </div>
            </div>

            <!-- 6. RESET -->
            <div style="min-width: 90px;">
                <label style="display: block; font-size: 11px; font-weight: 800; color: transparent; margin-bottom: 4px; user-select: none;">
                    Reset
                </label>
                <button type="button" onclick="resetCatalogSelection()" title="Reset Service Selection"
                        style="width: 100%; height: 35px; padding: 0 12px; background: #ffffff; color: #dc2626; border: 1.5px solid #fca5a5; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; transition: all 0.15s ease;">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 1. POCKET PAY INSPIRED 2-COLUMN SECTION (LEFT: LOOKUP/ENTRY, RIGHT: INFO) -->
    <!-- ========================================================================= -->
    <div class="pocket-top-grid" id="pocket-top-grid">
        <!-- LEFT BOX: Customer Name & Mobile Number -->
        <div class="pocket-card">
            <div class="pocket-card-header">
                <div class="card-title">
                    <i class="fa-solid fa-user-check"></i>
                    <span>Customer Quick Entry / Go</span>
                </div>
                <span style="font-size: 11px; opacity: 0.9;">Step 1</span>
            </div>

            <div class="pocket-card-body">
                <form id="quick-go-form" action="javascript:void(0);" method="POST" onsubmit="executeQuickGo(event); return false;">
                    @csrf
                    <!-- Mobile Number -->
                    <div style="margin-bottom: 14px;">
                        <label class="pocket-label required" for="fe_mobile">
                            Mobile Number
                        </label>
                        <input type="tel" id="fe_mobile" name="mobile" class="pocket-input font-mono" required 
                               placeholder="10 Digits (e.g. 9527667881)" maxlength="10" pattern="[0-9]{10}" autocomplete="off" autofocus
                               onkeydown="if(event.key==='Enter'){event.preventDefault(); event.stopPropagation(); executeQuickGo(event);}">
                    </div>

                    <!-- Action Buttons: Go & Reset -->
                    <div class="pocket-btn-group">
                        <button type="button" id="btn-go" class="btn-go" onclick="executeQuickGo(event)">
                            <i class="fa-solid fa-arrow-right"></i> Go
                        </button>
                        <button type="button" id="btn-reset" class="btn-reset" onclick="resetEntireDesk()">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </button>
                    </div>

                    <div class="pocket-hint-note">
                        <i class="fa-solid fa-circle-check" style="color: #0284c7;"></i> 
                        Enter Mobile Number, then click <strong>Go</strong>. Loads existing or prompts to create new!
                    </div>
                </form>
            </div>
        </div>

        <!-- RIGHT BOX: Customer Details (Click-To-Edit + Instant AutoSave) -->
        <div class="pocket-card" id="right-customer-card" style="display: none;">
            <div class="pocket-card-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="card-title">
                    <i class="fa-solid fa-address-card" style="color: #38bdf8;"></i>
                    <span>Customer Details</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span id="cd-status-badge" class="pocket-badge-neutral">
                        No Customer Selected
                    </span>
                    <span id="cd-blacklist-badge" class="badge" style="display: none; background: #dc2626; color: white; font-weight: 800; font-size: 11px; padding: 4px 8px; border-radius: 5px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-ban"></i> BLACKLISTED
                    </span>
                </div>
            </div>

            <div class="pocket-card-body">
                <!-- Empty State -->
                <div id="cust-empty-state" class="cust-empty-state">
                    <div class="empty-icon">
                        <i class="fa-solid fa-id-card-clip"></i>
                    </div>
                    <div class="empty-title">No Customer Selected</div>
                    <div class="empty-desc">
                        Enter customer name and 10-digit mobile number on the left, then click <strong>Go</strong>.
                    </div>
                </div>

                <!-- Loaded State (Sender Details Card with Direct Inline Editable Fields) -->
                <div id="cust-loaded-state" style="display: none;">
                    <input type="hidden" id="current_cust_id" value="">

                    <!-- Blacklisted Customer Alert Warning Banner -->
                    <div id="cd-blacklist-banner" style="display: none; background: #fef2f2; border: 1.5px solid #ef4444; border-radius: 8px; padding: 10px 14px; margin-bottom: 12px; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626; font-size: 18px;"></i>
                            <div>
                                <div style="font-size: 13px; font-weight: 800; color: #b91c1c;">⚠️ BLACKLISTED CUSTOMER</div>
                                <div id="cd-blacklist-reason-text" style="font-size: 11.5px; color: #7f1d1d; font-weight: 600;"></div>
                            </div>
                        </div>
                        <button type="button" onclick="toggleCustomerBlacklist(false)" class="btn btn-sm" style="font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; background: #ffffff; color: #dc2626; border: 1px solid #ef4444; cursor: pointer;">
                            <i class="fa-solid fa-unlock"></i> Remove Blacklist
                        </button>
                    </div>

                    <div class="details-summary-grid">
                        <!-- 1. NAME -->
                        <div class="summary-item summary-item-span-2" title="Customer Name">
                            <span class="summary-label" style="display: flex; align-items: center; justify-content: space-between;">
                                <span>Name <span style="color: #dc2626;">*</span></span>
                                <button type="button" onclick="copyCustomerDetailField('cd-inline-name', this)" title="Copy Name"
                                        style="background: none; border: none; color: #0284c7; cursor: pointer; padding: 0 3px; font-size: 11px;">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                            </span>
                            <input type="text" id="cd-inline-name" class="inline-edit-input" placeholder="Customer Name" readonly
                                   onkeydown="if(event.key==='Enter'){saveCustomerInlineDetails();}">
                            <span class="save-indicator" id="ind-name">✓ Saved</span>
                        </div>

                        <!-- 2. MOBILE -->
                        <div class="summary-item" title="Customer Mobile Number">
                            <span class="summary-label" style="display: flex; align-items: center; justify-content: space-between;">
                                <span>Mobile No</span>
                                <button type="button" onclick="copyCustomerDetailField('cd-inline-mobile', this)" title="Copy Mobile"
                                        style="background: none; border: none; color: #0284c7; cursor: pointer; padding: 0 3px; font-size: 11px;">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                            </span>
                            <input type="tel" id="cd-inline-mobile" class="inline-edit-input font-mono" placeholder="Mobile Number" maxlength="15" readonly
                                   onkeydown="if(event.key==='Enter'){saveCustomerInlineDetails();}">
                            <span class="summary-val font-mono" id="cd-mobile" style="display: none;">-</span>
                            <span class="save-indicator" id="ind-mobile">✓ Saved</span>
                        </div>

                        <!-- 2b. ALTERNATE MOBILE -->
                        <div class="summary-item" title="Alternate Mobile">
                            <span class="summary-label">Alt Mobile</span>
                            <input type="tel" id="cd-inline-alt-mobile" class="inline-edit-input font-mono" placeholder="Alternate Mobile" maxlength="20" readonly
                                   onkeydown="if(event.key==='Enter'){saveCustomerInlineDetails();}">
                            <span class="save-indicator" id="ind-alt-mobile">✓ Saved</span>
                        </div>

                        <!-- 3. CODE -->
                        <div class="summary-item">
                            <span class="summary-label">Customer Code</span>
                            <span class="summary-val font-mono" id="cd-code" style="color: #0284c7;">-</span>
                        </div>

                        <!-- 4. SERVICES COUNT -->
                        <div class="summary-item">
                            <span class="summary-label">Services Taken</span>
                            <span class="summary-val" id="cd-services-count" style="color: #166534;">0 Services</span>
                        </div>

                        <!-- 5. OUTSTANDING BALANCE -->
                        <div class="summary-item">
                            <span class="summary-label">Outstanding Balance</span>
                            <span class="summary-val font-mono" id="cd-outstanding">₹ 0.00</span>
                        </div>

                        <!-- 6. RATING -->
                        <div class="summary-item" id="rating-item-box" title="Customer Rating" tabindex="0">
                            <span class="summary-label">
                                <span>Rating</span>
                                <span class="save-indicator" id="ind-rating" style="display:none;">✓</span>
                            </span>
                            <div class="star-clickable-group">
                                <i class="fa-solid fa-star star-icon" data-val="1" onclick="setAndAutoSaveRating(1)"></i>
                                <i class="fa-solid fa-star star-icon" data-val="2" onclick="setAndAutoSaveRating(2)"></i>
                                <i class="fa-solid fa-star star-icon" data-val="3" onclick="setAndAutoSaveRating(3)"></i>
                                <i class="fa-solid fa-star star-icon" data-val="4" onclick="setAndAutoSaveRating(4)"></i>
                                <i class="fa-solid fa-star star-icon" data-val="5" onclick="setAndAutoSaveRating(5)"></i>
                                <span class="rating-badge font-mono" id="cd-rating-badge">5 ★</span>
                            </div>
                        </div>

                        <!-- 7. GENDER -->
                        <div class="summary-item">
                            <span class="summary-label">Gender <span style="color: #dc2626;">*</span></span>
                            <select id="cd-inline-gender" class="inline-edit-select" disabled>
                                <option value="MALE">Male</option>
                                <option value="FEMALE">Female</option>
                                <option value="OTHER">Other</option>
                            </select>
                        </div>

                        <!-- 8. OCCUPATION (Click to choose or Add New) -->
                        <div class="summary-item" title="Occupation">
                            <span class="summary-label">
                                <span>Occupation <span style="color: #dc2626;">*</span></span>
                                <span class="save-indicator" id="ind-occ" style="display: none;">✓ Saved</span>
                            </span>
                            <select id="cd-inline-occ" class="inline-edit-select" disabled onchange="onOccupationSelectChange(this)">
                                <option value="">-- Select Occupation --</option>
                            </select>
                        </div>

                        <!-- 9. BIRTH DATE -->
                        <div class="summary-item" title="Birth Date">
                            <span class="summary-label">Birth Date</span>
                            <input type="date" id="cd-inline-dob" class="inline-edit-input" style="font-size: 13px;" readonly disabled>
                        </div>

                        <!-- 10. EMAIL -->
                        <div class="summary-item" title="Customer Email Address">
                            <span class="summary-label" style="display: flex; align-items: center; justify-content: space-between;">
                                <span>Email</span>
                                <button type="button" onclick="copyCustomerDetailField('cd-inline-email', this)" title="Copy Email"
                                        style="background: none; border: none; color: #0284c7; cursor: pointer; padding: 0 3px; font-size: 11px;">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                            </span>
                            <input type="email" id="cd-inline-email" class="inline-edit-input" placeholder="Email Address" maxlength="255" readonly
                                   style="font-size: 12.5px;"
                                   onkeydown="if(event.key==='Enter'){saveCustomerInlineDetails();}">
                            <span class="save-indicator" id="ind-email">✓ Saved</span>
                        </div>
                    </div>

                    <!-- FAMILY MEMBERS / BENEFICIARIES STRIP (कुटुंब सदस्य / लाभार्थी) -->
                    <div id="cd-family-section" style="margin-top: 12px; padding: 10px 14px; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 8px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                            <div style="font-size: 12px; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-users" style="color: #0284c7;"></i>
                                <span>Family Members (कुटुंब सदस्य / लाभार्थी)</span>
                                <span id="family-members-count-badge" class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 10px; font-weight: 700; padding: 1px 7px; border-radius: 10px;">
                                    1 (Self)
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

                    <!-- Footer Actions -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; border-top: 1px solid #e2e8f0; padding-top: 8px; flex-wrap: wrap; gap: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <button type="button" id="btn-toggle-blacklist" onclick="promptCustomerBlacklist()" class="btn btn-sm" style="background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; font-weight: 700; font-size: 11.5px; border-radius: 6px; padding: 5px 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                                <i class="fa-solid fa-ban"></i> <span id="btn-blacklist-label">Blacklist Customer</span>
                            </button>
                            @if(auth()->user()?->isAdmin())
                                <button type="button" id="btn-delete-customer" onclick="deleteCurrentCustomer()" class="btn btn-sm" style="background: #fef2f2; color: #b91c1c; border: 1.5px solid #ef4444; font-weight: 700; font-size: 11.5px; border-radius: 6px; padding: 5px 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;" title="Delete Customer Profile & All Applications (Admin Only)">
                                    <i class="fa-solid fa-trash-can"></i> <span>Delete Customer</span>
                                </button>
                            @endif

                            <!-- Edit Actions: Toggles Edit and Save -->
                            <div id="cd-edit-actions" style="display: flex; align-items: center; gap: 6px;">
                                <!-- Normal View: Edit Button -->
                                <button type="button" id="btn-customer-edit" onclick="enableCustomerEditMode()" class="btn btn-sm"
                                        style="background: #e0f2fe; color: #0284c7; border: 1.5px solid #38bdf8; font-size: 11.5px; font-weight: 700; padding: 5px 14px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;"
                                        title="Click to edit customer details">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </button>

                                <!-- Active Edit: Save & Cancel Buttons -->
                                <div id="cd-editing-buttons" style="display: none; align-items: center; gap: 6px;">
                                    <button type="button" id="btn-customer-save" onclick="saveCustomerInlineDetails()" class="btn btn-sm"
                                            style="background: #16a34a; color: #ffffff; border: none; font-size: 11.5px; font-weight: 800; padding: 5px 14px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;"
                                            title="Save customer changes">
                                        <i class="fa-solid fa-check"></i> Save
                                    </button>
                                    <button type="button" id="btn-customer-cancel" onclick="cancelCustomerEditMode()" class="btn btn-sm"
                                            style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; font-size: 11.5px; font-weight: 600; padding: 5px 10px; border-radius: 6px; cursor: pointer;"
                                            title="Cancel changes">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                        <a id="cd-full-profile-link" href="#" class="btn btn-sm" style="color: #0284c7; font-weight: 700; font-size: 12px; text-decoration: none;">
                            Open Full CRM Profile <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. SINGLE UNIFIED EXCEL SPREADSHEET TABLE                                 -->
    <!-- ========================================================================= -->
    @php
        $uniqueMainServices = $services->pluck('main_service_name')->filter()->unique()->sort()->values();
    @endphp

    <div class="pocket-card" id="bottom-services-card" style="border: 1.5px solid #cbd5e1; display: none;">
        <div class="pocket-card-header" style="background: #0f172a; display: flex; justify-content: space-between; align-items: center;">
            <div class="card-title">
                <i class="fa-solid fa-table-cells" style="color: #38bdf8;"></i>
                <span>CUSTOMER SERVICES (New Service Entry Row on Top + All Services Below)</span>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="button" id="fe-btn-combined-receipt" onclick="openFastEntryCombinedReceipt()"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 6px; border: 1.5px solid #475569; background: #1e293b; color: #94a3b8; font-size: 11.5px; font-weight: 700; cursor: not-allowed;"
                        disabled title="Select services using checkboxes to print/share combined receipt">
                    <i class="fa-solid fa-receipt"></i> Combined Receipt (<span id="fe-combined-receipt-count">0</span>)
                </button>
                <div id="fast-entry-filter-toolbar"></div>
                <span id="services-badge" class="pocket-badge-neutral" style="background: #1e293b; color: #38bdf8; border: 1px solid #334155;">
                    0 Services
                </span>
                <span style="font-size: 11.5px; color: #94a3b8; font-weight: 600;">
                    <i class="fa-solid fa-keyboard" style="color: #f59e0b;"></i> Tab across cells | Enter to save
                </span>
            </div>
        </div>

        <div class="pocket-card-body" style="padding: 0;">
            <!-- LOCK BANNER WHEN CUSTOMER DETAILS ARE INCOMPLETE / UNSAVED -->
            <div id="service-entry-lock-banner" style="display: none; padding: 10px 16px; background: #fef2f2; border-bottom: 1.5px solid #fecaca; color: #991b1b; font-size: 12.5px; font-weight: 700; align-items: center; justify-content: space-between; gap: 10px;">
                <div>
                    <i class="fa-solid fa-lock" style="margin-right: 6px; color: #dc2626;"></i>
                    आधी वरील <strong>Customer Details</strong> मधील <strong>Name *</strong>, <strong>Gender *</strong> आणि <strong>Occupation *</strong> भरून <strong>Save</strong> करा — त्यानंतरच नवीन सेवा जोडण्याचे ऑप्शन्स चालू (Enable) होतील!
                </div>
            </div>

            <!-- STATUS COMBOBOX DATALIST (Supports Typing + Service-Specific Options) -->
            <datalist id="status-datalist">
                <option value="IN_PROGRESS">IN_PROGRESS</option>
                <option value="PENDING">PENDING</option>
                <option value="READY">READY</option>
                <option value="DELIVERED">DELIVERED</option>
                <option value="SUBMITTED">SUBMITTED</option>
                <option value="APPROVED">APPROVED</option>
                <option value="REJECTED">REJECTED</option>
            </datalist>

            <!-- UNIFIED EXCEL TABLE (Commited Rows + Live Input Row) -->
            <div class="excel-table-scroll-wrapper" style="border: none; border-radius: 0;">
                <table id="fast-entry-table" class="pocket-excel-table">
                    <thead>
                        <tr>
                            <th style="width: 180px; min-width: 180px; max-width: 180px; padding: 8px 10px;">
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <input type="checkbox" id="fe-select-all-receipt" onchange="toggleAllFastEntryReceiptChecks(this.checked)"
                                           title="Select All Services for Combined Receipt"
                                           style="width: 14px; height: 14px; cursor: pointer; accent-color: #16a34a;">
                                    <span># SR Number</span>
                                </div>
                            </th>
                            <th style="min-width: 160px;">
                                <div class="excel-th-inner">
                                    <span>1. Main Service *</span>
                                    <button type="button" class="excel-col-filter-btn" data-col="main_service" title="Filter by Main Service">
                                        <i class="fa-solid fa-filter"></i>
                                    </button>
                                </div>
                            </th>
                            <th style="min-width: 210px;">
                                <div class="excel-th-inner">
                                    <span>2. Sub Service *</span>
                                    <button type="button" class="excel-col-filter-btn" data-col="sub_service" title="Filter by Sub Service">
                                        <i class="fa-solid fa-filter"></i>
                                    </button>
                                </div>
                            </th>
                            <th style="min-width: 110px; color: #38bdf8; text-align: center;">Expected Days</th>
                            <th style="min-width: 125px; width: 130px;">3. Rate (₹) *</th>
                            <th style="min-width: 115px; width: 120px; color: #86efac;">4. Received (₹)</th>
                            <th style="min-width: 120px; width: 125px;">5. Remaining (₹)</th>
                            <th style="min-width: 125px; width: 130px; color: #c084fc; text-align: center;">6. Payment Mode</th>
                            <th style="min-width: 180px; color: #38bdf8;">7. Work Details</th>
                            <th style="min-width: 160px; color: #10b981;">8. Pending Remark</th>
                            <th style="min-width: 145px;">
                                <div class="excel-th-inner">
                                    <span>9. Operator</span>
                                    <button type="button" class="excel-col-filter-btn" data-col="operator" title="Filter by Operator">
                                        <i class="fa-solid fa-filter"></i>
                                    </button>
                                </div>
                            </th>
                            <th style="min-width: 145px; color: #fbbf24;">
                                <div class="excel-th-inner">
                                    <span>10. Follow-Up Date</span>
                                    <button type="button" class="excel-col-filter-btn" data-col="followup_date" title="Filter by Follow-Up Date">
                                        <i class="fa-solid fa-filter"></i>
                                    </button>
                                </div>
                            </th>
                            <!-- 11. Status (Sticky Right, Left of Actions) -->
                            <th class="sticky-col-status" style="width: 155px; min-width: 155px; max-width: 155px; text-align: center;">
                                <div class="excel-th-inner" style="justify-content: center; gap: 5px;">
                                    <span><i class="fa-solid fa-thumbtack" style="font-size: 10px; transform: rotate(45deg); color: #f59e0b;"></i> 11. Status</span>
                                    <button type="button" class="excel-col-filter-btn" data-col="status" title="Filter by Status">
                                        <i class="fa-solid fa-filter"></i>
                                    </button>
                                    <button type="button" onclick="openStatusReorderModal()" title="Change Status Sequence (Drag & Drop)" style="background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 11px; padding: 2px 4px;">
                                        <i class="fa-solid fa-arrow-down-up-across-line"></i>
                                    </button>
                                </div>
                            </th>
                            <!-- Actions & Quick Links (Sticky Right, Far Edge) -->
                            <th class="sticky-col-actions" style="width: 260px; min-width: 260px; max-width: 260px; text-align: center;">Actions & Quick Links</th>
                        </tr>
                    </thead>
                    <tbody id="services-tbody">
                        <!-- COMMITTED / EXISTING ROWS WILL BE INSERTED HERE DYNAMICALLY -->

                        <!-- ACTIVE SPREADSHEET INPUT ROW (Always present right below existing rows!) -->
                        <tr id="active-service-row" class="active-entry-row">
                            <!-- SR Number Column -->
                            <td style="width: 180px; min-width: 180px; max-width: 180px; padding: 6px 10px; box-sizing: border-box;">
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span class="badge" style="background: #f59e0b; color: white; font-weight: 800; font-size: 10.5px; padding: 3px 7px; border-radius: 5px; font-family: var(--font-mono); letter-spacing: 0.3px;">
                                        <i class="fa-solid fa-plus"></i> NEW ROW
                                    </span>
                                </div>
                                <div style="font-size: 11px; color: #64748b; font-family: var(--font-mono); font-weight: 600; margin-top: 4px; white-space: nowrap;">
                                    {{ now()->format('d-m-Y h:i A') }}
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
                                <div style="display: flex; align-items: center; gap: 6px;">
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
                                      style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700; font-size: 11.5px; padding: 4px 8px; border-radius: 5px;">
                                    -
                                </span>
                            </td>

                            <!-- 3. Rate (₹) -->
                            <td>
                                <input type="number" step="0.01" id="se_rate" class="excel-input font-mono" placeholder="0"
                                       oninput="calculateRemaining()" onkeydown="handleRowKeyDown(event)"
                                       style="font-weight: 700; font-size: 13.5px;">
                            </td>

                            <!-- 4. Received (₹) -->
                            <td>
                                <input type="number" step="0.01" id="se_received" class="excel-input font-mono" placeholder="0"
                                       oninput="calculateRemaining()" onkeydown="handleRowKeyDown(event)"
                                       style="font-weight: 700; font-size: 13.5px; color: #166534;">
                            </td>

                            <!-- 5. Remaining (₹) -->
                            <td>
                                <input type="text" id="se_remaining" class="excel-input font-mono" readonly placeholder="0.00"
                                       style="font-weight: 800; font-size: 13.5px; background: #f8fafc; color: #0f172a;">
                            </td>

                            <!-- 6. Payment Mode (Pending, Cash, Online, plus Add Custom...) -->
                            <td style="padding: 4px 6px;">
                                <select id="se_payment_mode" class="excel-select font-bold"
                                        onchange="onPaymentModeSelectChange(this)"
                                        onkeydown="handleRowKeyDown(event)"
                                        style="width: 100%; height: 34px; font-size: 12px; font-weight: 700; color: #4338ca; border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 2px 6px; cursor: pointer; background: #ffffff;"
                                        title="Payment Mode: Pending, Cash, Online, or Add Custom...">
                                    <option value="Pending" selected>Pending</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Online">Online</option>
                                    <option value="__NEW_PAYMENT_MODE__" style="color: #0284c7; font-weight: 800;">➕ नवीन जोडा (Add New)...</option>
                                </select>
                            </td>

                            <!-- 7. Work Details (Minimized Normal by default) -->
                            <td style="padding: 4px 6px;">
                                <textarea id="se_work_details" class="excel-work-details"
                                          placeholder="Work details, notes, ack no..."
                                          rows="1"
                                          title="Work Details: Citizen notes, application numbers, or document status"
                                          oninput="autoExpandWorkDetails(this)"
                                          onfocus="autoExpandWorkDetails(this)"
                                          onblur="minimizeWorkDetails(this)"
                                          onkeydown="handleRowKeyDown(event)"></textarea>
                            </td>

                            <!-- 8. Pending Remark (Minimized Normal by default) -->
                            <td style="padding: 4px 6px;">
                                <textarea id="se_payment_remarks" class="excel-work-details"
                                          placeholder="Pending remark / notes..."
                                          rows="1"
                                          title="Pending Remark: Pending reason, documents needed, notes, etc."
                                          oninput="autoExpandWorkDetails(this)"
                                          onfocus="autoExpandWorkDetails(this)"
                                          onblur="minimizeWorkDetails(this)"
                                          onkeydown="handleRowKeyDown(event)"></textarea>
                            </td>

                            <!-- 9. Operator -->
                            <td>
                                <select id="se_operator" class="excel-select" onkeydown="handleRowKeyDown(event)" style="font-weight: 600; font-size: 12.5px;">
                                    <option value="">-- Operator --</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ strtoupper($emp->user?->name ?? $emp->name ?? 'Staff') }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <!-- 9. Follow-Up Date -->
                            <td style="padding: 4px 6px;">
                                <input type="date" id="se_followup" class="excel-date-input"
                                       value="{{ date('Y-m-d') }}"
                                       title="Expected Follow-up Date"
                                       onkeydown="handleRowKeyDown(event)">
                            </td>

                            <!-- 10. Status (Sticky Right, Left of Actions) -->
                            <td class="sticky-col-status" style="padding: 4px 6px; width: 155px; min-width: 155px; max-width: 155px; text-align: center;">
                                <select id="se_status" class="excel-select font-bold status-select"
                                        data-prev="IN_PROGRESS"
                                        onchange="onActiveStatusSelectChange(this)"
                                        onkeydown="handleRowKeyDown(event)"
                                        style="width: 100%; height: 30px; font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 2px 4px;">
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

                            <!-- Actions & Quick Links: Save + Apply + Tutorial (Sticky Right, Far Edge) -->
                            <td class="sticky-col-actions" style="text-align: center; white-space: nowrap; padding: 4px 6px; width: 260px; min-width: 260px; max-width: 260px;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: nowrap;">
                                    <button type="button" id="btn-save-row" class="btn-save-excel-row" onclick="saveActiveServiceRow()" title="Save Service Entry (Enter)">
                                        <i class="fa-solid fa-check"></i> Save
                                    </button>
                                    <a id="row-btn-apply" href="#" target="_blank" class="btn-row-action btn-row-apply" title="Apply Now on Official Portal" style="display: none;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a id="row-btn-tutorial" href="#" target="_blank" class="btn-row-action btn-row-tutorial" title="Watch Tutorial Video" style="display: none;">
                                        <i class="fa-solid fa-video"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Hidden inputs for service form -->
            <input type="hidden" id="se_customer_id" value="">
            <input type="hidden" id="se_service_id" value="">
            <input type="hidden" id="se_sub_service" value="">
            <input type="hidden" id="se_docs_list" value="">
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

<!-- WORK DETAILS & NOTES QUICK VIEW & COPY MODAL (Option 2 - Double-Click Viewer) -->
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

<!-- Modal: New Customer Confirmation Popup -->
<div id="new-customer-confirm-modal" class="modal-overlay" style="display: none;" onclick="if(event.target===this)closeNewCustomerModal()">
    <div class="confirm-modal-card" style="position: relative; background: #ffffff; width: 100%; max-width: 490px; border-radius: 14px; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5); border: 1.5px solid #cbd5e1; overflow: hidden; animation: modalScaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);" onclick="event.stopPropagation()">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #f8fafc; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(2, 132, 199, 0.25); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #ffffff;">नवीन ग्राहक नोंदणी (Customer Not Found)</h3>
                    <p style="margin: 2px 0 0 0; font-size: 12px; color: #94a3b8; font-weight: 500;">नवीन प्रोफाईल तयार करण्यासाठी कन्फर्मेशन</p>
                </div>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeNewCustomerModal()" title="Close" style="background: transparent; border: none; font-size: 24px; color: #94a3b8; cursor: pointer; line-height: 1; padding: 2px 6px; border-radius: 6px;">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div style="padding: 22px 24px;">
            <!-- Notice Box with Mobile Number -->
            <div style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; margin-bottom: 18px; display: flex; align-items: center; gap: 14px;">
                <div style="width: 42px; height: 42px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <div>
                    <div style="font-size: 11.5px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Mobile Number / मोबाईल क्रमांक</div>
                    <div style="font-size: 17px; font-weight: 800; color: #0f172a; font-family: monospace;" id="confirm-modal-mobile-text">
                        9876543210
                    </div>
                </div>
            </div>

            <p style="font-size: 13.5px; color: #334155; margin: 0 0 16px 0; line-height: 1.5;">
                हा मोबाईल नंबर सिस्टीममध्ये आधीपासून नोंदणीकृत नाही. <strong>या ग्राहकाचे नवीन प्रोफाईल तयार करायचे आहे का?</strong>
            </p>

            <!-- Customer Name Input -->
            <div style="margin-bottom: 14px;">
                <label for="confirm-modal-name-input" style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">
                    ग्राहकाचे पूर्ण नाव (Customer Full Name)
                </label>
                <input type="text" id="confirm-modal-name-input" name="new_cust_name_temp" class="form-control"
                       placeholder="उदा. Vinod Kadam / VINOD KADAM" autocomplete="off"
                       style="height: 44px; font-size: 14px; font-weight: 700; border: 2px solid #cbd5e1; border-radius: 8px;"
                       onkeydown="if(event.key === 'Enter'){ event.preventDefault(); confirmAndCreateCustomer(); }">
                <small style="color: #64748b; font-size: 11.5px; margin-top: 4px; display: block;">
                    नाव तपासून किंवा बदलून 'हो, प्रोफाईल बनवा' वर क्लिक करा.
                </small>
            </div>

            <!-- Alternate Mobile (Optional) -->
            <div style="margin-bottom: 20px;">
                <label for="confirm-modal-alt-mobile-input" style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">
                    पर्यायी मोबाईल क्रमांक (Alternate Mobile - ऐच्छिक)
                </label>
                <input type="tel" id="confirm-modal-alt-mobile-input" name="new_cust_alt_mob_temp" class="form-control font-mono"
                       placeholder="उदा. 9822012345" maxlength="20" autocomplete="new-password" readonly
                       onfocus="this.removeAttribute('readonly');"
                       style="height: 42px; font-size: 14px; font-weight: 600; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff;"
                       onkeydown="if(event.key === 'Enter'){ event.preventDefault(); confirmAndCreateCustomer(); }">
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 16px;">
                <button type="button" class="btn btn-secondary" onclick="closeNewCustomerModal()" style="font-weight: 600; padding: 10px 18px; font-size: 13px; border-radius: 8px;">
                    <i class="fa-solid fa-xmark"></i> रद्द करा (Cancel)
                </button>
                <button type="button" id="btn-confirm-create-customer" onclick="confirmAndCreateCustomer()" class="btn btn-primary"
                        style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border-color: #0284c7; font-weight: 700; padding: 10px 22px; font-size: 13.5px; border-radius: 8px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);">
                    <i class="fa-solid fa-user-plus"></i> हो, प्रोफाईल बनवा (Create Profile)
                </button>
            </div>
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
                    HEAD OF FAMILY: <strong style="color: #0f172a;" id="fm-modal-head-name">-</strong>
                </div>
                <div style="font-size: 11.5px; color: #64748b; font-family: monospace;" id="fm-modal-head-mobile">-</div>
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
// 1. GLOBAL STATE & SERVICES MASTER
// ==========================================
let currentLoadedCustomer = null;
let loadedApplications = {};
window.allServices = @json($services);
const allServices = window.allServices;
window.allEmployees = @json($employees);
const allEmployees = window.allEmployees;
const IS_ADMIN = {{ auth()->user()?->isAdmin() ? 'true' : 'false' }};
const CAN_DELETE_SERVICES = {{ auth()->user()?->canDeleteServices() ? 'true' : 'false' }};
const IS_SOFTWARE_OWNER = {{ auth()->user()?->isSoftwareOwner() ? 'true' : 'false' }};
window.activeFamilyFilter = 'ALL';
window.activeBeneficiaryMemberId = null;
let currentCustomerAllApplications = [];

// ==========================================
// FAMILY MEMBERS / BENEFICIARY MANAGEMENT
// ==========================================
function renderFamilyMembers(members) {
    const container = document.getElementById('family-members-pills');
    const countBadge = document.getElementById('family-members-count-badge');
    if (!container) return;

    const custName = currentLoadedCustomer ? currentLoadedCustomer.name : 'Head (Self)';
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
            <span id="fm-head-name">${escapeHtml(custName)}</span>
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

    if (currentLoadedCustomer) {
        renderFamilyMembers(currentLoadedCustomer.family_members || []);
    }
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

    if (window.fastEntryFilter) {
        window.fastEntryFilter.refresh();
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
            memName = (currentLoadedCustomer ? currentLoadedCustomer.name : 'मुख्य ग्राहक');
        } else if (currentLoadedCustomer && currentLoadedCustomer.family_members) {
            const m = currentLoadedCustomer.family_members.find(x => x.id == window.activeFamilyFilter);
            if (m) memName = `${m.name} (${m.relation_label || m.relation})`;
        } else if (window.activeFamilyFilter === 'ALL') {
            memName = 'कुटुंबासाठी';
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

    const badge = document.getElementById('services-badge');
    if (badge) {
        let filterName = 'सर्व कुटुंब';
        if (window.activeFamilyFilter === 'HEAD') {
            filterName = (currentLoadedCustomer ? currentLoadedCustomer.name : 'Self');
        } else if (window.activeFamilyFilter !== 'ALL' && currentLoadedCustomer && currentLoadedCustomer.family_members) {
            const m = currentLoadedCustomer.family_members.find(x => x.id == window.activeFamilyFilter);
            if (m) filterName = m.name;
        }
        if (window.activeFamilyFilter === 'ALL') {
            badge.innerText = `${visibleCount} Services (All Family)`;
        } else {
            badge.innerText = `${visibleCount} Services (${filterName})`;
        }
    }
}

function updateActiveBeneficiaryIndicator() {
    const tag = document.getElementById('se-active-beneficiary-tag');
    if (!tag) return;

    if (window.activeBeneficiaryMemberId && currentLoadedCustomer && currentLoadedCustomer.family_members) {
        const mem = currentLoadedCustomer.family_members.find(m => m.id == window.activeBeneficiaryMemberId);
        if (mem) {
            tag.innerHTML = `
                <span class="badge" style="background: #0284c7; color: white; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; max-width: 165px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="For: ${escapeHtml(mem.name)} (${escapeHtml(mem.relation_label || mem.relation)})">
                    <i class="fa-solid fa-users" style="font-size: 9px; flex-shrink: 0;"></i> <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">For: ${escapeHtml(mem.name)} (${escapeHtml(mem.relation_label || mem.relation)})</span>
                </span>
            `;
            return;
        }
    }

    // Default: Head (Self)
    const custName = currentLoadedCustomer ? currentLoadedCustomer.name : 'Self';
    tag.innerHTML = `
        <span class="badge" style="background: #e2e8f0; color: #475569; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; max-width: 165px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="For: ${escapeHtml(custName)} (Self)">
            <i class="fa-solid fa-user-check" style="font-size: 9px; flex-shrink: 0;"></i> <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">For: ${escapeHtml(custName)} (Self)</span>
        </span>
    `;
}

function openAddFamilyMemberModal() {
    if (!currentLoadedCustomer) {
        alert('Please select or create a customer first.');
        return;
    }

    const headNameEl = document.getElementById('fm-modal-head-name');
    const headMobEl = document.getElementById('fm-modal-head-mobile');
    if (headNameEl) headNameEl.textContent = currentLoadedCustomer.name;
    if (headMobEl) headMobEl.textContent = currentLoadedCustomer.mobile;

    // Reset form & mode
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
    if (!currentLoadedCustomer || !currentLoadedCustomer.family_members) {
        return;
    }

    const member = currentLoadedCustomer.family_members.find(m => m.id == memberId);
    if (!member) {
        alert('Family member details not found.');
        return;
    }

    const headNameEl = document.getElementById('fm-modal-head-name');
    const headMobEl = document.getElementById('fm-modal-head-mobile');
    if (headNameEl) headNameEl.textContent = currentLoadedCustomer.name;
    if (headMobEl) headMobEl.textContent = currentLoadedCustomer.mobile;

    // Set Edit Mode & pre-fill existing values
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

    if (!currentLoadedCustomer) {
        alert('No active customer loaded.');
        return;
    }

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
            customer_id: currentLoadedCustomer.id,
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
            if (currentLoadedCustomer) {
                currentLoadedCustomer.family_members = res.family_members || [];
                if (!isEdit) {
                    const newMemId = res.member ? res.member.id : null;
                    window.activeBeneficiaryMemberId = newMemId;
                    window.activeFamilyFilter = newMemId ? newMemId : 'ALL';
                }
                renderFamilyMembers(currentLoadedCustomer.family_members);
                filterServicesTableByActiveMember();
            }
            showAlert(isEdit ? 'Family Member Updated!' : 'Family Member Added!', res.message || 'Details saved successfully.');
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
        showAlert('Unauthorized', 'Only administrators can remove family members.');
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
            if (currentLoadedCustomer) {
                currentLoadedCustomer.family_members = res.family_members || [];
                renderFamilyMembers(currentLoadedCustomer.family_members);
                filterServicesTableByActiveMember();
            }
            showAlert('Member Removed', res.message || 'Family member removed.');
        } else {
            alert('Error: ' + (res.message || 'Failed to remove member.'));
        }
    })
    .catch(() => alert('Network error while deleting member.'));
}

// ==========================================
// 2. QUICK GO: SEARCH / PROMPT TO CREATE IN CRM
// ==========================================
function executeQuickGo(e, confirmCreate = false) {
    if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
    }

    const mobileInput = document.getElementById('fe_mobile');
    const nameInput = document.getElementById('fe_name');
    const modalNameInput = document.getElementById('confirm-modal-name-input');
    const btnGo = document.getElementById('btn-go');

    const mobile = mobileInput.value.trim().replace(/[^0-9]/g, '');
    const name = (confirmCreate && modalNameInput ? modalNameInput.value.trim() : '') || (nameInput ? nameInput.value.trim() : '');

    if (mobile.length !== 10) {
        alert('Please enter a valid 10-digit mobile number');
        mobileInput.focus();
        return;
    }

    btnGo.disabled = true;
    btnGo.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

    fetch('{{ route("fast_entry.quick_go") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            mobile: mobile,
            customer_name: name,
            confirm_create: confirmCreate,
            alternate_mobile: document.getElementById('confirm-modal-alt-mobile-input')?.value?.trim() || null
        })
    })
    .then(async res => {
        if (!res) return null;
        if (res.status === 401) {
            alert('तुमचे लॉगिन सेशन संपले आहे (Session Expired). कृपया पुन्हा लॉगिन (Login) करा.');
            window.location.href = '{{ route("login") }}';
            return null;
        }
        if (res.status === 419) {
            alert('Your session was refreshed. Reloading page...');
            window.location.reload();
            return null;
        }
        return res.json();
    })
    .then(res => {
        if (!res) return;
        btnGo.disabled = false;
        btnGo.innerHTML = '<i class="fa-solid fa-arrow-right"></i> Go';

        if (res.success) {
            // Case 1: Customer DOES NOT exist -> directly create profile without confirmation popup
            if (res.exists === false) {
                executeQuickGo(null, true);
                return;
            }

            // Case 2: Customer exists or has just been created
            closeNewCustomerModal();
            currentLoadedCustomer = res.customer;
            populateCustomerUI(res.customer, res.is_new);
            renderCommittedServices(res.applications || []);

            // Link customer to Service Entry row
            document.getElementById('se_customer_id').value = res.customer.id;

            if (res.is_new || isCustomerProfileIncomplete(res.customer)) {
                enableCustomerEditMode();
                const nameInp = document.getElementById('cd-inline-name');
                if (nameInp && /^citizen\s+\d+$/i.test((nameInp.value || '').trim())) {
                    nameInp.value = '';
                }
                if (nameInp) {
                    nameInp.focus();
                    nameInp.select();
                }
                showAlert(
                    res.is_new ? 'नवीन प्रोफाईल तयार झाले!' : 'प्रोफाईल अपूर्ण आहे!',
                    'कृपया ग्राहकाचे Name, Gender आणि Occupation भरून Save करा. त्यानंतरच सेवा देता येईल.'
                );
            } else {
                // Show alert banner
                showAlert('Customer Profile Loaded', res.message);

                // Focus on Main Service dropdown for immediate row typing!
                document.getElementById('se_main_service').focus();
            }
        } else {
            alert('Error: ' + (res.message || 'Failed to process customer.'));
        }
    })
    .catch(err => {
        btnGo.disabled = false;
        btnGo.innerHTML = '<i class="fa-solid fa-arrow-right"></i> Go';
        const createBtn = document.getElementById('btn-confirm-create-customer');
        if (createBtn) {
            createBtn.disabled = false;
            createBtn.innerHTML = '<i class="fa-solid fa-user-plus"></i> हो, प्रोफाईल बनवा (Create Profile)';
        }
        alert('Network error while processing customer.');
    });
}

function showNewCustomerModal(mobile, name) {
    const modal = document.getElementById('new-customer-confirm-modal');
    const mobileText = document.getElementById('confirm-modal-mobile-text');
    const nameInput = document.getElementById('confirm-modal-name-input');
    const altMobInput = document.getElementById('confirm-modal-alt-mobile-input');
    const createBtn = document.getElementById('btn-confirm-create-customer');

    if (mobileText) mobileText.textContent = mobile;
    if (nameInput) nameInput.value = name || document.getElementById('fe_name')?.value?.trim() || '';
    if (altMobInput) {
        altMobInput.value = '';
        altMobInput.setAttribute('readonly', 'readonly');
    }
    if (createBtn) {
        createBtn.disabled = false;
        createBtn.innerHTML = '<i class="fa-solid fa-user-plus"></i> हो, प्रोफाईल बनवा (Create Profile)';
    }

    if (modal) {
        modal.classList.add('open');
        modal.style.setProperty('display', 'flex', 'important');
        modal.style.setProperty('opacity', '1', 'important');
        modal.style.setProperty('visibility', 'visible', 'important');
        modal.style.setProperty('z-index', '999999999', 'important');
        setTimeout(() => {
            if (nameInput) {
                nameInput.focus();
                nameInput.select();
            }
        }, 100);
    }
}

function confirmAndCreateCustomer() {
    const btn = document.getElementById('btn-confirm-create-customer');
    const nameInput = document.getElementById('confirm-modal-name-input');
    const custName = (nameInput ? nameInput.value.trim() : '');

    // Sync name back to the main fast-entry name input
    const feName = document.getElementById('fe_name');
    if (feName && custName) {
        feName.value = custName;
    }

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> नोंदणी होत आहे...';
    }

    executeQuickGo(null, true);
}

function closeNewCustomerModal() {
    const modal = document.getElementById('new-customer-confirm-modal');
    if (modal) {
        modal.classList.remove('open');
        modal.style.setProperty('display', 'none', 'important');
        modal.style.setProperty('opacity', '0', 'important');
        modal.style.setProperty('visibility', 'hidden', 'important');
    }

    const nameInput = document.getElementById('confirm-modal-name-input');
    if (nameInput) nameInput.value = '';
    const altMobInput = document.getElementById('confirm-modal-alt-mobile-input');
    if (altMobInput) altMobInput.value = '';

    const btn = document.getElementById('btn-confirm-create-customer');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-user-plus"></i> हो, प्रोफाईल बनवा (Create Profile)';
    }

    const feMobile = document.getElementById('fe_mobile');
    if (feMobile) feMobile.focus();
}

// Close modal on backdrop click or Escape key
document.addEventListener('DOMContentLoaded', function() {
    const newCustModal = document.getElementById('new-customer-confirm-modal');
    if (newCustModal) {
        newCustModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeNewCustomerModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('new-customer-confirm-modal');
            if (modal && modal.style.display === 'flex') {
                closeNewCustomerModal();
            }
        }
    });
});

// Auto-lookup when 10 digits are typed in mobile field
document.getElementById('fe_mobile').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// ==========================================
// 3. UI POPULATION (RIGHT DETAILS & SERVICES)
// ==========================================
function populateCustomerUI(cust, isNew) {
    const grid = document.getElementById('pocket-top-grid');
    if (grid) grid.classList.add('has-customer');

    const rightCard = document.getElementById('right-customer-card');
    if (rightCard) rightCard.style.display = 'flex';

    const bottomCard = document.getElementById('bottom-services-card');
    if (bottomCard) bottomCard.style.display = 'flex';

    document.getElementById('cust-empty-state').style.display = 'none';
    document.getElementById('cust-loaded-state').style.display = 'block';

    const statusBadge = document.getElementById('cd-status-badge');
    if (cust.is_blacklisted) {
        statusBadge.className = 'pocket-badge-danger';
        statusBadge.innerText = '⛔ BLACKLISTED';
    } else if (isNew) {
        statusBadge.className = 'pocket-badge-active';
        statusBadge.innerText = 'Auto-Saved to CRM';
    } else {
        statusBadge.className = 'pocket-badge-active';
        statusBadge.innerText = 'Existing Active Customer';
    }

    document.getElementById('current_cust_id').value = cust.id;
    document.getElementById('cd-inline-name').value = cust.name;
    const cdMobInp = document.getElementById('cd-inline-mobile');
    if (cdMobInp) cdMobInp.value = cust.mobile;
    const cdMobSpan = document.getElementById('cd-mobile');
    if (cdMobSpan) cdMobSpan.innerText = cust.mobile;
    const altMobInput = document.getElementById('cd-inline-alt-mobile');
    if (altMobInput) altMobInput.value = cust.alternate_mobile || '';
    document.getElementById('cd-code').innerText = cust.customer_code;
    document.getElementById('cd-services-count').innerText = `${cust.total_services} Services`;
    
    const outEl = document.getElementById('cd-outstanding');
    outEl.innerText = `₹ ${parseFloat(cust.total_outstanding).toFixed(2)}`;
    outEl.style.color = cust.total_outstanding > 0 ? '#dc2626' : '#166534';

    // Rating & Gender
    renderStarRating(cust.star_rating || 5);
    document.getElementById('cd-inline-gender').value = cust.gender || 'MALE';
    renderOccupationOptions(cust.occupation || '');
    document.getElementById('cd-inline-dob').value = cust.birth_date || '';
    const emailInp = document.getElementById('cd-inline-email');
    if (emailInp) emailInp.value = cust.email || '';
    document.getElementById('cd-full-profile-link').href = cust.profile_url;

    // Render Family Members
    window.activeBeneficiaryMemberId = null;
    renderFamilyMembers(cust.family_members || []);

    // Update Blacklist Status UI
    updateBlacklistUI(cust);

    // Sync back left name if blank
    const feNameEl = document.getElementById('fe_name');
    if (feNameEl && !feNameEl.value) {
        feNameEl.value = cust.name;
    }

    // Ensure customer fields always start in locked view mode
    lockCustomerFields();

    if (cust.is_blacklisted) {
        showAlert('⛔ BLACKLISTED CUSTOMER', `Caution: Customer is marked as BLACKLISTED! Reason: ${cust.blacklist_reason || 'Flagged by desk operator'}`);
    }
}

function updateBlacklistUI(cust) {
    const isBl = !!(cust && cust.is_blacklisted);
    const badge = document.getElementById('cd-blacklist-badge');
    const banner = document.getElementById('cd-blacklist-banner');
    const reasonText = document.getElementById('cd-blacklist-reason-text');
    const btnLabel = document.getElementById('btn-blacklist-label');
    const btn = document.getElementById('btn-toggle-blacklist');
    const statusBadge = document.getElementById('cd-status-badge');

    if (badge) badge.style.display = isBl ? 'inline-flex' : 'none';
    if (banner) {
        banner.style.display = isBl ? 'flex' : 'none';
        if (reasonText) reasonText.textContent = cust && cust.blacklist_reason ? `Reason: ${cust.blacklist_reason}` : 'No specific reason provided';
    }
    if (btnLabel) btnLabel.textContent = isBl ? 'Remove from Blacklist' : 'Blacklist Customer';
    if (btn) {
        btn.style.background = isBl ? '#dcfce7' : '#fee2e2';
        btn.style.color = isBl ? '#166534' : '#dc2626';
        btn.style.borderColor = isBl ? '#86efac' : '#fca5a5';
    }
    if (statusBadge && cust) {
        if (isBl) {
            statusBadge.className = 'pocket-badge-danger';
            statusBadge.innerText = '⛔ BLACKLISTED';
        } else {
            statusBadge.className = 'pocket-badge-active';
            statusBadge.innerText = 'Existing Active Customer';
        }
    }
}

function promptCustomerBlacklist() {
    if (!currentLoadedCustomer) {
        alert('Please select or search a customer first.');
        return;
    }
    const isCurBlacklisted = !!currentLoadedCustomer.is_blacklisted;

    if (isCurBlacklisted) {
        if (confirm(`Remove ${currentLoadedCustomer.name} (${currentLoadedCustomer.customer_code}) from Blacklist?`)) {
            toggleCustomerBlacklist(false);
        }
    } else {
        const reason = prompt(`Enter reason for Blacklisting ${currentLoadedCustomer.name}:`, 'Payment pending / non-cooperative citizen');
        if (reason !== null && reason.trim() !== '') {
            toggleCustomerBlacklist(true, reason.trim());
        }
    }
}

function toggleCustomerBlacklist(setBlacklist, reason = '') {
    if (!currentLoadedCustomer) return;
    const custId = currentLoadedCustomer.id;

    fetch('{{ route("fast_entry.toggle_blacklist") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            customer_id: custId,
            is_blacklisted: setBlacklist,
            blacklist_reason: reason
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            currentLoadedCustomer.is_blacklisted = res.is_blacklisted;
            currentLoadedCustomer.blacklist_reason = res.blacklist_reason || '';
            updateBlacklistUI(currentLoadedCustomer);
            showAlert(res.is_blacklisted ? 'Customer Blacklisted' : 'Blacklist Removed', res.message);
        } else {
            alert('Error: ' + res.message);
        }
    })
    .catch(() => alert('Network error updating blacklist status.'));
}

// ==========================================
// 4. INLINE EDIT / SAVE CONTROLS FOR CUSTOMER CARD
// ==========================================
let isCustomerEditing = false;

function lockCustomerFields() {
    isCustomerEditing = false;
    const loadedState = document.getElementById('cust-loaded-state');
    if (loadedState) loadedState.classList.remove('is-editing');

    // Make inputs readonly & selects disabled
    const nameInp = document.getElementById('cd-inline-name');
    if (nameInp) nameInp.readOnly = true;

    const mobInp = document.getElementById('cd-inline-mobile');
    if (mobInp) mobInp.readOnly = true;

    const altMobInp = document.getElementById('cd-inline-alt-mobile');
    if (altMobInp) altMobInp.readOnly = true;

    const dobInp = document.getElementById('cd-inline-dob');
    if (dobInp) {
        dobInp.readOnly = true;
        dobInp.disabled = true;
    }

    const emailInp = document.getElementById('cd-inline-email');
    if (emailInp) emailInp.readOnly = true;

    const genderSel = document.getElementById('cd-inline-gender');
    if (genderSel) genderSel.disabled = true;

    const occSel = document.getElementById('cd-inline-occ');
    if (occSel) occSel.disabled = true;

    // Toggle header buttons: show Edit, hide Save/Cancel
    const btnEdit = document.getElementById('btn-customer-edit');
    if (btnEdit) btnEdit.style.display = 'inline-flex';

    const editBtns = document.getElementById('cd-editing-buttons');
    if (editBtns) editBtns.style.display = 'none';

    updateServiceEntryLockState();
}

function copyCustomerDetailField(inputId, btn) {
    const inp = document.getElementById(inputId);
    if (!inp || !inp.value) return;
    const val = inp.value.trim();
    if (!val) return;

    const onCopied = () => {
        if (btn) {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check" style="color: #16a34a;"></i>';
            setTimeout(() => { btn.innerHTML = orig; }, 1500);
        }
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(val).then(onCopied).catch(() => {
            inp.select();
            document.execCommand('copy');
            onCopied();
        });
    } else {
        inp.select();
        document.execCommand('copy');
        onCopied();
    }
}

function enableCustomerEditMode() {
    if (!currentLoadedCustomer) {
        showAlert('No Customer Selected', 'Please search or select a customer first.');
        return;
    }

    isCustomerEditing = true;
    const loadedState = document.getElementById('cust-loaded-state');
    if (loadedState) loadedState.classList.add('is-editing');

    // Unlock inputs & selects
    const nameInp = document.getElementById('cd-inline-name');
    if (nameInp) nameInp.readOnly = false;

    const mobInp = document.getElementById('cd-inline-mobile');
    if (mobInp) mobInp.readOnly = false;

    const altMobInp = document.getElementById('cd-inline-alt-mobile');
    if (altMobInp) altMobInp.readOnly = false;

    const dobInp = document.getElementById('cd-inline-dob');
    if (dobInp) {
        dobInp.readOnly = false;
        dobInp.disabled = false;
    }

    const emailInp = document.getElementById('cd-inline-email');
    if (emailInp) emailInp.readOnly = false;

    const genderSel = document.getElementById('cd-inline-gender');
    if (genderSel) genderSel.disabled = false;

    const occSel = document.getElementById('cd-inline-occ');
    if (occSel) occSel.disabled = false;

    // Toggle header buttons: hide Edit, show Save/Cancel
    const btnEdit = document.getElementById('btn-customer-edit');
    if (btnEdit) btnEdit.style.display = 'none';

    const editBtns = document.getElementById('cd-editing-buttons');
    if (editBtns) editBtns.style.display = 'inline-flex';

    // Focus name input for immediate editing
    if (nameInp) {
        nameInp.focus();
        nameInp.select();
    }

    updateServiceEntryLockState();
}

function cancelCustomerEditMode() {
    if (currentLoadedCustomer) {
        const nameInp = document.getElementById('cd-inline-name');
        if (nameInp) nameInp.value = currentLoadedCustomer.name || '';

        const mobInp = document.getElementById('cd-inline-mobile');
        if (mobInp) mobInp.value = currentLoadedCustomer.mobile || '';

        const altMobInp = document.getElementById('cd-inline-alt-mobile');
        if (altMobInp) altMobInp.value = currentLoadedCustomer.alternate_mobile || '';

        const genderSel = document.getElementById('cd-inline-gender');
        if (genderSel) genderSel.value = currentLoadedCustomer.gender || 'MALE';

        const dobInp = document.getElementById('cd-inline-dob');
        if (dobInp) dobInp.value = currentLoadedCustomer.birth_date || '';

        const emailInp = document.getElementById('cd-inline-email');
        if (emailInp) emailInp.value = currentLoadedCustomer.email || '';

        renderOccupationOptions(currentLoadedCustomer.occupation || '');
        renderStarRating(currentLoadedCustomer.star_rating || 5);
    }
    lockCustomerFields();
}

function isCustomerProfileIncomplete(cust) {
    if (!cust) return true;
    const nm = (cust.name || '').trim();
    const g = (cust.gender || '').trim();
    const occ = (cust.occupation || '').trim();
    if (!nm || /^citizen\s+\d+$/i.test(nm)) return true;
    if (!g) return true;
    if (!occ) return true;
    return false;
}

function updateServiceEntryLockState() {
    const activeRow = document.getElementById('active-service-row');
    const banner = document.getElementById('service-entry-lock-banner');
    if (!activeRow) return;

    const shouldLock = !currentLoadedCustomer || isCustomerEditing || isCustomerProfileIncomplete(currentLoadedCustomer);

    if (shouldLock) {
        if (banner) {
            banner.style.display = currentLoadedCustomer ? 'flex' : 'none';
        }
        activeRow.style.opacity = '0.42';
        activeRow.style.pointerEvents = 'none';
        activeRow.style.filter = 'grayscale(0.5)';
        activeRow.querySelectorAll('input, select, button').forEach(el => {
            if (!el.hasAttribute('data-pre-lock-disabled')) {
                el.setAttribute('data-pre-lock-disabled', el.disabled ? '1' : '0');
            }
            el.disabled = true;
        });
    } else {
        if (banner) banner.style.display = 'none';
        activeRow.style.opacity = '';
        activeRow.style.pointerEvents = '';
        activeRow.style.filter = '';
        activeRow.querySelectorAll('input, select, button').forEach(el => {
            const wasDisabled = el.getAttribute('data-pre-lock-disabled') === '1';
            el.removeAttribute('data-pre-lock-disabled');
            if (el.id === 'se_sub_service_select') {
                const mainVal = document.getElementById('se_main_service')?.value || '';
                el.disabled = !mainVal;
            } else {
                el.disabled = wasDisabled;
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateServiceEntryLockState();
});

function saveCustomerInlineDetails() {
    if (!currentLoadedCustomer) return;

    const custId = currentLoadedCustomer.id;
    const name = (document.getElementById('cd-inline-name')?.value || '').trim();
    const rawMobile = (document.getElementById('cd-inline-mobile')?.value || '').trim();
    const altMobile = (document.getElementById('cd-inline-alt-mobile')?.value || '').trim();
    const gender = (document.getElementById('cd-inline-gender')?.value || '').trim();
    const dob = document.getElementById('cd-inline-dob')?.value || '';
    const occ = (document.getElementById('cd-inline-occ')?.value || '').trim();
    const email = (document.getElementById('cd-inline-email')?.value || '').trim();

    if (!name || /^citizen\s+\d+$/i.test(name)) {
        alert('कृपया ग्राहकाचे पूर्ण नाव (Customer Name) टाका!');
        document.getElementById('cd-inline-name')?.focus();
        return;
    }

    if (!gender) {
        alert('कृपया Gender निवडा!');
        document.getElementById('cd-inline-gender')?.focus();
        return;
    }

    if (!occ) {
        alert('कृपया Occupation (व्यवसाय) निवडा!');
        document.getElementById('cd-inline-occ')?.focus();
        return;
    }

    const cleanMobile = rawMobile.replace(/[^0-9]/g, '');
    if (cleanMobile.length < 10) {
        alert('Please enter a valid 10-digit mobile number.');
        document.getElementById('cd-inline-mobile')?.focus();
        return;
    }

    const saveBtn = document.getElementById('btn-customer-save');
    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
    }

    const payload = {
        _token: '{{ csrf_token() }}',
        customer_id: custId,
        name: name,
        mobile: cleanMobile,
        alternate_mobile: altMobile,
        gender: gender,
        birth_date: dob || null,
        occupation: occ,
        email: email || null
    };

    fetch('{{ route("fast_entry.update_customer") }}', {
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
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fa-solid fa-check"></i> Save';
        }

        if (res.success) {
            // Update customer memory state
            currentLoadedCustomer.name = name;
            currentLoadedCustomer.mobile = cleanMobile;
            currentLoadedCustomer.alternate_mobile = altMobile;
            currentLoadedCustomer.gender = gender;
            currentLoadedCustomer.birth_date = dob;
            currentLoadedCustomer.occupation = occ;
            currentLoadedCustomer.email = email;

            // Sync left panel inputs
            const feName = document.getElementById('fe_name');
            if (feName) feName.value = name;
            const feMob = document.getElementById('fe_mobile');
            if (feMob) feMob.value = cleanMobile;

            // Update mobile display span if present
            const cdMobSpan = document.getElementById('cd-mobile');
            if (cdMobSpan) cdMobSpan.innerText = cleanMobile;

            // Update head beneficiary pill if present
            const headNameEl = document.getElementById('fm-head-name');
            if (headNameEl) headNameEl.textContent = name;
            updateActiveBeneficiaryIndicator();

            // Lock fields back to view mode
            lockCustomerFields();

            showAlert('Success', 'Customer details saved successfully!');
            document.getElementById('se_main_service')?.focus();
        } else {
            alert(res.message || 'Failed to save customer details.');
        }
    })
    .catch(err => {
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fa-solid fa-check"></i> Save';
        }
        alert('Server error while saving customer details.');
    });
}

function deleteCurrentCustomer() {
    if (!IS_ADMIN) {
        showAlert('Unauthorized', 'Only administrators can delete customers.');
        return;
    }

    if (!currentLoadedCustomer) {
        showAlert('No Customer Selected', 'Please load a customer first.');
        return;
    }

    const custName = currentLoadedCustomer.name || 'this customer';
    const custCode = currentLoadedCustomer.customer_code || '';

    if (!confirm(`Are you sure you want to permanently delete customer "${custName}" (${custCode})?\n\nWARNING: All services, applications, payments, documents, and family member records for this customer will be permanently deleted!\n\nThis action CANNOT be undone.`)) {
        return;
    }

    fetch(`/fast-entry/customers/${currentLoadedCustomer.id}`, {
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
            showAlert('Customer Deleted', res.message || 'Customer profile deleted successfully.');
            resetEntireDesk();
        } else {
            alert(res.message || 'Failed to delete customer.');
        }
    })
    .catch(err => {
        alert('Server error while deleting customer.');
    });
}

function autoSaveCustomerField(fieldName, fieldValue) {
    const custId = document.getElementById('current_cust_id').value;
    if (!custId) return;

    if (fieldName === 'mobile') {
        const clean = fieldValue.replace(/[^0-9]/g, '');
        if (clean.length < 10) return;
        fieldValue = clean;
    }

    const payload = {
        _token: '{{ csrf_token() }}',
        customer_id: custId
    };
    payload[fieldName] = fieldValue;

    fetch('{{ route("fast_entry.update_customer") }}', {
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
            // Show subtle saved indicator
            if (fieldName === 'name') {
                const ind = document.getElementById('ind-name');
                if (ind) {
                    ind.style.display = 'inline';
                    setTimeout(() => ind.style.display = 'none', 1500);
                }
                const feNameEl = document.getElementById('fe_name');
                if (feNameEl) feNameEl.value = fieldValue;
                if (currentLoadedCustomer) currentLoadedCustomer.name = fieldValue;
                const headNameEl = document.getElementById('fm-head-name');
                if (headNameEl) headNameEl.textContent = fieldValue;
                updateActiveBeneficiaryIndicator();
            } else if (fieldName === 'mobile') {
                const ind = document.getElementById('ind-mobile');
                if (ind) {
                    ind.style.display = 'inline';
                    setTimeout(() => ind.style.display = 'none', 1500);
                }
                document.getElementById('fe_mobile').value = fieldValue;
                if (currentLoadedCustomer) currentLoadedCustomer.mobile = fieldValue;
                const cdMobSpan = document.getElementById('cd-mobile');
                if (cdMobSpan) cdMobSpan.innerText = fieldValue;
            } else if (fieldName === 'alternate_mobile') {
                const ind = document.getElementById('ind-alt-mobile');
                if (ind) {
                    ind.style.display = 'inline';
                    setTimeout(() => ind.style.display = 'none', 1500);
                }
            } else if (fieldName === 'occupation') {
                const ind = document.getElementById('ind-occ');
                if (ind) {
                    ind.style.display = 'inline';
                    setTimeout(() => ind.style.display = 'none', 1500);
                }
            }
        }
    })
    .catch(() => {});
}

// Star Rating click or key press (1 to 5)
function renderStarRating(val) {
    val = parseInt(val, 10) || 5;
    document.getElementById('cd-rating-badge').innerText = `${val} ★`;
    const stars = document.querySelectorAll('#rating-item-box .star-icon');
    stars.forEach(star => {
        const starVal = parseInt(star.getAttribute('data-val'), 10);
        if (starVal <= val) {
            star.className = 'fa-solid fa-star star-icon';
        } else {
            star.className = 'fa-solid fa-star star-icon inactive';
        }
    });
}

function setAndAutoSaveRating(val) {
    if (!isCustomerEditing) return;
    val = parseInt(val, 10);
    renderStarRating(val);
    autoSaveCustomerField('star_rating', val);

    const ind = document.getElementById('ind-rating');
    if (ind) {
        ind.style.display = 'inline';
        setTimeout(() => ind.style.display = 'none', 1200);
    }
}

// Global Keyboard Handler for Star Rating (Keys 1 to 5)
document.addEventListener('keydown', function(e) {
    if (!isCustomerEditing) return;
    // If user is typing in a text field or select, do not trigger star change
    const tag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
    if (tag === 'input' || tag === 'textarea' || tag === 'select') {
        return;
    }

    if (currentLoadedCustomer && ['1', '2', '3', '4', '5'].includes(e.key)) {
        e.preventDefault();
        setAndAutoSaveRating(parseInt(e.key, 10));
    }
});

// ==========================================
// 4b. OCCUPATION DROPDOWN & CUSTOM PERSISTENCE
// ==========================================
const DEFAULT_OCCUPATIONS = [
    'FARMER',
    'BUSINESS / SHOP',
    'PRIVATE SERVICE',
    'GOVERNMENT SERVICE',
    'STUDENT',
    'HOUSEWIFE',
    'SELF EMPLOYED',
    'DAILY WAGER / LABOUR',
    'DRIVER',
    'RETIRED',
    'TEACHER',
    'ADVOCATE',
    'DOCTOR',
    'OTHER'
];
const SERVER_OCCUPATIONS = @json($existingOccupations ?? []);

function getSavedOccupations() {
    let customList = [];
    try {
        const stored = localStorage.getItem('maha_eseva_custom_occupations');
        if (stored) customList = JSON.parse(stored);
    } catch(e) {}
    if (!Array.isArray(customList)) customList = [];

    return Array.from(new Set([
        ...DEFAULT_OCCUPATIONS,
        ...(Array.isArray(SERVER_OCCUPATIONS) ? SERVER_OCCUPATIONS : []),
        ...customList
    ])).map(s => (s || '').trim().toUpperCase()).filter(Boolean);
}

function recordCustomOccupation(val) {
    if (!val) return;
    const clean = val.trim().toUpperCase();
    if (!clean || clean === '__NEW_OCCUPATION__') return;

    let customList = [];
    try {
        const stored = localStorage.getItem('maha_eseva_custom_occupations');
        if (stored) customList = JSON.parse(stored);
    } catch(e) {}
    if (!Array.isArray(customList)) customList = [];

    if (!customList.includes(clean)) {
        customList.push(clean);
        try {
            localStorage.setItem('maha_eseva_custom_occupations', JSON.stringify(customList));
        } catch(e) {}
    }
}

function renderOccupationOptions(selectedVal) {
    const occSelect = document.getElementById('cd-inline-occ');
    if (!occSelect) return;

    const cleanSel = (selectedVal || '').trim().toUpperCase();
    const list = getSavedOccupations();

    if (cleanSel && !list.includes(cleanSel)) {
        list.push(cleanSel);
    }

    let html = '<option value="">-- Select Occupation --</option>';
    list.forEach(occ => {
        const isSel = (occ === cleanSel) ? 'selected' : '';
        html += `<option value="${escapeHtml(occ)}" ${isSel}>${escapeHtml(occ)}</option>`;
    });
    html += '<option value="__NEW_OCCUPATION__" style="color: #0284c7; font-weight: 700;">➕ Add New Occupation...</option>';

    occSelect.innerHTML = html;
    occSelect.dataset.prev = cleanSel;
}

function onOccupationSelectChange(selectEl) {
    if (!selectEl) return;
    if (selectEl.value === '__NEW_OCCUPATION__') {
        const custom = prompt('Enter new occupation (e.g. ADVOCATE, POLICE, ENGINEER):');
        if (custom && custom.trim()) {
            const clean = custom.trim().toUpperCase();
            recordCustomOccupation(clean);
            renderOccupationOptions(clean);
            selectEl.value = clean;
            selectEl.dataset.prev = clean;
        } else {
            selectEl.value = selectEl.dataset.prev || '';
            return;
        }
    } else {
        selectEl.dataset.prev = selectEl.value;
    }
}

// Initial populate of occupation options
renderOccupationOptions('');

// ==========================================
// 5. UNIFIED EXCEL TABLE: RENDER COMMITTED ROWS
// ==========================================
function getEmployeeName(empId, fallback = '') {
    if (!empId) return (fallback || '').toUpperCase();
    const empList = window.allEmployees || (typeof allEmployees !== 'undefined' ? allEmployees : []);
    const emp = (empList || []).find(e => e.id == empId);
    if (!emp) return (fallback || '').toUpperCase();
    const name = (emp.user && emp.user.name) ? emp.user.name : (emp.name || fallback || '');
    return name.toUpperCase();
}

function isEmployeeAllowedForService(emp, serviceId = null, mainServiceName = null) {
    if (!emp) return false;
    const srvList = emp.services || [];
    // If employee has no assigned specific services (empty array), they can handle ALL services
    if (!srvList || srvList.length === 0) return true;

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

function getEmployeeOptionsHtml(selectedId, serviceId = null, mainServiceName = null) {
    let html = '<option value="">-- Unassigned --</option>';
    const empList = window.allEmployees || (typeof allEmployees !== 'undefined' ? allEmployees : []);
    (empList || []).forEach(emp => {
        const isAllowed = isEmployeeAllowedForService(emp, serviceId, mainServiceName);
        const isSelected = (selectedId && emp.id == selectedId);

        // Include employee if allowed for this service, OR if already selected on this row, OR if no service specified yet
        if (isAllowed || isSelected || (!serviceId && !mainServiceName)) {
            const name = (emp.user && emp.user.name) ? emp.user.name : (emp.name || 'Staff');
            const sel = isSelected ? 'selected' : '';
            html += `<option value="${emp.id}" ${sel}>${name.toUpperCase()}</option>`;
        }
    });
    return html;
}

function updateActiveRowOperatorOptions(serviceId = null, mainServiceName = null) {
    const opSelect = document.getElementById('se_operator');
    if (!opSelect) return;
    const currentSelected = opSelect.value;
    opSelect.innerHTML = getEmployeeOptionsHtml(currentSelected, serviceId, mainServiceName);
}

function renderCommittedServices(apps) {
    const tbody = document.getElementById('services-tbody');
    const activeRow = document.getElementById('active-service-row');

    // Remove any previously rendered committed rows (keep only active row)
    const oldRows = tbody.querySelectorAll('tr.committed-row');
    oldRows.forEach(r => r.remove());

    loadedApplications = {};
    currentCustomerAllApplications = apps || [];

    if (!apps || apps.length === 0) {
        document.getElementById('services-badge').innerText = '0 Services';
        if (currentLoadedCustomer) {
            renderFamilyMembers(currentLoadedCustomer.family_members || []);
        }
        if (window.fastEntryFilter) {
            window.fastEntryFilter.refresh();
        }
        return;
    }

    apps.forEach(app => {
        loadedApplications[app.id] = app;
        const tr = createCommittedRowElement(app);
        tbody.appendChild(tr);
    });

    if (currentLoadedCustomer) {
        renderFamilyMembers(currentLoadedCustomer.family_members || []);
    }
    filterServicesTableByActiveMember();
}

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
// STATUS COMBOBOX & PER-SERVICE PERSISTENCE
// ==========================================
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

function getSavedStatusesForService(serviceName) {
    const key = (serviceName || 'DEFAULT').trim().toUpperCase();
    let storedMap = {};
    try {
        const stored = localStorage.getItem('maha_eseva_service_statuses');
        if (stored) storedMap = JSON.parse(stored);
    } catch(e) {}

    const defaultList = DEFAULT_SERVICE_STATUSES[key] || DEFAULT_SERVICE_STATUSES['DEFAULT'];
    const customList = storedMap[key] || [];

    return Array.from(new Set([...defaultList, ...customList]));
}

function initCustomStatuses() {
    updateStatusDatalistForService('DEFAULT');
    // Initially blank status input
    const seStatus = document.getElementById('se_status');
    if (seStatus) {
        seStatus.value = '';
        applyStatusInputStyle(seStatus);
    }
}

// ==========================================
// PAYMENT MODE DROPDOWN & DYNAMIC PERSISTENCE
// ==========================================
const DEFAULT_PAYMENT_MODES = ['Pending', 'Cash', 'Online'];

function getSavedPaymentModes() {
    let customList = [];
    try {
        const stored = localStorage.getItem('maha_eseva_custom_payment_modes');
        if (stored) customList = JSON.parse(stored);
    } catch(e) {}
    if (!Array.isArray(customList)) customList = [];

    return Array.from(new Set([
        ...DEFAULT_PAYMENT_MODES,
        ...customList
    ])).filter(Boolean);
}

function recordCustomPaymentMode(mode) {
    if (!mode) return;
    const val = mode.trim();
    if (!val || val === '__NEW_PAYMENT_MODE__') return;

    let customList = [];
    try {
        const stored = localStorage.getItem('maha_eseva_custom_payment_modes');
        if (stored) customList = JSON.parse(stored);
    } catch(e) {}
    if (!Array.isArray(customList)) customList = [];

    if (!customList.some(m => m.toLowerCase() === val.toLowerCase())) {
        customList.push(val);
        try {
            localStorage.setItem('maha_eseva_custom_payment_modes', JSON.stringify(customList));
        } catch(e) {}
    }
}

function getPaymentModeOptionsHtml(selectedVal = 'Pending') {
    const list = getSavedPaymentModes();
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

function renderActivePaymentModeOptions(selectedVal = 'Pending') {
    const selectEl = document.getElementById('se_payment_mode');
    if (!selectEl) return;
    selectEl.innerHTML = getPaymentModeOptionsHtml(selectedVal);
    selectEl.dataset.prev = selectedVal;
}

function onPaymentModeSelectChange(selectEl, appId = null) {
    if (!selectEl) return;
    if (selectEl.value === '__NEW_PAYMENT_MODE__') {
        const custom = prompt('नवीन Payment Mode चे नाव टाका (उदा. PhonePe, Google Pay, Cheque, UPI):');
        if (custom && custom.trim()) {
            const clean = custom.trim();
            recordCustomPaymentMode(clean);
            if (appId) {
                selectEl.innerHTML = getPaymentModeOptionsHtml(clean);
                selectEl.value = clean;
                selectEl.dataset.prev = clean;
                autoSaveCommittedRow(appId);
            } else {
                renderActivePaymentModeOptions(clean);
                selectEl.value = clean;
                selectEl.dataset.prev = clean;
            }
        } else {
            selectEl.value = selectEl.dataset.prev || 'Pending';
            return;
        }
    } else {
        selectEl.dataset.prev = selectEl.value;
        if (appId) {
            autoSaveCommittedRow(appId);
        }
    }
}

function getPaymentModeBadgeStyle(mode) {
    const m = (mode || '').toUpperCase().trim();
    if (m === 'CASH') {
        return 'background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block;';
    } else if (m === 'ONLINE') {
        return 'background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block;';
    } else {
        return 'background: #f3e8ff; color: #6b21a8; border: 1px solid #d8b4fe; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block;';
    }
}

function recordCustomStatus(val) {
    const mainService = document.getElementById('se_main_service')?.value || 'DEFAULT';
    recordCustomStatusForService(mainService, val);
}

function recordCustomStatusForService(serviceName, val) {
    if (!val) return;
    const clean = val.trim().toUpperCase();
    if (!clean) return;

    const key = (serviceName || 'DEFAULT').trim().toUpperCase();
    let storedMap = {};
    try {
        const stored = localStorage.getItem('maha_eseva_service_statuses');
        if (stored) storedMap = JSON.parse(stored);
    } catch(e) {}

    if (!storedMap[key]) storedMap[key] = [];
    if (!storedMap[key].includes(clean)) {
        storedMap[key].push(clean);
        try {
            localStorage.setItem('maha_eseva_service_statuses', JSON.stringify(storedMap));
        } catch(e) {}
    }
    updateStatusDatalistForService(key);
}

function updateStatusDatalistForService(serviceName) {
    const key = (serviceName || 'DEFAULT').trim().toUpperCase();
    const list = getSavedStatusesForService(key);
    const datalist = document.getElementById('status-datalist');
    if (datalist) {
        datalist.innerHTML = list.map(st => `<option value="${escapeHtml(st)}"></option>`).join('');
    }
}

function ensureServiceStatusDatalist(serviceName) {
    const key = (serviceName || 'DEFAULT').trim().toUpperCase();
    const cleanId = 'status-datalist-' + key.replace(/[^A-Z0-9]/g, '_');
    let datalist = document.getElementById(cleanId);
    if (!datalist) {
        datalist = document.createElement('datalist');
        datalist.id = cleanId;
        document.body.appendChild(datalist);
    }
    const list = getSavedStatusesForService(key);
    datalist.innerHTML = list.map(st => `<option value="${escapeHtml(st)}"></option>`).join('');
    return cleanId;
}

function applyStatusInputStyle(el) {
    if (!el) return;
    const val = (el.value || '').trim().toUpperCase();
    el.setAttribute('data-status', val);

    if (val === '') {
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

// Backward compatibility alias
function applyStatusSelectStyle(el) {
    applyStatusInputStyle(el);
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
    document.querySelectorAll('.committed-row .status-select, #active-customer-services-table .status-select').forEach(sel => {
        const curVal = sel.value || sel.dataset.prev || 'PENDING';
        sel.innerHTML = renderStatusOptionsHtml(curVal);
        sel.value = curVal;
        applyStatusInputStyle(sel);
    });
}

function onCommittedStatusSelectChange(selectEl, appId, serviceName) {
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
            recordCustomStatusForService(serviceName, clean);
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
            recordCustomStatus(clean);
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
// REQUIRED DOCUMENTS POPUP MODAL
// ==========================================
let currentModalDocs = [];
let currentSelectedModalService = null;

function openDocsModal(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    const serviceId = document.getElementById('se_service_id')?.value;
    const mainService = document.getElementById('se_main_service')?.value;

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
    showAlert('Service Selected', `${srv.main_service_name} ➔ ${srv.sub_service_name} selected!`);
}

function openDocsModalWithService(srv) {
    currentSelectedModalService = srv;

    const modalTitle = document.getElementById('modal-service-title');
    const modalSubTitle = document.getElementById('modal-sub-service-title');
    const docsContainer = document.getElementById('modal-docs-container');

    const mainName = srv ? (srv.main_service_name || 'Service') : 'Service';
    const subName = srv ? (srv.sub_service_name || '') : '';

    if (modalTitle) modalTitle.innerText = subName ? `${mainName} - ${subName}` : mainName;
    if (modalSubTitle) modalSubTitle.innerText = 'Required Documents Checklist';

    // Parse Required Docs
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
    currentModalDocs.forEach((doc, idx) => {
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
        if (typeof showAlert === 'function') {
            showAlert('Copied to Clipboard', 'Checklist copied! You can now paste and share on WhatsApp.');
        }
    }
}

function autoExpandWorkDetails(el) {
    if (!el) return;
    el.style.height = 'auto';
    el.style.height = Math.min(Math.max(el.scrollHeight, 34), 220) + 'px';
}

function minimizeWorkDetails(el) {
    if (!el) return;
    el.style.height = '34px';
}

function getAppPortalLink(app) {
    if (app.portal_link && app.portal_link.trim() !== '') {
        return app.portal_link.trim();
    }
    const srv = allServices.find(s => s.id == app.service_id || (s.main_service_name === app.service_name && s.sub_service_name === app.sub_service));
    if (srv && (srv.work_portal_link || srv.service_portal_link)) {
        return (srv.work_portal_link || srv.service_portal_link).trim();
    }
    const q = (app.service_name || '') + ' ' + (app.sub_service || '') + ' maharashtra official online portal apply';
    return `https://www.google.com/search?q=${encodeURIComponent(q.trim())}`;
}

function getAppTutorialLink(app) {
    if (app.tutorial_link && app.tutorial_link.trim() !== '') {
        return app.tutorial_link.trim();
    }
    const srv = allServices.find(s => s.id == app.service_id || (s.main_service_name === app.service_name && s.sub_service_name === app.sub_service));
    if (srv && srv.video_instruction_link) {
        return srv.video_instruction_link.trim();
    }
    const q = (app.service_name || '') + ' ' + (app.sub_service || '') + ' form fill up online maharashtra tutorial';
    return `https://www.youtube.com/results?search_query=${encodeURIComponent(q.trim())}`;
}

function applyStatusBadgeStyle(el, statusVal) {
    if (!el) return;
    const val = (statusVal || '').trim().toUpperCase();
    if (val.includes('READY') || val.includes('DONE') || val.includes('APPROVED') || val.includes('DELIVERED') || val.includes('COMPLETED')) {
        el.style.background = '#dcfce7';
        el.style.color = '#166534';
        el.style.border = '1px solid #86efac';
    } else if (val.includes('PEND') || val.includes('REJECT') || val.includes('CANCEL')) {
        el.style.background = '#fee2e2';
        el.style.color = '#dc2626';
        el.style.border = '1px solid #fca5a5';
    } else if (val.includes('PROG') || val.includes('HOLD') || val.includes('WAIT') || val.includes('SUBMIT')) {
        el.style.background = '#fef3c7';
        el.style.color = '#b45309';
        el.style.border = '1px solid #fde68a';
    } else {
        el.style.background = '#f3e8ff';
        el.style.color = '#6b21a8';
        el.style.border = '1px solid #d8b4fe';
    }
}

function toggleEditCommittedRow(appId) {
    const tr = document.getElementById('committed-row-' + appId);
    if (!tr) return;

    const isLocked = tr.classList.contains('locked-row');
    if (isLocked) {
        tr.classList.remove('locked-row');
        tr.classList.add('unlocked-row');
        const btn = document.getElementById('btn-edit-row-' + appId);
        if (btn) {
            btn.className = 'btn-row-action btn-row-done';
            btn.innerHTML = '<i class="fa-solid fa-check"></i>';
            btn.title = 'Save and Lock this service row';
        }
        const rateInput = document.getElementById(`crow_rate_${appId}`);
        if (rateInput) {
            rateInput.focus();
            rateInput.select();
        }
    } else {
        saveAndLockCommittedRow(appId);
    }
}

function saveAndLockCommittedRow(appId) {
    autoSaveCommittedRow(appId);
    const tr = document.getElementById('committed-row-' + appId);
    if (!tr) return;

    tr.classList.remove('unlocked-row');
    tr.classList.add('locked-row');
    const btn = document.getElementById('btn-edit-row-' + appId);
    if (btn) {
        btn.className = 'btn-row-action btn-row-edit';
        btn.innerHTML = '<i class="fa-solid fa-pencil"></i>';
        btn.title = 'Click to edit service details';
    }
    minimizeWorkDetails(document.getElementById(`crow_work_details_${appId}`));
    minimizeWorkDetails(document.getElementById(`crow_payment_remarks_${appId}`));
    updateCommittedRowViewTexts(appId);
}

function updateCommittedRowViewTexts(appId) {
    const app = loadedApplications[appId];
    if (!app) return;

    const subEl = document.getElementById(`crow_view_sub_${appId}`);
    if (subEl) subEl.textContent = app.sub_service || '-';

    const statusEl = document.getElementById(`crow_view_status_${appId}`);
    if (statusEl) {
        statusEl.textContent = app.status || 'PENDING';
        applyStatusBadgeStyle(statusEl, app.status);
    }

    const rateNum = typeof app.rate === 'number' ? app.rate : (parseFloat(app.rate) || 0);
    const rateEl = document.getElementById(`crow_view_rate_${appId}`);
    if (rateEl) rateEl.textContent = '₹ ' + rateNum.toFixed(2);

    const recNum = typeof app.received === 'number' ? app.received : (parseFloat(app.received) || 0);
    const recEl = document.getElementById(`crow_view_rec_${appId}`);
    if (recEl) recEl.textContent = '₹ ' + recNum.toFixed(2);

    const wdEl = document.getElementById(`crow_view_wd_${appId}`);
    if (wdEl) {
        wdEl.textContent = app.work_details || '-';
        wdEl.title = 'Double-click to view, copy or edit details';
    }

    const prEl = document.getElementById(`crow_view_pr_${appId}`);
    if (prEl) {
        prEl.textContent = app.payment_remarks || '-';
        prEl.title = 'Double-click to view, copy or edit details';
    }

    const opEl = document.getElementById(`crow_view_op_${appId}`);
    if (opEl) opEl.textContent = getEmployeeName(app.assigned_employee_id, app.operator) || 'Unassigned';

    const fuEl = document.getElementById(`crow_view_fu_${appId}`);
    if (fuEl) fuEl.textContent = formatDisplayDate(app.follow_up_date);

    const pmEl = document.getElementById(`crow_view_pm_${appId}`);
    if (pmEl) {
        pmEl.textContent = app.payment_mode || 'Cash';
        pmEl.setAttribute('style', getPaymentModeBadgeStyle(app.payment_mode || 'Cash'));
    }
}

function formatDisplayDate(dateStr) {
    if (!dateStr || dateStr === '-') return '-';
    const s = String(dateStr).trim();
    const m = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (m) return `${m[3]}-${m[2]}-${m[1]}`;
    return s;
}

function createCommittedRowElement(app) {
    const tr = document.createElement('tr');
    tr.className = 'committed-row locked-row';
    tr.id = 'committed-row-' + app.id;
    tr.dataset.appId = app.id;
    tr.dataset.main_service = (app.service_name || app.main_service_name || '').trim();
    tr.dataset.sub_service = (app.sub_service || '').trim();
    tr.dataset.status = (app.status || '').trim().toUpperCase();
    tr.dataset.operator = getEmployeeName(app.assigned_employee_id, app.operator);
    tr.dataset.followup_date = (app.follow_up_date || '').trim();
    tr.innerHTML = getCommittedRowInnerHtml(app);

    // Apply colored status combobox styling & auto-expand work details
    setTimeout(() => {
        const input = tr.querySelector(`#crow_status_${app.id}`);
        if (input) applyStatusInputStyle(input);

        const vBadge = tr.querySelector(`#crow_view_status_${app.id}`);
        if (vBadge) applyStatusBadgeStyle(vBadge, app.status);

        const wd = tr.querySelector(`#crow_work_details_${app.id}`);
        if (wd) autoExpandWorkDetails(wd);
    }, 0);

    return tr;
}

function getCommittedRowInnerHtml(app) {
    const rateNum = typeof app.rate === 'number' ? app.rate : (parseFloat(app.rate) || 0);
    const recNum = typeof app.received === 'number' ? app.received : (parseFloat(app.received) || 0);
    const remNum = Math.max(0, rateNum - recNum);
    const remColor = remNum > 0 ? '#dc2626' : '#166534';
    const currentStatus = (app.status || '').toUpperCase();
    const serviceName = (app.main_service_name || app.service_name || 'DEFAULT').trim().toUpperCase();
    const datalistId = ensureServiceStatusDatalist(serviceName);
    const waBtnHtml = IS_SOFTWARE_OWNER ? `
        <button type="button" class="btn-cell-wa" onclick="sendDirectWhatsApp(${app.id}, event)" style="background: #dcfce7; border: 1.5px solid #86efac; color: #16a34a; width: 24px; height: 24px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; flex-shrink: 0;" title="Send WhatsApp Status Update to Citizen">
            <i class="fa-brands fa-whatsapp" style="font-size: 13px;"></i>
        </button>
    ` : '';

    return `
        <td class="font-mono" style="width: 180px; min-width: 180px; max-width: 180px; white-space: nowrap; user-select: text; cursor: default; padding: 6px 10px; box-sizing: border-box;">
            <div style="display: flex; align-items: center; gap: 6px; font-weight: 800; color: #0f172a; font-size: 12.5px; line-height: 1.25; letter-spacing: -0.2px;">
                <input type="checkbox" class="fe-receipt-chk" value="${app.id}" onchange="updateFastEntryCombinedReceiptBtn()"
                       title="Select for Combined Receipt"
                       style="width: 14px; height: 14px; cursor: pointer; accent-color: #16a34a; flex-shrink: 0;">
                <span>${escapeHtml(app.application_number)}</span>
            </div>
            <div style="font-size: 11px; color: #64748b; font-weight: 600; margin-top: 3px; white-space: nowrap;">
                ${escapeHtml(app.formatted_date_time || (app.application_date ? app.application_date : 'Today'))}
            </div>
            ${app.beneficiary_name && (!currentLoadedCustomer || app.beneficiary_name !== currentLoadedCustomer.name) ? `
                <div style="margin-top: 4px;">
                    <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 9.5px; font-weight: 700; padding: 2px 6px; border-radius: 4px; display: inline-flex; align-items: center; gap: 3px; max-width: 165px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="Beneficiary: ${escapeHtml(app.beneficiary_name)} (${escapeHtml(app.beneficiary_relation || 'Family')})">
                        <i class="fa-solid fa-users" style="font-size: 9px; flex-shrink: 0;"></i> <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">For: ${escapeHtml(app.beneficiary_name)}</span>
                    </span>
                </div>
            ` : ''}
        </td>
        <td style="font-weight: 700; color: #0f172a;">
            ${escapeHtml(app.service_name)}
        </td>
        <td style="padding: 4px 6px; min-width: 170px;">
            <div class="crow-view-mode" style="justify-content: space-between; width: 100%;">
                <span class="crow-view-text font-bold" id="crow_view_sub_${app.id}" style="color: #0284c7; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${escapeHtml(app.sub_service || '-')}</span>
                <div style="display: flex; align-items: center; gap: 3px; flex-shrink: 0;">
                    <button type="button" class="btn-doc-eye-small" onclick="openDocsModalForApp(${app.id})" title="View Required Documents">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'sub_service', event)" title="Sub Service Change History">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </button>
                </div>
            </div>
            <div class="crow-edit-mode" style="width: 100%; display: none; align-items: center; gap: 4px;">
                <select id="crow_sub_${app.id}" class="excel-cell-input font-bold" style="flex: 1; height: 28px; font-size: 11.5px; padding: 2px 4px; border: 1.5px solid #0284c7; border-radius: 4px; color: #0369a1; background: #f0f9ff;"
                        onchange="onCommittedSubServiceSelectChange(this, ${app.id})">
                    ${renderCommittedSubServiceOptionsHtml(app)}
                </select>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'sub_service', event)" title="Sub Service Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td style="text-align: center; padding: 4px 6px; white-space: nowrap;">
            <span class="badge" style="background: #f1f5f9; color: #0369a1; border: 1px solid #cbd5e1; font-weight: 700; font-size: 11px; padding: 4px 7px; border-radius: 5px;">
                ⏱️ ${app.expected_days ? app.expected_days + ' Days' : '-'}
            </span>
        </td>
        <td style="padding: 4px 6px;">
            <div class="crow-view-mode">
                <span id="crow_view_rate_${app.id}" class="crow-view-rate">₹ ${rateNum.toFixed(2)}</span>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'rate', event)" title="Rate Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
            <div class="crow-edit-mode">
                <div style="position: relative; display: flex; align-items: center; flex: 1;">
                    <span style="position: absolute; left: 8px; font-weight: 700; color: #64748b; pointer-events: none; font-size: 12px;">₹</span>
                    <input type="number" step="0.01" id="crow_rate_${app.id}" class="excel-cell-input font-mono font-bold"
                           value="${rateNum}"
                           style="padding-left: 20px; font-size: 13.5px;"
                           title="Rate"
                           oninput="calcCommittedRemaining(${app.id})"
                           onchange="autoSaveCommittedRow(${app.id})"
                           onkeydown="handleCommittedKey(event, ${app.id})">
                </div>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'rate', event)" title="Rate Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <div class="crow-view-mode">
                <span id="crow_view_rec_${app.id}" class="crow-view-rate" style="color: #166534;">₹ ${recNum.toFixed(2)}</span>
            </div>
            <div class="crow-edit-mode" style="position: relative; display: flex; align-items: center;">
                <span style="position: absolute; left: 8px; font-weight: 700; color: #166534; pointer-events: none; font-size: 12px;">₹</span>
                <input type="number" step="0.01" id="crow_received_${app.id}" class="excel-cell-input font-mono font-bold"
                       value="${recNum}"
                       style="padding-left: 20px; font-size: 13.5px; color: #166534;"
                       title="Received amount"
                       oninput="calcCommittedRemaining(${app.id})"
                       onchange="autoSaveCommittedRow(${app.id})"
                       onkeydown="handleCommittedKey(event, ${app.id})">
            </div>
        </td>
        <td class="font-mono font-bold" style="padding: 8px 10px; white-space: nowrap;">
            <span id="crow_rem_${app.id}" style="color: ${remColor}; font-size: 13.5px;">
                ₹ ${remNum.toFixed(2)}
            </span>
        </td>
        <td style="padding: 4px 6px; text-align: center;">
            <div class="crow-view-mode">
                <span id="crow_view_pm_${app.id}" class="badge" style="${getPaymentModeBadgeStyle(app.payment_mode || 'Cash')}">
                    ${escapeHtml(app.payment_mode || 'Cash')}
                </span>
            </div>
            <div class="crow-edit-mode" style="display: none;">
                <select id="crow_payment_mode_${app.id}" class="excel-select font-bold"
                        style="width: 100%; height: 28px; font-size: 11.5px; font-weight: 700; color: #4338ca; padding: 2px 4px; border: 1.5px solid #cbd5e1; border-radius: 4px;"
                        onchange="onPaymentModeSelectChange(this, ${app.id})">
                    ${getPaymentModeOptionsHtml(app.payment_mode || 'Cash')}
                </select>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <div class="crow-view-mode">
                <div id="crow_view_wd_${app.id}" class="crow-view-notes" title="Double-click to view, copy or edit details">${escapeHtml(app.work_details || '-')}</div>
            </div>
            <div class="crow-edit-mode">
                <textarea id="crow_work_details_${app.id}" class="excel-work-details"
                          placeholder="Work details / citizen notes..."
                          rows="1"
                          oninput="autoExpandWorkDetails(this)"
                          onfocus="autoExpandWorkDetails(this)"
                          onblur="minimizeWorkDetails(this)"
                          onchange="autoSaveCommittedRow(${app.id})"
                          onkeydown="handleCommittedKey(event, ${app.id})">${escapeHtml(app.work_details || '')}</textarea>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <div class="crow-view-mode">
                <div id="crow_view_pr_${app.id}" class="crow-view-notes" title="Double-click to view, copy or edit details">${escapeHtml(app.payment_remarks || '-')}</div>
            </div>
            <div class="crow-edit-mode">
                <textarea id="crow_payment_remarks_${app.id}" class="excel-work-details"
                          placeholder="Pending remark / notes..."
                          rows="1"
                          oninput="autoExpandWorkDetails(this)"
                          onfocus="autoExpandWorkDetails(this)"
                          onblur="minimizeWorkDetails(this)"
                          onchange="autoSaveCommittedRow(${app.id})"
                          onkeydown="handleCommittedKey(event, ${app.id})">${escapeHtml(app.payment_remarks || '')}</textarea>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <div class="crow-view-mode">
                <span id="crow_view_op_${app.id}" class="crow-view-text font-bold" style="font-size: 12px; color: #475569;">${escapeHtml(getEmployeeName(app.assigned_employee_id, app.operator) || 'Unassigned')}</span>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'assigned_employee_id', event)" title="Operator Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
            <div class="crow-edit-mode">
                <select id="crow_operator_${app.id}" class="excel-operator-select" style="flex: 1;"
                        title="Click to assign operator"
                        onchange="autoSaveCommittedRow(${app.id})">
                    ${getEmployeeOptionsHtml(app.assigned_employee_id, app.service_id, app.main_service_name || app.service_name)}
                </select>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'assigned_employee_id', event)" title="Operator Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <td style="padding: 4px 6px;">
            <div class="crow-view-mode">
                <span id="crow_view_fu_${app.id}" class="crow-view-text font-mono" style="font-size: 12px;">${escapeHtml(formatDisplayDate(app.follow_up_date))}</span>
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'follow_up_date', event)" title="Follow-Up Date Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
            <div class="crow-edit-mode">
                <input type="date" id="crow_followup_${app.id}" class="excel-date-input" style="flex: 1;"
                       value="${escapeHtml(app.follow_up_date || '')}"
                       title="Expected Follow-up Date"
                       onchange="autoSaveCommittedRow(${app.id})"
                       onblur="autoSaveCommittedRow(${app.id})">
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'follow_up_date', event)" title="Follow-Up Date Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <!-- 10. STATUS (Sticky Right, Left of Actions) -->
        <td class="sticky-col-status" style="padding: 4px 6px; width: 155px; min-width: 155px; max-width: 155px;">
            <div class="crow-view-mode" style="display: flex; align-items: center; justify-content: space-between; gap: 4px;">
                <span id="crow_view_status_${app.id}" class="crow-view-badge" style="flex: 1; text-align: center;">${escapeHtml(currentStatus || 'PENDING')}</span>
                ${waBtnHtml}
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'work_status', event)" title="Status Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
            <div class="crow-edit-mode" style="display: none; align-items: center; gap: 4px;">
                <select id="crow_status_${app.id}" class="excel-status-input font-bold status-select" style="flex: 1; height: 28px; font-size: 11px; padding: 2px 4px;"
                        data-prev="${escapeHtml(currentStatus)}"
                        onchange="onCommittedStatusSelectChange(this, ${app.id}, '${escapeHtml(serviceName)}')">
                    ${renderStatusOptionsHtml(currentStatus, serviceName)}
                </select>
                ${waBtnHtml}
                <button type="button" class="btn-cell-history" onclick="openFieldHistory(${app.id}, 'work_status', event)" title="Status Change History">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </button>
            </div>
        </td>
        <!-- Actions & Quick Links (Sticky Right, Far Edge) -->
        <td class="sticky-col-actions" style="text-align: center; white-space: nowrap; padding: 4px 6px; width: 260px; min-width: 260px; max-width: 260px;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 3.5px; flex-wrap: nowrap;">
                <button type="button" id="btn-edit-row-${app.id}" class="btn-row-action btn-row-edit" onclick="toggleEditCommittedRow(${app.id})" title="Click to edit service details">
                    <i class="fa-solid fa-pencil"></i>
                </button>
                <a href="${getAppPortalLink(app)}" target="_blank" class="btn-row-action btn-row-apply" title="Apply Now on Official Portal">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
                <a href="${getAppTutorialLink(app)}" target="_blank" class="btn-row-action btn-row-tutorial" title="Watch Tutorial Video">
                    <i class="fa-solid fa-video"></i>
                </a>
                <button type="button" class="btn-row-action btn-row-receipt" onclick="openQuickReceiptModal(${app.id})"
                   title="View & Print Citizen Receipt (पावती)">
                    <i class="fa-solid fa-receipt"></i>
                </button>
                ${CAN_DELETE_SERVICES ? `
                <button type="button" class="btn-row-action btn-row-delete" onclick="deleteCommittedRow(${app.id})"
                   title="Delete Service Application">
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

function openQuickReceiptModal(appId) {
    const app = (window.loadedApplications && window.loadedApplications[appId]) || (window.committedApplications && window.committedApplications.find(a => a.id == appId));
    if (app && window.showReceiptModal) {
        window.showReceiptModal(app);
    } else {
        window.open(`/applications/${appId}/receipt`, '_blank');
    }
}

function toggleAllFastEntryReceiptChecks(checked) {
    document.querySelectorAll('.fe-receipt-chk').forEach(chk => {
        const row = chk.closest('tr');
        if (!row || row.style.display !== 'none') {
            chk.checked = checked;
        }
    });
    updateFastEntryCombinedReceiptBtn();
}

function updateFastEntryCombinedReceiptBtn() {
    const checked = document.querySelectorAll('.fe-receipt-chk:checked');
    const btn = document.getElementById('fe-btn-combined-receipt');
    const cnt = document.getElementById('fe-combined-receipt-count');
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

function openFastEntryCombinedReceipt() {
    const ids = Array.from(document.querySelectorAll('.fe-receipt-chk:checked')).map(c => c.value);
    const apps = ids.map(id => (typeof loadedApplications !== 'undefined' && loadedApplications[id]) || (window.committedApplications && window.committedApplications.find(a => a.id == id))).filter(Boolean);
    if (window.openCombinedReceiptModal && currentLoadedCustomer) {
        window.openCombinedReceiptModal({
            name: currentLoadedCustomer.name || 'Customer',
            code: currentLoadedCustomer.customer_code || '-',
            mobile: currentLoadedCustomer.mobile || ''
        }, apps);
    }
}

function deleteCommittedRow(appId) {
    if (!CAN_DELETE_SERVICES) {
        showAlert('Unauthorized', 'You do not have permission to delete service applications.');
        return;
    }

    const app = (window.loadedApplications && window.loadedApplications[appId]) || (window.committedApplications && window.committedApplications.find(a => a.id == appId));
    const appNum = app ? (app.application_number || `ID #${appId}`) : `ID #${appId}`;
    const sName = app ? (app.service_name || 'Service') : 'Service';

    if (!confirm(`Are you sure you want to delete this service application?\n\nApplication: ${appNum} (${sName})\n\nThis will permanently remove this service entry and its associated records. This action cannot be undone.`)) {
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
            // Remove DOM row
            const row = document.getElementById(`committed-row-${appId}`);
            if (row) row.remove();

            // Update in-memory lists
            if (window.loadedApplications && window.loadedApplications[appId]) {
                delete window.loadedApplications[appId];
            }
            if (window.committedApplications) {
                window.committedApplications = window.committedApplications.filter(a => a.id != appId);
            }
            if (window.currentCustomerAllApplications) {
                window.currentCustomerAllApplications = window.currentCustomerAllApplications.filter(a => a.id != appId);
            }

            // Update right card metrics
            if (res.customer) {
                const sCountEl = document.getElementById('cd-services-count');
                if (sCountEl) sCountEl.innerText = `${res.customer.total_services} Services`;

                const outEl = document.getElementById('cd-outstanding');
                if (outEl) {
                    const outVal = parseFloat(res.customer.total_outstanding) || 0;
                    outEl.innerText = `₹ ${outVal.toFixed(2)}`;
                    outEl.style.color = outVal > 0 ? '#dc2626' : '#166534';
                }

                if (currentLoadedCustomer) {
                    currentLoadedCustomer.total_services = res.customer.total_services;
                    currentLoadedCustomer.total_outstanding = res.customer.total_outstanding;
                }
            }

            // Re-render family members pills to update counts
            if (currentLoadedCustomer && currentLoadedCustomer.family_members) {
                renderFamilyMembers(currentLoadedCustomer.family_members);
            }

            showAlert('Service Deleted', res.message || 'Service application deleted successfully.');
        } else {
            alert(res.message || 'Failed to delete service application.');
        }
    })
    .catch(err => {
        alert('Server error while deleting service application.');
    });
}

function handleCommittedKey(e, appId) {
    if (e.key === 'Enter') {
        if (e.target.tagName === 'TEXTAREA') {
            if (e.ctrlKey) {
                e.preventDefault();
                saveAndLockCommittedRow(appId);
            }
            // Allow normal Enter / Shift+Enter for newlines inside textarea
            return;
        }
        e.preventDefault();
        e.target.blur(); // Triggers onchange to auto-save immediately
    } else if (e.key === 'Escape') {
        saveAndLockCommittedRow(appId);
    }
}

function calcCommittedRemaining(appId) {
    const rateEl = document.getElementById(`crow_rate_${appId}`);
    const recEl = document.getElementById(`crow_received_${appId}`);
    const remEl = document.getElementById(`crow_rem_${appId}`);

    if (!rateEl || !remEl) return;

    const rate = parseFloat(rateEl.value) || 0;
    const rec = parseFloat(recEl ? recEl.value : 0) || 0;
    const rem = Math.max(0, rate - rec);

    remEl.innerText = `₹ ${rem.toFixed(2)}`;
    remEl.style.color = rem > 0 ? '#dc2626' : '#166534';
}

function renderCommittedSubServiceOptionsHtml(app) {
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

function onCommittedSubServiceSelectChange(selectEl, appId) {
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

    // 5. Update operator select options for this new service
    const opSelect = document.getElementById(`crow_operator_${appId}`);
    if (opSelect) {
        const curOp = opSelect.value;
        const app = (window.loadedApplications && window.loadedApplications[appId]) ? window.loadedApplications[appId] : null;
        const mainServiceName = app ? (app.main_service_name || app.service_name) : null;
        opSelect.innerHTML = getEmployeeOptionsHtml(curOp, newServiceId, mainServiceName);
    }

    // 6. Trigger auto-save to persist immediately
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
    const paymentModeSelect = document.getElementById(`crow_payment_mode_${appId}`);
    const paymentMode = paymentModeSelect ? paymentModeSelect.value : null;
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
    .then(async response => {
        if (response.status === 401) {
            alert('तुमचे लॉगिन सेशन संपले आहे (Session Expired). कृपया पुन्हा लॉगिन करा.');
            window.location.href = '{{ route("login") }}';
            return null;
        }
        if (response.status === 419) {
            window.location.reload();
            return null;
        }
        return await response.json();
    })
    .then(res => {
        if (!res) return;
        if (res.success) {
            const d = res.data;
            if (loadedApplications[appId]) {
                loadedApplications[appId] = {
                    ...loadedApplications[appId],
                    service_id: d.service_id,
                    service_name: d.service_name || d.main_service_name,
                    rate: d.rate.replace(/,/g, ''),
                    received: d.received.replace(/,/g, ''),
                    remaining: d.remaining.replace(/,/g, ''),
                    status: d.status,
                    operator: d.operator,
                    sub_service: d.sub_service,
                    expected_days: d.expected_days,
                    work_details: d.work_details,
                    payment_remarks: d.payment_remarks,
                    payment_mode: d.payment_mode || paymentMode || 'Cash',
                    follow_up_date: d.follow_up_date,
                    assigned_employee_id: d.assigned_employee_id
                };
            }

            if (d.payment_mode) {
                recordCustomPaymentMode(d.payment_mode);
                const viewPm = document.getElementById(`crow_view_pm_${appId}`);
                if (viewPm) {
                    viewPm.textContent = d.payment_mode;
                    viewPm.setAttribute('style', getPaymentModeBadgeStyle(d.payment_mode));
                }
            }

            const viewSub = document.getElementById(`crow_view_sub_${appId}`);
            if (viewSub && d.sub_service) {
                viewSub.textContent = d.sub_service;
            }

            // Recalculate remaining display
            calcCommittedRemaining(appId);

            // Update status styling and record status
            if (statusInput) {
                recordCustomStatus(statusInput.value);
                applyStatusInputStyle(statusInput);
            }

            // Row flash animation
            const tr = document.getElementById('committed-row-' + appId);
            if (tr) {
                tr.style.transition = 'background-color 0.3s ease';
                tr.style.backgroundColor = '#f0fdf4';
                setTimeout(() => {
                    tr.style.backgroundColor = '';
                }, 1000);
            }

            // Show subtle saved badge
            const indicator = document.getElementById(`saved-indicator-${appId}`);
            if (indicator) {
                indicator.style.display = 'inline-flex';
                setTimeout(() => {
                    indicator.style.display = 'none';
                }, 1500);
            }

            // Update customer outstanding on right card
            if (currentLoadedCustomer && d.customer_total_outstanding !== undefined) {
                currentLoadedCustomer.total_outstanding = d.customer_total_outstanding;
                const outEl = document.getElementById('cd-outstanding');
                if (outEl) {
                    outEl.innerText = `₹ ${parseFloat(currentLoadedCustomer.total_outstanding).toFixed(2)}`;
                    outEl.style.color = currentLoadedCustomer.total_outstanding > 0 ? '#dc2626' : '#166534';
                }
            }
        } else {
            alert('Error: ' + (res.message || 'Failed to update service row.'));
        }
    })
    .catch(() => {
        // Network error handling
    });
}

// ==========================================
// 6. ACTIVE ROW SERVICE SELECTION
// ==========================================
function onMainServiceChange(mainName) {
    const subSelect = document.getElementById('se_sub_service_select');
    subSelect.innerHTML = '<option value="">-- Choose Sub Service --</option>';

    // Update status datalist specifically for this main service!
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

    // Show Eye Icon Button for Required Documents Popup
    const eyeBtn = document.getElementById('btn-view-service-docs');
    if (eyeBtn) eyeBtn.style.display = 'inline-flex';

    document.getElementById('se_service_id').value = srv.id;
    document.getElementById('se_sub_service').value = srv.sub_service_name;

    // Filter Operator dropdown to only operators allowed for this service!
    updateActiveRowOperatorOptions(srv.id, srv.main_service_name);

    const price = parseFloat(srv.price) || 0;
    document.getElementById('se_rate').value = price;
    document.getElementById('se_received').value = 0;
    calculateRemaining();

    const days = parseInt(srv.expected_processing_days) || 7;
    const expBadge = document.getElementById('se_expected_days_badge');
    if (expBadge) {
        expBadge.innerText = days + ' Days';
    }

    const docs = Array.isArray(srv.required_documents_json) ? srv.required_documents_json.join(', ') : '';
    document.getElementById('se_docs_list').value = docs;

    // By default Follow-up Date is always Today's Date
    document.getElementById('se_followup').value = getTodayIsoDate();

    // Update Row-level Apply Now & Watch Tutorial buttons
    const rowBtnApply = document.getElementById('row-btn-apply');
    const rowBtnTutorial = document.getElementById('row-btn-tutorial');

    const workUrl = srv.work_portal_link || srv.service_portal_link;
    const tutorialUrl = srv.video_instruction_link;

    if (rowBtnApply) {
        if (workUrl && workUrl.trim() !== '') {
            rowBtnApply.href = workUrl.trim();
        } else {
            rowBtnApply.href = `https://www.google.com/search?q=${encodeURIComponent(srv.main_service_name + ' ' + (srv.sub_service_name || '') + ' maharashtra official online portal apply')}`;
        }
        rowBtnApply.style.display = 'inline-flex';
    }

    if (rowBtnTutorial) {
        if (tutorialUrl && tutorialUrl.trim() !== '') {
            rowBtnTutorial.href = tutorialUrl.trim();
        } else {
            rowBtnTutorial.href = `https://www.youtube.com/results?search_query=${encodeURIComponent(srv.main_service_name + ' ' + (srv.sub_service_name || '') + ' form fill up online maharashtra tutorial')}`;
        }
        rowBtnTutorial.style.display = 'inline-flex';
    }

    // Auto-focus on Received amount so user can hit Enter or adjust!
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
    if (expBadge) {
        expBadge.innerText = '-';
    }

    const rowBtnApply = document.getElementById('row-btn-apply');
    if (rowBtnApply) rowBtnApply.style.display = 'none';

    const rowBtnTutorial = document.getElementById('row-btn-tutorial');
    if (rowBtnTutorial) rowBtnTutorial.style.display = 'none';

    document.getElementById('se_service_id').value = '';
    document.getElementById('se_sub_service').value = '';
    document.getElementById('se_rate').value = '';
    document.getElementById('se_received').value = '';
    document.getElementById('se_remaining').value = '';
    renderActivePaymentModeOptions('Pending');
    document.getElementById('se_work_details').value = '';
    document.getElementById('se_work_details').style.height = '34px';
    document.getElementById('se_payment_remarks').value = '';
    document.getElementById('se_payment_remarks').style.height = '34px';
    document.getElementById('se_docs_list').value = '';
    document.getElementById('se_followup').value = getTodayIsoDate();
    updateActiveRowOperatorOptions(null, null);
}

function copyDocsToActiveRow() {
    const docsText = document.getElementById('ob-docs-text').innerText;
    if (docsText) {
        const detailsInput = document.getElementById('se_work_details');
        detailsInput.value = docsText;
        autoExpandWorkDetails(detailsInput);
        showAlert('Docs Copied', 'Documents checklist added to service work details.');
    }
}

// Enter Key handler inside row cells
function handleRowKeyDown(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        saveActiveServiceRow();
    }
}

// ==========================================
// 7. SAVE ACTIVE ROW & CONTINUOUS EXCEL ENTRY
// ==========================================
function saveActiveServiceRow() {
    const custId = document.getElementById('se_customer_id').value;
    if (!custId) {
        alert('Please enter customer name & mobile number on the left and click Go first!');
        document.getElementById('fe_mobile').focus();
        return;
    }

    if (isCustomerEditing) {
        alert('कृपया आधी Customer Details मधील Save बटणावर क्लिक करून ग्राहकाची माहिती जतन करा!');
        document.getElementById('btn-customer-save')?.focus();
        return;
    }

    if (isCustomerProfileIncomplete(currentLoadedCustomer)) {
        alert('आधी ग्राहकाचे Name, Gender आणि Occupation भरून Save करा, त्यानंतरच सेवा देता येईल!');
        enableCustomerEditMode();
        const nameInp = document.getElementById('cd-inline-name');
        if (nameInp && /^citizen\s+\d+$/i.test((nameInp.value || '').trim())) {
            nameInp.value = '';
        }
        if (nameInp && !nameInp.value.trim()) {
            nameInp.focus();
        } else if (!(document.getElementById('cd-inline-occ')?.value || '').trim()) {
            document.getElementById('cd-inline-occ')?.focus();
        }
        return;
    }

    const serviceId = document.getElementById('se_service_id').value;
    if (!serviceId) {
        alert('Please choose Main Service and Sub Service!');
        document.getElementById('se_main_service').focus();
        return;
    }

    const rate = document.getElementById('se_rate').value;
    if (!rate || parseFloat(rate) < 0) {
        alert('Please enter a valid rate!');
        document.getElementById('se_rate').focus();
        return;
    }

    const saveBtns = document.querySelectorAll('.btn-save-excel-row');
    saveBtns.forEach(b => {
        b.disabled = true;
        b.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
    });

    const payload = {
        _token: '{{ csrf_token() }}',
        customer_id: custId,
        family_member_id: window.activeBeneficiaryMemberId || null,
        service_id: serviceId,
        sub_service: document.getElementById('se_sub_service').value.trim() || null,
        rate: rate,
        received: document.getElementById('se_received').value || 0,
        payment_mode: document.getElementById('se_payment_mode') ? document.getElementById('se_payment_mode').value : 'Pending',
        work_details: document.getElementById('se_work_details').value.trim() || null,
        payment_remarks: document.getElementById('se_payment_remarks').value.trim() || null,
        documents_list: document.getElementById('se_docs_list').value.trim() || null,
        follow_up_date: document.getElementById('se_followup').value || null,
        work_status: (document.getElementById('se_status').value || 'IN_PROGRESS').trim().toUpperCase(),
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
    .then(async response => {
        saveBtns.forEach(b => {
            b.disabled = false;
            b.innerHTML = '<i class="fa-solid fa-check"></i> Save (Enter)';
        });

        if (response.status === 401) {
            alert('तुमचे लॉगिन सेशन संपले आहे (Session Expired). कृपया पुन्हा लॉगिन (Login) करा.');
            window.location.href = '{{ route("login") }}';
            return null;
        }
        if (response.status === 419) {
            alert('पेज किंवा टोकन एक्सपायर झाले आहे. कृपया पेज रीफ्रेश करा (Refresh).');
            window.location.reload();
            return null;
        }
        return await response.json();
    })
    .then(res => {
        if (!res) return;

        if (res.success) {
            const d = res.data;
            const tbody = document.getElementById('services-tbody');
            const activeRow = document.getElementById('active-service-row');

            // Record custom status to datalist & local storage
            recordCustomStatus(payload.work_status);
            if (payload.payment_mode) {
                recordCustomPaymentMode(payload.payment_mode);
            }

            // 1. If backend returned the full applications array, render all committed services!
            if (res.applications && Array.isArray(res.applications)) {
                renderCommittedServices(res.applications);
                const newRow = document.getElementById('committed-row-' + d.id);
                if (newRow) {
                    newRow.classList.add('newly-saved-row-pulse');
                    setTimeout(() => newRow.classList.remove('newly-saved-row-pulse'), 2500);
                }
            } else {
                // Fallback: create single committed row and place right after activeRow
                const newApp = {
                    id: d.id,
                    application_number: d.application_number,
                    service_id: serviceId,
                    service_name: d.service_name,
                    sub_service: d.sub_service,
                    application_date: d.application_date || 'Today',
                    rate: typeof d.rate === 'string' ? d.rate.replace(/,/g, '') : d.rate,
                    received: typeof d.received === 'string' ? d.received.replace(/,/g, '') : d.received,
                    remaining: typeof d.remaining === 'string' ? d.remaining.replace(/,/g, '') : d.remaining,
                    payment_mode: d.payment_mode || payload.payment_mode || 'Cash',
                    status: payload.work_status || 'READY',
                    expected_days: d.expected_days || 7,
                    main_service_name: d.main_service_name || d.service_name,
                    work_details: d.work_details || payload.work_details || '',
                    payment_remarks: d.payment_remarks || payload.payment_remarks || '',
                    follow_up_date: d.follow_up_date || payload.follow_up_date || '',
                    portal_link: d.portal_link,
                    tutorial_link: d.tutorial_link,
                    assigned_employee_id: payload.assigned_employee_id,
                    operator: d.operator,
                    family_member_id: d.family_member_id || window.activeBeneficiaryMemberId || null,
                    beneficiary_name: d.beneficiary_name || (currentLoadedCustomer ? currentLoadedCustomer.name : ''),
                    beneficiary_relation: d.beneficiary_relation || 'Head (Self)',
                    show_url: d.show_url || '#'
                };
                loadedApplications[d.id] = newApp;
                const committedRow = createCommittedRowElement(newApp);
                activeRow.after(committedRow);
                committedRow.classList.add('newly-saved-row-pulse');
                setTimeout(() => committedRow.classList.remove('newly-saved-row-pulse'), 2500);
            }

            if (window.fastEntryFilter) {
                window.fastEntryFilter.refresh();
            }

            // 2. Update Customer Summary Badges in Real-time
            if (currentLoadedCustomer) {
                currentLoadedCustomer.total_services = d.total_services !== undefined ? d.total_services : (currentLoadedCustomer.total_services || 0) + 1;
                document.getElementById('cd-services-count').innerText = `${currentLoadedCustomer.total_services} Services`;
                document.getElementById('services-badge').innerText = `${tbody.querySelectorAll('tr.committed-row').length} Services`;

                if (d.customer_total_outstanding !== undefined) {
                    currentLoadedCustomer.total_outstanding = d.customer_total_outstanding;
                } else {
                    const remNum = parseFloat(String(d.remaining).replace(/[^0-9.]/g, '')) || 0;
                    currentLoadedCustomer.total_outstanding = (currentLoadedCustomer.total_outstanding || 0) + remNum;
                }
                const outEl = document.getElementById('cd-outstanding');
                if (outEl) {
                    outEl.innerText = `₹ ${parseFloat(currentLoadedCustomer.total_outstanding).toFixed(2)}`;
                    outEl.style.color = currentLoadedCustomer.total_outstanding > 0 ? '#dc2626' : '#166534';
                }
            }

            showAlert('Service Recorded!', `${d.service_name} successfully saved. Next row is ready!`);

            // 3. Reset Active Row & Keep Ready for Next Service (Excel Feel!)
            document.getElementById('se_main_service').value = '';
            const subSel = document.getElementById('se_sub_service_select');
            subSel.innerHTML = '<option value="">-- Choose Sub Service --</option>';
            subSel.disabled = true;
            resetActiveRowFields();

            const stInput = document.getElementById('se_status');
            if (stInput) {
                stInput.value = '';
                applyStatusInputStyle(stInput);
            }

            // Auto-focus back on Main Service for next entry
            document.getElementById('se_main_service').focus();
        } else {
            alert('Error: ' + res.message);
        }
    })
    .catch(() => {
        saveBtns.forEach(b => {
            b.disabled = false;
            b.innerHTML = '<i class="fa-solid fa-check"></i> Save (Enter)';
        });
        alert('Network error while recording service.');
    });
}

// ==========================================
// 8. RESET ENTIRE DESK
// ==========================================
function resetEntireDesk() {
    currentLoadedCustomer = null;
    lockCustomerFields();

    // Reset Left Form
    const feNameEl = document.getElementById('fe_name');
    if (feNameEl) feNameEl.value = '';
    const feMobEl = document.getElementById('fe_mobile');
    if (feMobEl) feMobEl.value = '';

    // Reset Right Card & Hide Bottom Services Card
    const grid = document.getElementById('pocket-top-grid');
    if (grid) grid.classList.remove('has-customer');

    const rightCard = document.getElementById('right-customer-card');
    if (rightCard) rightCard.style.display = 'none';
    const emptyState = document.getElementById('cust-empty-state');
    if (emptyState) emptyState.style.display = 'block';
    const loadedState = document.getElementById('cust-loaded-state');
    if (loadedState) loadedState.style.display = 'none';

    const bottomCard = document.getElementById('bottom-services-card');
    if (bottomCard) bottomCard.style.display = 'none';

    document.getElementById('current_cust_id').value = '';
    document.getElementById('cd-status-badge').className = 'pocket-badge-neutral';
    document.getElementById('cd-status-badge').innerText = 'No Customer Selected';
    updateBlacklistUI(null);

    // Reset Family Members
    window.activeFamilyFilter = 'ALL';
    window.activeBeneficiaryMemberId = null;
    currentCustomerAllApplications = [];
    const fmPills = document.getElementById('family-members-pills');
    if (fmPills) fmPills.innerHTML = '';
    const fmTag = document.getElementById('se-active-beneficiary-tag');
    if (fmTag) fmTag.innerHTML = '';
    const fmCount = document.getElementById('family-members-count-badge');
    if (fmCount) fmCount.textContent = '1 (Self)';

    // Remove committed rows from Unified Table
    const tbody = document.getElementById('services-tbody');
    tbody.querySelectorAll('tr.committed-row').forEach(r => r.remove());
    document.getElementById('member-empty-services-row')?.remove();
    document.getElementById('services-badge').innerText = '0 Services';

    // Reset active row
    document.getElementById('se_customer_id').value = '';
    document.getElementById('se_main_service').value = '';
    const subSelect = document.getElementById('se_sub_service_select');
    subSelect.innerHTML = '<option value="">-- Choose Sub Service --</option>';
    subSelect.disabled = true;
    resetActiveRowFields();

    const seStatus = document.getElementById('se_status');
    if (seStatus) {
        seStatus.value = '';
        applyStatusInputStyle(seStatus);
    }

    document.getElementById('fe_mobile')?.focus();
}

function showAlert(title, desc) {
    const alertBox = document.getElementById('save-alert');
    document.getElementById('alert-title').innerText = title;
    document.getElementById('alert-desc').innerText = desc;
    alertBox.style.display = 'flex';
}

// Click anywhere on cell to focus its input/select (only when row is unlocked/editing)
document.addEventListener('click', function(e) {
    const row = e.target.closest('tr.committed-row.unlocked-row');
    if (!row) return;
    const td = e.target.closest('td');
    if (td && e.target === td) {
        const input = td.querySelector('.excel-cell-input, .excel-status-input, .excel-operator-select, .excel-work-details');
        if (input) {
            input.focus();
            if (input.select && typeof input.select === 'function') {
                input.select();
            }
        }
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

    // Automatically highlight the content so the user can immediately press Ctrl+C or right click copy!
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

    // 1. If it's the active top row entry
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
    if (window.committedApplications) {
        const item = window.committedApplications.find(a => a.id == appId);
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
    // 1. Check committed rows
    const row = e.target.closest('tr.committed-row');
    if (row) {
        if (e.target.closest('button, a, select')) return;

        const appId = row.dataset.appId || row.id.replace('committed-row-', '');
        if (!appId) return;
        const app = (window.loadedApplications && window.loadedApplications[appId]) || (window.committedApplications && window.committedApplications.find(a => a.id == appId));

        const srvName = (app ? (app.main_service_name || app.service_name || '') + (app.sub_service ? ' ➔ ' + app.sub_service : '') : 'Service Details');

        const td = e.target.closest('td');
        if (e.target.closest('#crow_view_wd_' + appId) || (td && td.querySelector(`#crow_work_details_${appId}`))) {
            const text = app?.work_details || document.getElementById(`crow_work_details_${appId}`)?.value || '';
            openQuickNotesModal('Work Details (कामाचा तपशील)', srvName, text, true, appId, 'work_details');
        } else if (e.target.closest('#crow_view_pr_' + appId) || (td && td.querySelector(`#crow_payment_remarks_${appId}`))) {
            const text = app?.payment_remarks || document.getElementById(`crow_payment_remarks_${appId}`)?.value || '';
            openQuickNotesModal('Pending Remark / Notes', srvName, text, false, appId, 'payment_remarks');
        }
        return;
    }

    // 2. Check active top row
    const activeRow = e.target.closest('#active-service-row');
    if (activeRow) {
        if (e.target.closest('button, a, select')) return;
        const td = e.target.closest('td');
        if (e.target.closest('#se_work_details') || (td && td.querySelector('#se_work_details'))) {
            const text = document.getElementById('se_work_details')?.value || '';
            openQuickNotesModal('Work Details (कामाचा तपशील)', 'New Service Entry', text, true, 'ACTIVE_ROW', 'work_details');
        } else if (e.target.closest('#se_payment_remarks') || (td && td.querySelector('#se_payment_remarks'))) {
            const text = document.getElementById('se_payment_remarks')?.value || '';
            openQuickNotesModal('Pending Remark / Notes', 'New Service Entry', text, false, 'ACTIVE_ROW', 'payment_remarks');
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

// Close modal or lock editing row on Escape key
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
        const activeEditingRow = document.querySelector('tr.committed-row.unlocked-row');
        if (activeEditingRow) {
            const appId = activeEditingRow.dataset.appId || activeEditingRow.id.replace('committed-row-', '');
            if (appId && typeof saveAndLockCommittedRow === 'function') {
                saveAndLockCommittedRow(appId);
            }
        }
    }
});

// Initialize Status Datalist & Excel Table Column Filter on boot
document.addEventListener('DOMContentLoaded', function() {
    initCustomStatuses();

    // Ensure Follow-up date is defaulted to today on load
    const feInitFu = document.getElementById('se_followup');
    if (feInitFu && !feInitFu.value) {
        feInitFu.value = getTodayIsoDate();
    }

    renderActivePaymentModeOptions('Pending');

    // Auto-detect mobile query parameter from URL (e.g. if page was reloaded or linked)
    const urlParams = new URLSearchParams(window.location.search);
    const urlMobile = urlParams.get('mobile');
    const urlName = urlParams.get('customer_name');
    const urlServiceId = urlParams.get('service_id');
    if (urlMobile && urlMobile.replace(/[^0-9]/g, '').length === 10) {
        const cleanMob = urlMobile.replace(/[^0-9]/g, '');
        const mobInput = document.getElementById('fe_mobile');
        if (mobInput) mobInput.value = cleanMob;
        if (urlName && document.getElementById('fe_name')) {
            document.getElementById('fe_name').value = urlName;
        }
        window.history.replaceState({}, document.title, window.location.pathname);
        setTimeout(() => { 
            executeQuickGo(null); 
            if (urlServiceId) {
                setTimeout(() => {
                    const srv = (typeof allServices !== 'undefined' ? allServices : []).find(s => String(s.id) === String(urlServiceId));
                    if (srv) {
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
                            }, 150);
                        }
                    }
                }, 650);
            }
        }, 150);
    }

    if (window.ExcelTableFilter) {
        window.fastEntryFilter = new ExcelTableFilter({
            table: '#fast-entry-table',
            rowSelector: 'tbody tr.committed-row',
            ignoreRowSelector: '#active-service-row',
            clearBtnContainer: '#fast-entry-filter-toolbar',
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

// ========================================================
// Dropdown Services Catalog & Particular Viewer with Eye Icon
// ========================================================
let currentCatalogSelectedService = null;

function onCatalogMainSelectChange(mainName) {
    const subSel = document.getElementById('catalog_sub_service_select');
    if (!subSel) return;

    subSel.innerHTML = '<option value="">-- Choose Sub Service --</option>';
    currentCatalogSelectedService = null;

    if (!mainName) {
        subSel.disabled = true;
        subSel.style.background = '#f1f5f9';
        subSel.style.borderColor = '#cbd5e1';
        subSel.style.color = '#64748b';
        subSel.style.cursor = 'not-allowed';
        renderCatalogParticularView(null);
        return;
    }

    const matched = allServices.filter(s => s.main_service_name === mainName);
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

    // If there is only 1 sub-service under this main service, auto-select it!
    if (matched.length === 1) {
        subSel.value = matched[0].id;
        onCatalogSubSelectChange(matched[0].id);
    } else {
        renderCatalogParticularView(null);
    }
}

function onCatalogSubSelectChange(serviceId) {
    if (!serviceId) {
        currentCatalogSelectedService = null;
        renderCatalogParticularView(null);
        return;
    }
    const srv = allServices.find(s => s.id == serviceId);
    currentCatalogSelectedService = srv || null;
    renderCatalogParticularView(srv);
}

function renderCatalogParticularView(srv) {
    const docBtn = document.getElementById('cat-view-doc-btn');
    const applyBtn = document.getElementById('cat-view-apply-btn');
    const rateBox = document.getElementById('cat-view-rate-box');
    const daysBox = document.getElementById('cat-view-days-box');
    const daysText = document.getElementById('cat-view-days-text');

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

function openCatalogServiceDocs() {
    if (!currentCatalogSelectedService) {
        alert('Please choose a Sub Service first to view required documents.');
        return;
    }
    openDocsModalWithService(currentCatalogSelectedService);
}

function openCatalogServicePortal() {
    if (!currentCatalogSelectedService) {
        alert('Please choose a Sub Service first.');
        return;
    }
    const workUrl = currentCatalogSelectedService.work_portal_link || currentCatalogSelectedService.service_portal_link;
    if (!workUrl) {
        alert('या सेवेसाठी पोर्टल लिंक (Portal URL) सेव्ह केलेली नाही.');
        return;
    }
    window.open(workUrl, '_blank', 'noopener,noreferrer');
}

function applyCatalogServiceToDesk() {
    if (!currentCatalogSelectedService) return;
    const srv = currentCatalogSelectedService;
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
    showAlert('Service Selected', `${srv.main_service_name} ➔ ${srv.sub_service_name} active in entry row!`);
}

function resetCatalogSelection() {
    const mainSel = document.getElementById('catalog_main_service_select');
    const subSel = document.getElementById('catalog_sub_service_select');
    if (mainSel) mainSel.value = '';
    if (subSel) {
        subSel.innerHTML = '<option value="">-- Choose Sub Service --</option>';
        subSel.disabled = true;
        subSel.style.background = '#f1f5f9';
        subSel.style.borderColor = '#cbd5e1';
        subSel.style.color = '#64748b';
        subSel.style.cursor = 'not-allowed';
    }
    currentCatalogSelectedService = null;
    
    renderCatalogParticularView(null);
}

function sendDirectWhatsApp(appId, e) {
    if (e) { e.preventDefault(); e.stopPropagation(); }
    if (!confirm('ग्राहकाला थेट WhatsApp वर सद्यस्थितीचा मेसेज पाठवायचा आहे का? (Send direct WhatsApp status notification to customer?)')) return;

    fetch(`/applications/${appId}/send-whatsapp`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            showAlert('WhatsApp Sent', res.message || 'WhatsApp message sent successfully!');
        } else {
            showAlert('WhatsApp Error', res.error || 'Failed to dispatch WhatsApp. Please check Settings.', 'error');
        }
    })
    .catch(err => {
        showAlert('Error', 'Server error while sending WhatsApp message.', 'error');
    });
}

initCustomStatuses();
refreshAllStatusDropdowns();
</script>
@include('partials.status_reorder_modal')
@endpush
@include('partials.combined_receipt_modal')
@endsection
