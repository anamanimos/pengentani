<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Laporan Keuangan - {{ $pertanian->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        :root {
            --emerald: #10B981;
            --emerald-dark: #059669;
            --emerald-bg: #ecfdf5;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #1f2937;
            background: #f8fafc;
            font-size: 14px;
            -webkit-tap-highlight-color: transparent;
        }

        /* Sticky Mobile-First Top Bar */
        .sticky-top-bar {
            position: sticky;
            top: 0;
            z-index: 200;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--slate-200);
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }
        .sticky-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 10px 14px;
        }
        .sticky-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }
        .sticky-title-group {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            flex: 1;
        }
        .btn-back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--slate-100);
            color: var(--slate-700);
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }
        .btn-back-link:hover {
            background: var(--slate-200);
        }
        .sticky-project-title {
            min-width: 0;
        }
        .sticky-project-title h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--slate-900);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sticky-project-title span {
            display: block;
            font-size: 11px;
            color: var(--slate-500);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sticky-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }
        .btn-sticky-filter {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            color: var(--slate-900);
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-sticky-filter.has-active {
            background: var(--emerald-bg);
            border-color: var(--emerald);
            color: var(--emerald-dark);
        }
        .filter-count-badge {
            background: var(--emerald);
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-sticky-print {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--emerald);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-sticky-print:hover {
            background: var(--emerald-dark);
        }

        /* Sticky Summary Strip (Pendapatan & Pengeluaran) */
        .sticky-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }
        .sticky-kpi-card {
            border-radius: 9px;
            padding: 7px 10px;
            border: 1px solid var(--slate-200);
            background: #ffffff;
            min-width: 0;
        }
        .sticky-kpi-income {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }
        .sticky-kpi-expense {
            background: #fef2f2;
            border-color: #fecaca;
        }
        .sticky-kpi-profit {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        .sticky-kpi-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: var(--slate-500);
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4px;
        }
        .sticky-kpi-val {
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sticky-kpi-sub {
            font-size: 10px;
            color: var(--slate-500);
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Active Filter Chips inside Sticky Bar */
        .active-chips-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            padding-top: 8px;
            margin-top: 8px;
            border-top: 1px dashed var(--slate-200);
            scrollbar-width: none;
        }
        .active-chips-bar::-webkit-scrollbar {
            display: none;
        }
        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 999px;
            padding: 3px 9px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .filter-chip-clear {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            font-family: inherit;
        }

        /* Main Report Container */
        .report-container {
            max-width: 1100px;
            margin: 16px auto 32px auto;
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid var(--slate-200);
            padding: 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid var(--emerald);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            color: var(--emerald);
            font-size: 22px;
        }
        .header p {
            margin: 0;
            color: #6b7280;
            font-size: 13px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
            background: #f9fafb;
            padding: 14px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }
        .info-label {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .info-val {
            font-weight: 600;
            font-size: 13px;
            color: #111827;
        }
        .section-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 12px;
            margin-top: 26px;
        }
        .section-title {
            font-size: 15px;
            margin: 0;
            font-weight: 700;
        }
        .section-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--slate-100);
            color: var(--slate-700);
            white-space: nowrap;
        }
        .table-wrap {
            width: 100%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        th, td {
            padding: 11px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        th {
            background-color: #f3f4f6;
            font-weight: 600;
            color: #374151;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        td {
            font-size: 13px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .fw-bold {
            font-weight: 700;
        }
        .sub-meta {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }
        .empty-cell {
            color: #9ca3af;
            font-style: italic;
        }
        .summary-wrap {
            margin-top: 28px;
        }
        .summary-box {
            float: right;
            width: 340px;
            max-width: 100%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            gap: 12px;
        }
        .summary-row.total {
            font-weight: 700;
            font-size: 15px;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
            margin-top: 6px;
            margin-bottom: 0;
        }
        .text-success { color: #059669; }
        .text-danger { color: #dc2626; }
        .text-muted-sm { color: #9ca3af; font-size: 12px; }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .btn-view-proof {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            max-width: 100%;
            word-break: break-word;
            font-family: inherit;
        }
        .btn-view-proof:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }
        .proof-print-label {
            display: none;
            font-size: 12px;
            color: #374151;
        }
        .is-hidden {
            display: none !important;
        }

        /* Mobile Responsive Adjustments (<= 767px): Table Rows Become Touch-Friendly Cards */
        @media screen and (max-width: 767px) {
            body {
                background: #f1f5f9;
            }
            .sticky-inner {
                padding: 8px 12px;
            }
            .sticky-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 6px;
            }
            .sticky-kpi-profit {
                grid-column: span 2;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 6px 10px;
            }
            .sticky-kpi-profit .sticky-kpi-label {
                margin-bottom: 0;
            }
            .sticky-kpi-val {
                font-size: 12.5px;
            }
            .report-container {
                margin: 10px 10px 28px 10px;
                padding: 14px 12px;
                border-radius: 12px;
            }
            .header {
                padding-bottom: 12px;
                margin-bottom: 14px;
            }
            .header h1 {
                font-size: 18px;
            }
            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                padding: 10px 12px;
                gap: 10px;
                margin-bottom: 16px;
            }
            .section-header-row {
                margin-top: 20px;
            }
            .section-title {
                font-size: 14px;
            }

            /* Convert desktop table into mobile card list */
            .report-table,
            .report-table tbody {
                display: block;
                width: 100%;
            }
            .report-table thead {
                display: none;
            }
            .report-table tbody tr.report-row {
                display: grid;
                grid-template-columns: 1fr auto;
                grid-template-areas:
                    "date amount"
                    "title title"
                    "desc desc"
                    "proof proof";
                gap: 5px 10px;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 12px;
                margin-bottom: 10px;
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            }
            .report-table tbody tr.report-row td {
                display: block;
                border: none;
                padding: 0;
                text-align: left;
            }
            .report-table tbody tr.report-row td.row-num {
                display: none;
            }
            .report-table tbody tr.report-row td.cell-date {
                grid-area: date;
                font-size: 11px;
                font-weight: 600;
                color: var(--slate-500);
                align-self: center;
            }
            .report-table tbody tr.report-row td.cell-amount {
                grid-area: amount;
                text-align: right;
                font-size: 14px;
                font-weight: 800;
                white-space: nowrap;
                align-self: center;
            }
            .report-table tbody tr.report-row td.cell-primary {
                grid-area: title;
                font-size: 13.5px;
                font-weight: 700;
                color: var(--slate-900);
            }
            .report-table tbody tr.report-row td.cell-secondary {
                grid-area: desc;
                font-size: 12.5px;
                color: var(--slate-700);
            }
            .report-table tbody tr.report-row td.cell-proof {
                grid-area: proof;
                margin-top: 6px;
                padding-top: 8px;
                border-top: 1px dashed #e2e8f0;
            }
            .report-table tbody tr.report-row td.cell-proof.no-proof-mobile {
                display: none;
            }
            .report-table tbody tr.static-empty-row,
            .report-table tbody tr.filter-empty-row {
                display: block;
                background: #f8fafc;
                border: 1px dashed #cbd5e1;
                border-radius: 10px;
                padding: 14px;
            }
            .report-table tbody tr.static-empty-row td,
            .report-table tbody tr.filter-empty-row td {
                display: block;
                border: none;
                padding: 0;
                text-align: center;
            }
            .btn-view-proof {
                width: 100%;
                justify-content: center;
                padding: 8px 12px;
            }
            .summary-box {
                float: none;
                width: 100%;
            }
        }

        /* Generic Modal & Bottom Sheet Styles */
        .app-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .app-modal-backdrop.is-open {
            display: flex;
        }
        .app-modal-dialog {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }
        .app-modal-dialog.modal-lg {
            max-width: 1060px;
        }
        .app-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid #e5e7eb;
            background: #f8fafc;
            flex-shrink: 0;
        }
        .app-modal-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }
        .app-modal-close {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            color: #334155;
            font-family: inherit;
        }
        .app-modal-body {
            padding: 16px 18px;
            overflow-y: auto;
            flex: 1;
        }
        .app-modal-footer {
            display: flex;
            gap: 10px;
            padding: 12px 18px;
            border-top: 1px solid #e5e7eb;
            background: #f8fafc;
            flex-shrink: 0;
        }
        @media screen and (max-width: 640px) {
            .app-modal-backdrop {
                align-items: flex-end;
                padding: 0;
            }
            .app-modal-dialog {
                max-width: 100%;
                max-height: 90vh;
                border-bottom-left-radius: 0;
                border-bottom-right-radius: 0;
                border-top-left-radius: 18px;
                border-top-right-radius: 18px;
            }
        }

        /* Filter Modal Form Controls */
        .modal-filter-group {
            margin-bottom: 16px;
        }
        .modal-filter-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--slate-700);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }
        .modal-filter-group input,
        .modal-filter-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            background: #ffffff;
            color: var(--slate-900);
        }
        .modal-filter-group input:focus,
        .modal-filter-group select:focus {
            outline: none;
            border-color: var(--emerald);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        .date-range-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .preset-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }
        .preset-pill {
            background: var(--slate-100);
            color: var(--slate-700);
            border: 1px solid var(--slate-200);
            border-radius: 999px;
            padding: 5px 11px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }
        .preset-pill.is-active {
            background: var(--emerald-bg);
            color: var(--emerald-dark);
            border-color: var(--emerald);
        }
        .type-pills {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .type-pill-btn {
            padding: 9px 10px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--slate-700);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            font-family: inherit;
        }
        .type-pill-btn.is-active {
            background: var(--emerald-bg);
            border-color: var(--emerald);
            color: var(--emerald-dark);
        }
        .btn-modal-reset {
            flex: 1;
            padding: 11px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--slate-700);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-modal-apply {
            flex: 2;
            padding: 11px 14px;
            border-radius: 8px;
            border: none;
            background: var(--emerald);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        /* Proof Detail Content Styling */
        .proof-loading {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
            font-size: 14px;
        }
        .proof-error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 16px;
            border-radius: 8px;
            text-align: center;
        }
        .proof-detail-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 860px) {
            .proof-detail-layout {
                grid-template-columns: 1fr;
            }
        }
        .proof-media-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 200px;
            max-height: 380px;
            overflow: hidden;
        }
        .proof-preview-img {
            max-width: 100%;
            max-height: 360px;
            object-fit: contain;
            border-radius: 6px;
            display: block;
        }
        .proof-pdf-frame {
            width: 100%;
            height: 360px;
            border: none;
            border-radius: 6px;
        }
        .proof-media-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }
        .proof-btn {
            flex: 1;
            text-align: center;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }
        .proof-btn-primary {
            background: #10B981;
            color: #ffffff;
        }
        .proof-btn-secondary {
            background: #e2e8f0;
            color: #1e293b;
        }
        .proof-meta-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 14px;
        }
        .proof-meta-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 600;
        }
        .proof-meta-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 2px;
        }
        .proof-meta-date {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .proof-metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 8px;
            margin-top: 10px;
        }
        .proof-metric-pill {
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .proof-metric-pill span {
            display: block;
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
        }
        .proof-metric-pill strong {
            font-size: 13px;
        }
        .proof-metric-income strong { color: #059669; }
        .proof-metric-purchase strong { color: #dc2626; }
        .proof-metric-worker strong { color: #d97706; }
        .proof-outside-alert {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-left: 4px solid #f59e0b;
            color: #92400e;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 12.5px;
            margin-bottom: 14px;
            line-height: 1.5;
        }
        .proof-section {
            margin-bottom: 16px;
        }
        .proof-section-heading {
            margin: 0 0 8px 0;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .proof-table-wrap {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }
        .proof-table {
            width: 100%;
            margin-bottom: 0;
        }
        .proof-table th,
        .proof-table td {
            padding: 8px 10px;
            font-size: 12px;
        }
        .proof-table tfoot td {
            background: #f8fafc;
            font-weight: 700;
            border-top: 1px solid #cbd5e1;
        }
        .proof-row-outside {
            background: #fffbeb;
        }
        .proof-row-outside td:first-child {
            border-left: 3px solid #f59e0b;
        }
        .proof-foot-outside td {
            background: #fef3c7 !important;
            color: #92400e;
        }
        .proof-farm-name {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 3px;
        }
        .proof-item-title {
            font-weight: 600;
            color: #1e293b;
        }
        .proof-item-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }
        .proof-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
        }
        .proof-badge-current {
            background: #d1fae5;
            color: #065f46;
        }
        .proof-badge-other-invest {
            background: #dbeafe;
            color: #1e40af;
        }
        .proof-badge-outside {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
        }
        .proof-amount-danger {
            color: #dc2626;
            font-weight: 700;
            white-space: nowrap;
        }
        .proof-amount-success {
            color: #059669;
            font-weight: 700;
            white-space: nowrap;
        }
        .proof-empty-box {
            padding: 20px;
            text-align: center;
            color: #64748b;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
        }
        @media screen and (max-width: 640px) {
            .proof-table,
            .proof-table tbody,
            .proof-table tfoot {
                display: block;
                width: 100%;
            }
            .proof-table thead {
                display: none;
            }
            .proof-table tbody tr {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 4px 10px;
                padding: 10px 12px;
                border-bottom: 1px solid #e5e7eb;
            }
            .proof-table tbody tr:last-child {
                border-bottom: none;
            }
            .proof-table tbody td {
                display: block;
                border: none;
                padding: 0;
                text-align: left;
            }
            .proof-table tbody td:nth-child(1) {
                display: none;
            }
            .proof-table tbody td:nth-child(2) {
                grid-column: 1;
                grid-row: 1;
                font-size: 11px;
                color: #64748b;
                font-weight: 600;
                align-self: center;
            }
            .proof-table tbody td:nth-child(6) {
                grid-column: 2;
                grid-row: 1;
                text-align: right;
                font-size: 13px;
                align-self: center;
            }
            .proof-table tbody td:nth-child(3) {
                grid-column: 1 / -1;
                grid-row: 2;
            }
            .proof-table tbody td:nth-child(4) {
                grid-column: 1 / -1;
                grid-row: 3;
            }
            .proof-table tbody td:nth-child(5) {
                grid-column: 1 / -1;
                grid-row: 4;
                font-size: 11px;
                color: #64748b;
            }
            .proof-table tfoot tr {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 12px;
                border-top: 1px solid #cbd5e1;
                gap: 8px;
            }
            .proof-table tfoot td {
                display: block;
                border: none;
                padding: 0;
                text-align: left;
            }
            .proof-table tfoot td:last-child {
                text-align: right;
                white-space: nowrap;
            }
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .report-container {
                margin: 0;
                padding: 0;
                border: none;
                box-shadow: none;
                max-width: none;
            }
            .btn-view-proof {
                display: none !important;
            }
            .proof-print-label {
                display: inline !important;
            }
            .summary-box {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Sticky Header: Pendapatan, Pengeluaran & Tombol Filter Modal -->
    <div class="sticky-top-bar no-print">
        <div class="sticky-inner">
            <div class="sticky-toolbar">
                <div class="sticky-title-group">
                    <a href="{{ $backUrl }}" class="btn-back-link" title="Kembali">&larr;</a>
                    <div class="sticky-project-title">
                        <h2>{{ $pertanian->name }}</h2>
                        <span id="sticky-status-subtitle">{{ $pertanian->kebun->name ?? 'Laporan Keuangan' }} &bull; Semua Transaksi</span>
                    </div>
                </div>
                <div class="sticky-actions">
                    <button type="button" id="btn-open-filter-modal" class="btn-sticky-filter">
                        <span>Filter</span>
                        <span class="filter-count-badge is-hidden" id="filter-active-badge">0</span>
                    </button>
                    <button type="button" id="btn-print-report" class="btn-sticky-print">PDF</button>
                </div>
            </div>

            <div class="sticky-summary-grid">
                <div class="sticky-kpi-card sticky-kpi-income">
                    <div class="sticky-kpi-label">Pendapatan</div>
                    <div class="sticky-kpi-val text-success" id="sticky-income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                    <div class="sticky-kpi-sub" id="sticky-income-count">{{ $pertanian->incomes->count() }} transaksi</div>
                </div>
                <div class="sticky-kpi-card sticky-kpi-expense">
                    <div class="sticky-kpi-label">Pengeluaran</div>
                    <div class="sticky-kpi-val text-danger" id="sticky-expense">Rp {{ number_format($totalPurchase + $totalWorker, 0, ',', '.') }}</div>
                    <div class="sticky-kpi-sub" id="sticky-expense-breakdown">Material + Upah</div>
                </div>
                <div class="sticky-kpi-card sticky-kpi-profit">
                    <div class="sticky-kpi-label">Bagi Hasil ({{ $roleName }})</div>
                    <div class="sticky-kpi-val {{ $userProfit >= 0 ? 'text-success' : 'text-danger' }}" id="sticky-profit">
                        Rp {{ number_format($userProfit, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="active-chips-bar is-hidden" id="active-chips-bar"></div>
        </div>
    </div>

    <div class="report-container">
        <div class="header">
            <h1>Laporan Keuangan Proyek</h1>
            <p>Aplikasi PengenTani - Dicetak pada {{ date('d M Y H:i') }} WIB</p>
        </div>

        <div class="info-grid">
            <div class="info-col">
                <div class="info-label">Nama Proyek</div>
                <div class="info-val">{{ $pertanian->name }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">Kebun</div>
                <div class="info-val">{{ $pertanian->kebun->name ?? '-' }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">Status</div>
                <div class="info-val">{{ $pertanian->status }}</div>
            </div>
            <div class="info-col">
                <div class="info-label">Periode</div>
                <div class="info-val">
                    {{ \Carbon\Carbon::parse($pertanian->start_date)->format('d M Y') }} - 
                    {{ $pertanian->end_date ? \Carbon\Carbon::parse($pertanian->end_date)->format('d M Y') : 'Berjalan' }}
                </div>
            </div>
        </div>

        <!-- Pemasukan -->
        <div class="report-section" data-section="income">
            <div class="section-header-row">
                <h2 class="section-title text-success">Pencatatan Pemasukan (Penjualan / Panen)</h2>
                <span class="section-badge" id="badge-count-income">{{ $pertanian->incomes->count() }} data</span>
            </div>
            <div class="table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="13%">Tanggal</th>
                            <th width="16%">Jenis</th>
                            <th width="28%">Deskripsi</th>
                            <th width="20%">Bukti Transaksi</th>
                            <th width="18%" class="text-right">Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pertanian->incomes as $index => $income)
                            @php
                                $incomeDate = $income->date ? \Carbon\Carbon::parse($income->date)->format('Y-m-d') : '';
                                $incomeType = $income->category->name ?? $income->type ?? 'Panen';
                                $incomeProof = $income->transactionProof;
                                $incomeSearch = strtolower(trim(($incomeType) . ' ' . ($income->description ?? '') . ' ' . ($income->tengkulak->name ?? '') . ' ' . ($incomeProof->name ?? '')));
                            @endphp
                            <tr class="report-row"
                                data-type="income"
                                data-date="{{ $incomeDate }}"
                                data-proof-id="{{ $incomeProof ? $incomeProof->id : '' }}"
                                data-amount="{{ (float) $income->amount }}"
                                data-search="{{ $incomeSearch }}">
                                <td class="text-center row-num">{{ $index + 1 }}</td>
                                <td class="cell-date">{{ $income->date ? \Carbon\Carbon::parse($income->date)->format('d M Y') : '-' }}</td>
                                <td class="cell-primary">{{ $incomeType }}</td>
                                <td class="cell-secondary">
                                    {{ $income->description ?? '-' }}
                                    @if($income->tengkulak)
                                        <div class="sub-meta">Pembeli: {{ $income->tengkulak->name }}</div>
                                    @endif
                                </td>
                                <td class="cell-proof {{ $incomeProof ? '' : 'no-proof-mobile' }}">
                                    @if($incomeProof)
                                        <button type="button"
                                            class="btn-view-proof"
                                            data-proof-url="{{ route('investor.pertanian.proof', [$pertanian->uuid, $incomeProof->id]) }}"
                                            data-proof-name="{{ $incomeProof->name }}">
                                            Lihat Bukti: {{ $incomeProof->name }}
                                        </button>
                                        <span class="proof-print-label">{{ $incomeProof->name }}</span>
                                    @else
                                        <span class="text-muted-sm">-</span>
                                    @endif
                                </td>
                                <td class="text-right text-success fw-bold cell-amount">+ Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr class="static-empty-row">
                                <td colspan="6" class="text-center empty-cell">Belum ada pencatatan pemasukan.</td>
                            </tr>
                        @endforelse
                        <tr class="filter-empty-row is-hidden">
                            <td colspan="6" class="text-center empty-cell">Tidak ada data pemasukan yang cocok dengan filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pengeluaran Barang -->
        <div class="report-section" data-section="purchase">
            <div class="section-header-row">
                <h2 class="section-title text-danger">Pencatatan Pengeluaran (Pembelian Barang/Pupuk)</h2>
                <span class="section-badge" id="badge-count-purchase">0 data</span>
            </div>
            <div class="table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="13%">Tanggal</th>
                            <th width="18%">Toko &amp; Nota</th>
                            <th width="26%">Rincian Barang</th>
                            <th width="20%">Bukti Transaksi</th>
                            <th width="18%" class="text-right">Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $noPurchase = 1; $hasPurchaseItems = false; @endphp
                        @foreach($pertanian->purchases as $purchase)
                            @foreach($purchase->items as $item)
                                @php
                                    $hasPurchaseItems = true;
                                    $purchaseDate = $purchase->date ? \Carbon\Carbon::parse($purchase->date)->format('Y-m-d') : '';
                                    $itemProof = $item->transactionProof;
                                    $purchaseSearch = strtolower(trim(($purchase->store->name ?? '') . ' ' . ($purchase->invoice_number ?? '') . ' ' . ($item->description ?? '') . ' ' . ($item->purchaseCategory->name ?? $item->category ?? '') . ' ' . ($itemProof->name ?? '')));
                                @endphp
                                <tr class="report-row"
                                    data-type="purchase"
                                    data-date="{{ $purchaseDate }}"
                                    data-proof-id="{{ $itemProof ? $itemProof->id : '' }}"
                                    data-amount="{{ (float) $item->total_price }}"
                                    data-search="{{ $purchaseSearch }}">
                                    <td class="text-center row-num">{{ $noPurchase++ }}</td>
                                    <td class="cell-date">{{ $purchase->date ? \Carbon\Carbon::parse($purchase->date)->format('d M Y') : '-' }}</td>
                                    <td class="cell-secondary">
                                        <strong>{{ $purchase->store->name ?? '-' }}</strong>
                                        <div class="sub-meta">Nota: {{ $purchase->invoice_number ?? '-' }}</div>
                                    </td>
                                    <td class="cell-primary">
                                        {{ $item->description ?: ($item->category ?: '-') }}
                                        <div class="sub-meta">{{ rtrim(rtrim(number_format((float) $item->qty, 2, ',', '.'), '0'), ',') }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="cell-proof {{ $itemProof ? '' : 'no-proof-mobile' }}">
                                        @if($itemProof)
                                            <button type="button"
                                                class="btn-view-proof"
                                                data-proof-url="{{ route('investor.pertanian.proof', [$pertanian->uuid, $itemProof->id]) }}"
                                                data-proof-name="{{ $itemProof->name }}">
                                                Lihat Bukti: {{ $itemProof->name }}
                                            </button>
                                            <span class="proof-print-label">{{ $itemProof->name }}</span>
                                        @else
                                            <span class="text-muted-sm">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right text-danger fw-bold cell-amount">- Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        @if(!$hasPurchaseItems)
                            <tr class="static-empty-row">
                                <td colspan="6" class="text-center empty-cell">Belum ada pencatatan pembelian.</td>
                            </tr>
                        @endif
                        <tr class="filter-empty-row is-hidden">
                            <td colspan="6" class="text-center empty-cell">Tidak ada data pembelian yang cocok dengan filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pengeluaran Upah Pekerja -->
        <div class="report-section" data-section="worker">
            <div class="section-header-row">
                <h2 class="section-title text-danger">Pencatatan Pengeluaran (Upah Pekerja)</h2>
                <span class="section-badge" id="badge-count-worker">{{ $pertanian->workerJobs->count() }} data</span>
            </div>
            <div class="table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="13%">Tanggal</th>
                            <th width="20%">Nama Pekerja</th>
                            <th width="24%">Jenis Pekerjaan</th>
                            <th width="20%">Bukti Transaksi</th>
                            <th width="18%" class="text-right">Upah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pertanian->workerJobs as $index => $job)
                            @php
                                $jobDate = $job->date ? \Carbon\Carbon::parse($job->date)->format('Y-m-d') : '';
                                $jobProof = $job->transactionProof;
                                $jobSearch = strtolower(trim(($job->worker->name ?? '') . ' ' . ($job->category->name ?? '') . ' ' . ($job->description ?? '') . ' ' . ($jobProof->name ?? '')));
                            @endphp
                            <tr class="report-row"
                                data-type="worker"
                                data-date="{{ $jobDate }}"
                                data-proof-id="{{ $jobProof ? $jobProof->id : '' }}"
                                data-amount="{{ (float) $job->wage }}"
                                data-search="{{ $jobSearch }}">
                                <td class="text-center row-num">{{ $index + 1 }}</td>
                                <td class="cell-date">{{ $job->date ? \Carbon\Carbon::parse($job->date)->format('d M Y') : '-' }}</td>
                                <td class="cell-primary">{{ $job->worker->name ?? '-' }}</td>
                                <td class="cell-secondary">
                                    {{ $job->category->name ?? '-' }}
                                    @if($job->description)
                                        <div class="sub-meta">{{ $job->description }}</div>
                                    @endif
                                </td>
                                <td class="cell-proof {{ $jobProof ? '' : 'no-proof-mobile' }}">
                                    @if($jobProof)
                                        <button type="button"
                                            class="btn-view-proof"
                                            data-proof-url="{{ route('investor.pertanian.proof', [$pertanian->uuid, $jobProof->id]) }}"
                                            data-proof-name="{{ $jobProof->name }}">
                                            Lihat Bukti: {{ $jobProof->name }}
                                        </button>
                                        <span class="proof-print-label">{{ $jobProof->name }}</span>
                                    @else
                                        <span class="text-muted-sm">-</span>
                                    @endif
                                </td>
                                <td class="text-right text-danger fw-bold cell-amount">- Rp {{ number_format($job->wage, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr class="static-empty-row">
                                <td colspan="6" class="text-center empty-cell">Belum ada pencatatan upah pekerja.</td>
                            </tr>
                        @endforelse
                        <tr class="filter-empty-row is-hidden">
                            <td colspan="6" class="text-center empty-cell">Tidak ada data upah pekerja yang cocok dengan filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary / Ringkasan -->
        <div class="clearfix summary-wrap">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Total Pemasukan</span>
                    <span class="text-success" id="summary-income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Total Belanja Barang</span>
                    <span class="text-danger" id="summary-purchase">- Rp {{ number_format($totalPurchase, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Total Upah Pekerja</span>
                    <span class="text-danger" id="summary-worker">- Rp {{ number_format($totalWorker, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row total">
                    <span>Bagi Hasil Anda ({{ $roleName }})</span>
                    <span id="summary-profit" class="{{ $userProfit >= 0 ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($userProfit, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Filter Detail -->
    <div class="app-modal-backdrop no-print" id="filter-modal" aria-hidden="true">
        <div class="app-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="filter-modal-title">
            <div class="app-modal-header">
                <h3 class="app-modal-title" id="filter-modal-title">Filter Detail Laporan</h3>
                <button type="button" class="app-modal-close" id="btn-close-filter-modal">Tutup</button>
            </div>
            <div class="app-modal-body">
                <div class="modal-filter-group">
                    <label for="filter-search">Cari Deskripsi / Toko / Pekerja / Bukti</label>
                    <input type="text" id="filter-search" placeholder="Ketik kata kunci pencarian..." />
                </div>

                <div class="modal-filter-group">
                    <label>Rentang Tanggal</label>
                    <div class="preset-pills">
                        <button type="button" class="preset-pill is-active" data-date-preset="all">Semua</button>
                        <button type="button" class="preset-pill" data-date-preset="this_month">Bulan Ini</button>
                        <button type="button" class="preset-pill" data-date-preset="last_month">Bulan Lalu</button>
                        <button type="button" class="preset-pill" data-date-preset="last_30">30 Hari Terakhir</button>
                    </div>
                    <div class="date-range-row">
                        <div>
                            <label for="filter-date-from">Dari</label>
                            <input type="date" id="filter-date-from" />
                        </div>
                        <div>
                            <label for="filter-date-to">Sampai</label>
                            <input type="date" id="filter-date-to" />
                        </div>
                    </div>
                </div>

                <div class="modal-filter-group">
                    <label>Jenis Transaksi</label>
                    <div class="type-pills" id="type-pills-group">
                        <button type="button" class="type-pill-btn is-active" data-type-val="all">Semua Jenis</button>
                        <button type="button" class="type-pill-btn" data-type-val="income">Pemasukan</button>
                        <button type="button" class="type-pill-btn" data-type-val="purchase">Pembelian Material</button>
                        <button type="button" class="type-pill-btn" data-type-val="worker">Upah Pekerja</button>
                    </div>
                    <input type="hidden" id="filter-type" value="all" />
                </div>

                <div class="modal-filter-group">
                    <label for="filter-proof">Status / Pilih Bukti Transaksi</label>
                    <select id="filter-proof">
                        <option value="all">Semua Transaksi</option>
                        <option value="has_proof">Sudah Ada Bukti Transaksi</option>
                        <option value="no_proof">Belum Ada Bukti Transaksi</option>
                        @if(isset($proofOptions) && $proofOptions->isNotEmpty())
                            <optgroup label="Pilih Bukti Tertentu">
                                @foreach($proofOptions as $proofId => $proofName)
                                    <option value="{{ $proofId }}">{{ $proofName }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>
            </div>
            <div class="app-modal-footer">
                <button type="button" id="btn-reset-filter" class="btn-modal-reset">Reset</button>
                <button type="button" id="btn-apply-filter-modal" class="btn-modal-apply">Terapkan Filter</button>
            </div>
        </div>
    </div>

    <!-- Modal Detail Bukti Transaksi -->
    <div class="app-modal-backdrop no-print" id="proof-modal" aria-hidden="true">
        <div class="app-modal-dialog modal-lg" role="dialog" aria-modal="true" aria-labelledby="proof-modal-title">
            <div class="app-modal-header">
                <h3 class="app-modal-title" id="proof-modal-title">Detail Bukti Transaksi</h3>
                <button type="button" class="app-modal-close" id="btn-close-proof-modal">Tutup</button>
            </div>
            <div class="app-modal-body" id="proof-modal-body">
                <div class="proof-loading">Memuat rincian bukti transaksi...</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const zakatPersen = {{ (float) $zakatPersen }};
            const shareFactor = {{ (float) $shareFactor }};
            const isInvestor = {{ $isInvestor ? 'true' : 'false' }};
            const kebunName = @json($pertanian->kebun->name ?? 'Laporan Keuangan');

            const btnPrint = document.getElementById('btn-print-report');
            if (btnPrint) {
                btnPrint.addEventListener('click', function () {
                    window.print();
                });
            }

            // Filter Modal elements
            const filterModal = document.getElementById('filter-modal');
            const btnOpenFilterModal = document.getElementById('btn-open-filter-modal');
            const btnCloseFilterModal = document.getElementById('btn-close-filter-modal');
            const btnApplyFilterModal = document.getElementById('btn-apply-filter-modal');
            const filterActiveBadge = document.getElementById('filter-active-badge');
            const activeChipsBar = document.getElementById('active-chips-bar');

            const dateFromEl = document.getElementById('filter-date-from');
            const dateToEl = document.getElementById('filter-date-to');
            const typeEl = document.getElementById('filter-type');
            const proofEl = document.getElementById('filter-proof');
            const searchEl = document.getElementById('filter-search');
            const resetBtn = document.getElementById('btn-reset-filter');

            // Summary elements
            const stickySubtitleEl = document.getElementById('sticky-status-subtitle');
            const stickyIncomeEl = document.getElementById('sticky-income');
            const stickyIncomeCountEl = document.getElementById('sticky-income-count');
            const stickyExpenseEl = document.getElementById('sticky-expense');
            const stickyExpenseBreakdownEl = document.getElementById('sticky-expense-breakdown');
            const stickyProfitEl = document.getElementById('sticky-profit');

            const summaryIncomeEl = document.getElementById('summary-income');
            const summaryPurchaseEl = document.getElementById('summary-purchase');
            const summaryWorkerEl = document.getElementById('summary-worker');
            const summaryProfitEl = document.getElementById('summary-profit');

            function formatRp(num) {
                return 'Rp ' + Math.round(num).toLocaleString('id-ID');
            }

            function formatDateInput(dateObj) {
                const y = dateObj.getFullYear();
                const m = String(dateObj.getMonth() + 1).padStart(2, '0');
                const d = String(dateObj.getDate()).padStart(2, '0');
                return y + '-' + m + '-' + d;
            }

            function openFilterModal() {
                if (filterModal) {
                    filterModal.classList.add('is-open');
                    filterModal.setAttribute('aria-hidden', 'false');
                }
            }
            function closeFilterModal() {
                if (filterModal) {
                    filterModal.classList.remove('is-open');
                    filterModal.setAttribute('aria-hidden', 'true');
                }
            }

            if (btnOpenFilterModal) btnOpenFilterModal.addEventListener('click', openFilterModal);
            if (btnCloseFilterModal) btnCloseFilterModal.addEventListener('click', closeFilterModal);
            if (btnApplyFilterModal) {
                btnApplyFilterModal.addEventListener('click', function () {
                    applyFilters();
                    closeFilterModal();
                });
            }
            if (filterModal) {
                filterModal.addEventListener('click', function (e) {
                    if (e.target === filterModal) closeFilterModal();
                });
            }

            // Type pill buttons
            document.querySelectorAll('.type-pill-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.type-pill-btn').forEach(function (b) {
                        b.classList.remove('is-active');
                    });
                    btn.classList.add('is-active');
                    if (typeEl) typeEl.value = btn.getAttribute('data-type-val');
                    applyFilters();
                });
            });

            // Date preset pills
            document.querySelectorAll('.preset-pill').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('.preset-pill').forEach(function (b) {
                        b.classList.remove('is-active');
                    });
                    btn.classList.add('is-active');
                    const preset = btn.getAttribute('data-date-preset');
                    const now = new Date();

                    if (preset === 'all') {
                        if (dateFromEl) dateFromEl.value = '';
                        if (dateToEl) dateToEl.value = '';
                    } else if (preset === 'this_month') {
                        const first = new Date(now.getFullYear(), now.getMonth(), 1);
                        const last = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                        if (dateFromEl) dateFromEl.value = formatDateInput(first);
                        if (dateToEl) dateToEl.value = formatDateInput(last);
                    } else if (preset === 'last_month') {
                        const first = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                        const last = new Date(now.getFullYear(), now.getMonth(), 0);
                        if (dateFromEl) dateFromEl.value = formatDateInput(first);
                        if (dateToEl) dateToEl.value = formatDateInput(last);
                    } else if (preset === 'last_30') {
                        const past = new Date(now.getTime() - 29 * 86400000);
                        if (dateFromEl) dateFromEl.value = formatDateInput(past);
                        if (dateToEl) dateToEl.value = formatDateInput(now);
                    }
                    applyFilters();
                });
            });

            function syncPresetActiveState() {
                document.querySelectorAll('.preset-pill').forEach(function (b) {
                    b.classList.remove('is-active');
                });
                if (!dateFromEl.value && !dateToEl.value) {
                    const allBtn = document.querySelector('.preset-pill[data-date-preset="all"]');
                    if (allBtn) allBtn.classList.add('is-active');
                }
            }

            function renderActiveChips(dateFrom, dateTo, selectedType, selectedProof, searchQuery) {
                if (!activeChipsBar) return;
                const chips = [];
                if (dateFrom || dateTo) {
                    chips.push('Tanggal: ' + (dateFrom || '...') + ' s/d ' + (dateTo || '...'));
                }
                if (selectedType !== 'all') {
                    const typeLabels = { income: 'Pemasukan', purchase: 'Pembelian Material', worker: 'Upah Pekerja' };
                    chips.push('Jenis: ' + (typeLabels[selectedType] || selectedType));
                }
                if (selectedProof !== 'all') {
                    const proofLabel = proofEl.options[proofEl.selectedIndex] ? proofEl.options[proofEl.selectedIndex].text : selectedProof;
                    chips.push('Bukti: ' + proofLabel);
                }
                if (searchQuery) {
                    chips.push('Cari: "' + searchEl.value.trim() + '"');
                }

                if (filterActiveBadge) {
                    if (chips.length > 0) {
                        filterActiveBadge.textContent = chips.length;
                        filterActiveBadge.classList.remove('is-hidden');
                        if (btnOpenFilterModal) btnOpenFilterModal.classList.add('has-active');
                    } else {
                        filterActiveBadge.classList.add('is-hidden');
                        if (btnOpenFilterModal) btnOpenFilterModal.classList.remove('has-active');
                    }
                }

                if (chips.length === 0) {
                    activeChipsBar.innerHTML = '';
                    activeChipsBar.classList.add('is-hidden');
                    return;
                }

                activeChipsBar.innerHTML = '';
                chips.forEach(function (label) {
                    const span = document.createElement('span');
                    span.className = 'filter-chip';
                    span.textContent = label;
                    activeChipsBar.appendChild(span);
                });

                const clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.className = 'filter-chip-clear';
                clearBtn.textContent = 'Reset Filter';
                clearBtn.addEventListener('click', resetAllFilters);
                activeChipsBar.appendChild(clearBtn);
                activeChipsBar.classList.remove('is-hidden');
            }

            function applyFilters() {
                const dateFrom = dateFromEl ? dateFromEl.value : '';
                const dateTo = dateToEl ? dateToEl.value : '';
                const selectedType = typeEl ? typeEl.value : 'all';
                const selectedProof = proofEl ? proofEl.value : 'all';
                const searchQuery = searchEl ? searchEl.value.trim().toLowerCase() : '';

                let totalIncome = 0;
                let totalPurchase = 0;
                let totalWorker = 0;
                let incomeCount = 0;
                let purchaseCount = 0;
                let workerCount = 0;
                let visibleRowsCount = 0;
                let totalRowsCount = 0;

                document.querySelectorAll('.report-section').forEach(function (section) {
                    const secType = section.getAttribute('data-section');
                    if (selectedType !== 'all' && secType !== selectedType) {
                        section.classList.add('is-hidden');
                    } else {
                        section.classList.remove('is-hidden');
                    }

                    const rows = section.querySelectorAll('tbody tr.report-row');
                    const filterEmptyRow = section.querySelector('tbody tr.filter-empty-row');
                    let sectionVisibleCount = 0;

                    rows.forEach(function (tr) {
                        totalRowsCount++;
                        const rowType = tr.getAttribute('data-type');
                        const rowDate = tr.getAttribute('data-date') || '';
                        const rowProofId = tr.getAttribute('data-proof-id') || '';
                        const rowAmount = parseFloat(tr.getAttribute('data-amount') || '0') || 0;
                        const rowSearch = tr.getAttribute('data-search') || '';

                        let match = true;

                        if (selectedType !== 'all' && rowType !== selectedType) {
                            match = false;
                        }
                        if (match && dateFrom && (!rowDate || rowDate < dateFrom)) {
                            match = false;
                        }
                        if (match && dateTo && (!rowDate || rowDate > dateTo)) {
                            match = false;
                        }
                        if (match && selectedProof === 'has_proof' && !rowProofId) {
                            match = false;
                        } else if (match && selectedProof === 'no_proof' && rowProofId !== '') {
                            match = false;
                        } else if (match && selectedProof !== 'all' && selectedProof !== 'has_proof' && selectedProof !== 'no_proof' && rowProofId !== selectedProof) {
                            match = false;
                        }
                        if (match && searchQuery && rowSearch.indexOf(searchQuery) === -1) {
                            match = false;
                        }

                        if (match) {
                            tr.classList.remove('is-hidden');
                            sectionVisibleCount++;
                            visibleRowsCount++;
                            const numCell = tr.querySelector('.row-num');
                            if (numCell) numCell.textContent = sectionVisibleCount;

                            if (rowType === 'income') {
                                totalIncome += rowAmount;
                                incomeCount++;
                            } else if (rowType === 'purchase') {
                                totalPurchase += rowAmount;
                                purchaseCount++;
                            } else if (rowType === 'worker') {
                                totalWorker += rowAmount;
                                workerCount++;
                            }
                        } else {
                            tr.classList.add('is-hidden');
                        }
                    });

                    const secBadge = document.getElementById('badge-count-' + secType);
                    if (secBadge) secBadge.textContent = sectionVisibleCount + ' data';

                    if (filterEmptyRow) {
                        if (rows.length > 0 && sectionVisibleCount === 0) {
                            filterEmptyRow.classList.remove('is-hidden');
                        } else {
                            filterEmptyRow.classList.add('is-hidden');
                        }
                    }
                });

                const isFiltered = Boolean(
                    dateFrom || dateTo || selectedType !== 'all' || selectedProof !== 'all' || searchQuery !== ''
                );

                if (stickySubtitleEl) {
                    stickySubtitleEl.textContent = kebunName + ' • ' + (isFiltered
                        ? visibleRowsCount + ' dari ' + totalRowsCount + ' transaksi'
                        : totalRowsCount + ' transaksi');
                }
                if (btnApplyFilterModal) {
                    btnApplyFilterModal.textContent = 'Terapkan Filter (' + visibleRowsCount + ')';
                }

                renderActiveChips(dateFrom, dateTo, selectedType, selectedProof, searchQuery);

                const totalExpense = totalPurchase + totalWorker;
                const labaBersih = totalIncome - totalExpense;
                const zakat = labaBersih > 0 ? labaBersih * (zakatPersen / 100) : 0;
                const labaSetelahZakat = labaBersih - zakat;
                const userProfit = isInvestor
                    ? labaSetelahZakat * shareFactor
                    : (labaSetelahZakat > 0 ? labaSetelahZakat * shareFactor : 0);

                // Sticky summary cards
                if (stickyIncomeEl) stickyIncomeEl.textContent = formatRp(totalIncome);
                if (stickyIncomeCountEl) stickyIncomeCountEl.textContent = incomeCount + ' transaksi';
                if (stickyExpenseEl) stickyExpenseEl.textContent = formatRp(totalExpense);
                if (stickyExpenseBreakdownEl) {
                    stickyExpenseBreakdownEl.textContent = 'Material ' + formatRp(totalPurchase) + ' • Upah ' + formatRp(totalWorker);
                }
                if (stickyProfitEl) {
                    stickyProfitEl.textContent = (userProfit < 0 ? '- ' : '') + formatRp(Math.abs(userProfit));
                    stickyProfitEl.classList.toggle('text-success', userProfit >= 0);
                    stickyProfitEl.classList.toggle('text-danger', userProfit < 0);
                }

                // Bottom summary box
                if (summaryIncomeEl) summaryIncomeEl.textContent = formatRp(totalIncome);
                if (summaryPurchaseEl) summaryPurchaseEl.textContent = '- ' + formatRp(totalPurchase);
                if (summaryWorkerEl) summaryWorkerEl.textContent = '- ' + formatRp(totalWorker);
                if (summaryProfitEl) {
                    summaryProfitEl.textContent = (userProfit < 0 ? '- ' : '') + formatRp(Math.abs(userProfit));
                    summaryProfitEl.classList.toggle('text-success', userProfit >= 0);
                    summaryProfitEl.classList.toggle('text-danger', userProfit < 0);
                }
            }

            function resetAllFilters() {
                if (dateFromEl) dateFromEl.value = '';
                if (dateToEl) dateToEl.value = '';
                if (typeEl) typeEl.value = 'all';
                if (proofEl) proofEl.value = 'all';
                if (searchEl) searchEl.value = '';

                document.querySelectorAll('.type-pill-btn').forEach(function (b) {
                    b.classList.toggle('is-active', b.getAttribute('data-type-val') === 'all');
                });
                document.querySelectorAll('.preset-pill').forEach(function (b) {
                    b.classList.toggle('is-active', b.getAttribute('data-date-preset') === 'all');
                });
                applyFilters();
            }

            [dateFromEl, dateToEl].forEach(function (el) {
                if (el) el.addEventListener('change', function () {
                    syncPresetActiveState();
                    applyFilters();
                });
            });
            if (proofEl) proofEl.addEventListener('change', applyFilters);
            if (searchEl) searchEl.addEventListener('input', applyFilters);
            if (resetBtn) resetBtn.addEventListener('click', resetAllFilters);

            // Initial run
            applyFilters();

            // Proof Detail Modal logic
            const proofModal = document.getElementById('proof-modal');
            const proofModalTitle = document.getElementById('proof-modal-title');
            const proofModalBody = document.getElementById('proof-modal-body');
            const closeProofModalBtn = document.getElementById('btn-close-proof-modal');

            function closeProofModal() {
                if (proofModal) {
                    proofModal.classList.remove('is-open');
                    proofModal.setAttribute('aria-hidden', 'true');
                }
            }

            if (closeProofModalBtn) closeProofModalBtn.addEventListener('click', closeProofModal);
            if (proofModal) {
                proofModal.addEventListener('click', function (e) {
                    if (e.target === proofModal) closeProofModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeProofModal();
                    closeFilterModal();
                }
            });

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-view-proof');
                if (!btn) return;

                const url = btn.getAttribute('data-proof-url');
                const name = btn.getAttribute('data-proof-name') || 'Bukti Transaksi';

                if (proofModalTitle) proofModalTitle.textContent = 'Detail Bukti: ' + name;
                if (proofModalBody) proofModalBody.innerHTML = '<div class="proof-loading">Memuat rincian bukti transaksi dan poin item...</div>';
                if (proofModal) {
                    proofModal.classList.add('is-open');
                    proofModal.setAttribute('aria-hidden', 'false');
                }

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                })
                .then(function (res) {
                    if (!res.ok) {
                        throw new Error('Gagal memuat detail bukti (HTTP ' + res.status + ')');
                    }
                    return res.text();
                })
                .then(function (html) {
                    if (proofModalBody) proofModalBody.innerHTML = html;
                })
                .catch(function (err) {
                    if (proofModalBody) {
                        proofModalBody.innerHTML = '<div class="proof-error-box">' + err.message + '</div>';
                    }
                });
            });
        });
    </script>

</body>
</html>
