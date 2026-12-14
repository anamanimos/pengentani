<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - {{ $pertanian->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            background: #ffffff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #10B981;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            color: #10B981;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }
        .action-bar {
            text-align: center;
            margin-bottom: 20px;
        }
        .action-note {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
            margin-bottom: 0;
        }
        .filter-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
        }
        .filter-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }
        .filter-panel-title {
            font-weight: 700;
            font-size: 14px;
            color: #0f172a;
        }
        .filter-status-badge {
            font-size: 12px;
            color: #047857;
            background: #d1fae5;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 600;
        }
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            align-items: end;
        }
        .filter-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .filter-field input,
        .filter-field select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            font-family: inherit;
            background: #ffffff;
            color: #0f172a;
        }
        .filter-field input:focus,
        .filter-field select:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.15);
        }
        .btn-reset-filter {
            background: #e2e8f0;
            color: #334155;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .btn-reset-filter:hover {
            background: #cbd5e1;
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 24px;
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .info-col {
            flex: 1;
            min-width: 140px;
        }
        .info-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-val {
            font-weight: 600;
            font-size: 14px;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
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
            font-size: 13px;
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
        .section-title {
            font-size: 16px;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 14px;
            margin-top: 32px;
        }
        .summary-wrap {
            margin-top: 32px;
            margin-bottom: 40px;
        }
        .summary-box {
            float: right;
            width: 320px;
            max-width: 100%;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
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
            font-size: 16px;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
            margin-top: 5px;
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
        .btn-print {
            background: #10B981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            display: inline-block;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-print:hover {
            background: #059669;
        }
        .btn-view-proof {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            max-width: 210px;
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

        /* Proof Detail Modal */
        .proof-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .proof-modal-backdrop.is-open {
            display: flex;
        }
        .proof-modal-dialog {
            background: #ffffff;
            border-radius: 12px;
            width: 100%;
            max-width: 1080px;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }
        .proof-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid #e5e7eb;
            background: #f8fafc;
        }
        .proof-modal-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }
        .proof-modal-close {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 5px 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            color: #334155;
        }
        .proof-modal-close:hover {
            background: #f1f5f9;
        }
        .proof-modal-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }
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

        /* Proof Detail Content Styling */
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
            min-height: 240px;
            max-height: 440px;
            overflow: hidden;
        }
        .proof-preview-img {
            max-width: 100%;
            max-height: 420px;
            object-fit: contain;
            border-radius: 6px;
            display: block;
        }
        .proof-pdf-frame {
            width: 100%;
            height: 420px;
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
            padding: 8px 12px;
            border-radius: 6px;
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
            margin-bottom: 16px;
        }
        .proof-meta-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 600;
        }
        .proof-meta-title {
            font-size: 16px;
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
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 10px;
            margin-top: 12px;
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
            font-size: 14px;
        }
        .proof-metric-income strong { color: #059669; }
        .proof-metric-purchase strong { color: #dc2626; }
        .proof-metric-worker strong { color: #d97706; }
        .proof-outside-alert {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-left: 4px solid #f59e0b;
            color: #92400e;
            padding: 12px 14px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .proof-section {
            margin-bottom: 18px;
        }
        .proof-section-heading {
            margin: 0 0 8px 0;
            font-size: 14px;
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
            padding: 24px;
            text-align: center;
            color: #64748b;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
        }

        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none !important;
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

    <div class="no-print action-bar">
        <button type="button" id="btn-print-report" class="btn-print">Cetak PDF / Print</button>
        <p class="action-note">Gunakan margin "Default" atau "None" saat mencetak untuk hasil terbaik.</p>
    </div>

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

    <!-- Filter Panel -->
    <div class="filter-panel no-print">
        <div class="filter-panel-header">
            <span class="filter-panel-title">Filter Laporan &amp; Bukti Transaksi</span>
            <span class="filter-status-badge" id="filter-status-text">Menampilkan Semua Transaksi</span>
        </div>
        <div class="filter-grid">
            <div class="filter-field">
                <label for="filter-date-from">Dari Tanggal</label>
                <input type="date" id="filter-date-from" />
            </div>
            <div class="filter-field">
                <label for="filter-date-to">Sampai Tanggal</label>
                <input type="date" id="filter-date-to" />
            </div>
            <div class="filter-field">
                <label for="filter-type">Jenis Transaksi</label>
                <select id="filter-type">
                    <option value="all">Semua Jenis</option>
                    <option value="income">Pemasukan</option>
                    <option value="purchase">Pembelian Barang</option>
                    <option value="worker">Upah Pekerja</option>
                </select>
            </div>
            <div class="filter-field">
                <label for="filter-proof">Bukti Transaksi</label>
                <select id="filter-proof">
                    <option value="all">Semua Bukti</option>
                    <option value="has_proof">Sudah Ada Bukti</option>
                    <option value="no_proof">Belum Ada Bukti</option>
                    @if(isset($proofOptions) && $proofOptions->isNotEmpty())
                        <optgroup label="Pilih Bukti Tertentu">
                            @foreach($proofOptions as $proofId => $proofName)
                                <option value="{{ $proofId }}">{{ $proofName }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>
            </div>
            <div class="filter-field">
                <label for="filter-search">Cari Deskripsi / Toko / Pekerja</label>
                <input type="text" id="filter-search" placeholder="Ketik kata kunci..." />
            </div>
            <div class="filter-field">
                <button type="button" id="btn-reset-filter" class="btn-reset-filter">Reset Filter</button>
            </div>
        </div>
    </div>

    <!-- Pemasukan -->
    <div class="report-section" data-section="income">
        <h2 class="section-title text-success">Pencatatan Pemasukan (Penjualan / Panen)</h2>
        <div class="table-wrap">
            <table>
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
                            <td>{{ $income->date ? \Carbon\Carbon::parse($income->date)->format('d M Y') : '-' }}</td>
                            <td>{{ $incomeType }}</td>
                            <td>
                                {{ $income->description ?? '-' }}
                                @if($income->tengkulak)
                                    <div class="sub-meta">Pembeli: {{ $income->tengkulak->name }}</div>
                                @endif
                            </td>
                            <td>
                                @if($incomeProof)
                                    <button type="button"
                                        class="btn-view-proof"
                                        data-proof-url="{{ route('investor.pertanian.proof', [$pertanian->uuid, $incomeProof->id]) }}"
                                        data-proof-name="{{ $incomeProof->name }}">
                                        Lihat: {{ $incomeProof->name }}
                                    </button>
                                    <span class="proof-print-label">{{ $incomeProof->name }}</span>
                                @else
                                    <span class="text-muted-sm">-</span>
                                @endif
                            </td>
                            <td class="text-right text-success fw-bold">+ {{ number_format($income->amount, 0, ',', '.') }}</td>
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
        <h2 class="section-title text-danger">Pencatatan Pengeluaran (Pembelian Barang/Pupuk)</h2>
        <div class="table-wrap">
            <table>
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
                                <td>{{ $purchase->date ? \Carbon\Carbon::parse($purchase->date)->format('d M Y') : '-' }}</td>
                                <td>
                                    <strong>{{ $purchase->store->name ?? '-' }}</strong>
                                    <div class="sub-meta">Nota: {{ $purchase->invoice_number ?? '-' }}</div>
                                </td>
                                <td>
                                    {{ $item->description ?: ($item->category ?: '-') }}
                                    <div class="sub-meta">{{ rtrim(rtrim(number_format((float) $item->qty, 2, ',', '.'), '0'), ',') }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    @if($itemProof)
                                        <button type="button"
                                            class="btn-view-proof"
                                            data-proof-url="{{ route('investor.pertanian.proof', [$pertanian->uuid, $itemProof->id]) }}"
                                            data-proof-name="{{ $itemProof->name }}">
                                            Lihat: {{ $itemProof->name }}
                                        </button>
                                        <span class="proof-print-label">{{ $itemProof->name }}</span>
                                    @else
                                        <span class="text-muted-sm">-</span>
                                    @endif
                                </td>
                                <td class="text-right text-danger">- {{ number_format($item->total_price, 0, ',', '.') }}</td>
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
        <h2 class="section-title text-danger">Pencatatan Pengeluaran (Upah Pekerja)</h2>
        <div class="table-wrap">
            <table>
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
                            <td>{{ $job->date ? \Carbon\Carbon::parse($job->date)->format('d M Y') : '-' }}</td>
                            <td>{{ $job->worker->name ?? '-' }}</td>
                            <td>
                                {{ $job->category->name ?? '-' }}
                                @if($job->description)
                                    <div class="sub-meta">{{ $job->description }}</div>
                                @endif
                            </td>
                            <td>
                                @if($jobProof)
                                    <button type="button"
                                        class="btn-view-proof"
                                        data-proof-url="{{ route('investor.pertanian.proof', [$pertanian->uuid, $jobProof->id]) }}"
                                        data-proof-name="{{ $jobProof->name }}">
                                        Lihat: {{ $jobProof->name }}
                                    </button>
                                    <span class="proof-print-label">{{ $jobProof->name }}</span>
                                @else
                                    <span class="text-muted-sm">-</span>
                                @endif
                            </td>
                            <td class="text-right text-danger">- {{ number_format($job->wage, 0, ',', '.') }}</td>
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

    <!-- Modal Detail Bukti Transaksi -->
    <div class="proof-modal-backdrop no-print" id="proof-modal" aria-hidden="true">
        <div class="proof-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="proof-modal-title">
            <div class="proof-modal-header">
                <h3 class="proof-modal-title" id="proof-modal-title">Detail Bukti Transaksi</h3>
                <button type="button" class="proof-modal-close" id="btn-close-proof-modal">Tutup</button>
            </div>
            <div class="proof-modal-body" id="proof-modal-body">
                <div class="proof-loading">Memuat rincian bukti transaksi...</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const zakatPersen = {{ (float) $zakatPersen }};
            const shareFactor = {{ (float) $shareFactor }};
            const isInvestor = {{ $isInvestor ? 'true' : 'false' }};

            const btnPrint = document.getElementById('btn-print-report');
            if (btnPrint) {
                btnPrint.addEventListener('click', function () {
                    window.print();
                });
            }

            const dateFromEl = document.getElementById('filter-date-from');
            const dateToEl = document.getElementById('filter-date-to');
            const typeEl = document.getElementById('filter-type');
            const proofEl = document.getElementById('filter-proof');
            const searchEl = document.getElementById('filter-search');
            const resetBtn = document.getElementById('btn-reset-filter');
            const statusTextEl = document.getElementById('filter-status-text');

            const summaryIncomeEl = document.getElementById('summary-income');
            const summaryPurchaseEl = document.getElementById('summary-purchase');
            const summaryWorkerEl = document.getElementById('summary-worker');
            const summaryProfitEl = document.getElementById('summary-profit');

            function formatRp(num) {
                return 'Rp ' + Math.round(num).toLocaleString('id-ID');
            }

            function applyFilters() {
                const dateFrom = dateFromEl ? dateFromEl.value : '';
                const dateTo = dateToEl ? dateToEl.value : '';
                const selectedType = typeEl ? typeEl.value : 'all';
                const selectedProof = proofEl ? proofEl.value : 'all';
                const searchQuery = searchEl ? searchEl.value.trim().toLowerCase() : '';

                const isFiltered = Boolean(
                    dateFrom || dateTo || selectedType !== 'all' || selectedProof !== 'all' || searchQuery !== ''
                );

                let totalIncome = 0;
                let totalPurchase = 0;
                let totalWorker = 0;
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

                            if (rowType === 'income') totalIncome += rowAmount;
                            else if (rowType === 'purchase') totalPurchase += rowAmount;
                            else if (rowType === 'worker') totalWorker += rowAmount;
                        } else {
                            tr.classList.add('is-hidden');
                        }
                    });

                    if (filterEmptyRow) {
                        if (rows.length > 0 && sectionVisibleCount === 0) {
                            filterEmptyRow.classList.remove('is-hidden');
                        } else {
                            filterEmptyRow.classList.add('is-hidden');
                        }
                    }
                });

                if (statusTextEl) {
                    statusTextEl.textContent = isFiltered
                        ? 'Menampilkan ' + visibleRowsCount + ' dari ' + totalRowsCount + ' transaksi'
                        : 'Menampilkan Semua Transaksi (' + totalRowsCount + ')';
                }

                const labaBersih = totalIncome - totalPurchase - totalWorker;
                const zakat = labaBersih > 0 ? labaBersih * (zakatPersen / 100) : 0;
                const labaSetelahZakat = labaBersih - zakat;
                let userProfit = 0;
                if (isInvestor) {
                    userProfit = labaSetelahZakat * shareFactor;
                } else {
                    userProfit = labaSetelahZakat > 0 ? labaSetelahZakat * shareFactor : 0;
                }

                if (summaryIncomeEl) summaryIncomeEl.textContent = formatRp(totalIncome);
                if (summaryPurchaseEl) summaryPurchaseEl.textContent = '- ' + formatRp(totalPurchase);
                if (summaryWorkerEl) summaryWorkerEl.textContent = '- ' + formatRp(totalWorker);
                if (summaryProfitEl) {
                    summaryProfitEl.textContent = (userProfit < 0 ? '- ' : '') + formatRp(Math.abs(userProfit));
                    summaryProfitEl.classList.toggle('text-success', userProfit >= 0);
                    summaryProfitEl.classList.toggle('text-danger', userProfit < 0);
                }
            }

            [dateFromEl, dateToEl, typeEl, proofEl].forEach(function (el) {
                if (el) el.addEventListener('change', applyFilters);
            });
            if (searchEl) {
                searchEl.addEventListener('input', applyFilters);
            }
            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (dateFromEl) dateFromEl.value = '';
                    if (dateToEl) dateToEl.value = '';
                    if (typeEl) typeEl.value = 'all';
                    if (proofEl) proofEl.value = 'all';
                    if (searchEl) searchEl.value = '';
                    applyFilters();
                });
            }

            // Initialize counter badge
            applyFilters();

            // Proof Detail Modal logic
            const proofModal = document.getElementById('proof-modal');
            const proofModalTitle = document.getElementById('proof-modal-title');
            const proofModalBody = document.getElementById('proof-modal-body');
            const closeModalBtn = document.getElementById('btn-close-proof-modal');

            function closeProofModal() {
                if (proofModal) {
                    proofModal.classList.remove('is-open');
                    proofModal.setAttribute('aria-hidden', 'true');
                }
            }

            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', closeProofModal);
            }
            if (proofModal) {
                proofModal.addEventListener('click', function (e) {
                    if (e.target === proofModal) closeProofModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeProofModal();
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
