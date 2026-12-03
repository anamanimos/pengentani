@extends('layouts.metronic')

@section('title', 'Pencatatan Pembelian')
@section('page_title')
    <div class="d-flex align-items-center flex-row">
        Pencatatan Pembelian & Pengeluaran
        <span id="auto-save-status" class="badge badge-light-success fw-bold fs-7 ms-3">
            <i class="fas fa-check-circle text-success me-1"></i> <span class="status-text">Tersimpan Otomatis</span>
        </span>
    </div>
@endsection

@section('page_actions')
    <button type="button" id="btn-show-alert" class="btn btn-icon btn-secondary btn-sm me-3 d-none" data-bs-toggle="tooltip" title="Cara Penggunaan">
        <i class="ki-duotone ki-information-5 fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
    </button>
    
    <!-- Auto-save Toggle -->
    <div class="d-flex align-items-center me-3">
        <div class="form-check form-switch form-check-custom form-check-solid">
            <input class="form-check-input h-20px w-35px" type="checkbox" id="auto-save-toggle" checked />
            <label class="form-check-label fw-bold text-gray-700 fs-7 ms-2" for="auto-save-toggle">Auto Simpan</label>
        </div>
    </div>
    
    <button type="button" class="btn btn-primary btn-sm me-3 d-none" id="btn-manual-save">
        <i class="fas fa-save me-1"></i> Simpan
    </button>

    <div class="btn-group">
        <a href="{{ route('purchase-categories.index') }}" class="btn btn-icon btn-secondary btn-sm" data-bs-toggle="tooltip" title="Kelola Kategori">
            <i class="ki-duotone ki-category fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
        </a>
        <a href="{{ route('stores.index') }}" class="btn btn-icon btn-secondary btn-sm" data-bs-toggle="tooltip" title="Kelola Toko / Vendor">
            <i class="ki-duotone ki-shop fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
        </a>
        <button type="button" class="btn btn-icon btn-secondary btn-sm" onclick="document.getElementById('export-form').submit()" data-bs-toggle="tooltip" title="Ekspor Excel">
            <i class="ki-duotone ki-file-down fs-2"><span class="path1"></span><span class="path2"></span></i>
        </button>
        <button type="button" class="btn btn-icon btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#columnVisibilityModal" title="Tampilkan/Sembunyikan Kolom">
            <i class="ki-duotone ki-eye fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
        </button>
        <button type="button" class="btn btn-icon btn-secondary btn-sm" id="btn-toggle-fullscreen" data-bs-toggle="tooltip" title="Mode Layar Penuh">
            <i class="ki-duotone ki-maximize fs-2"><span class="path1"></span><span class="path2"></span></i>
        </button>
    </div>

    <!-- Hidden form for export -->
    <form id="export-form" action="{{ route('purchases.export') }}" method="GET" class="d-none">
        @if(request('pertanian_id'))
            <input type="hidden" name="pertanian_id" value="{{ request('pertanian_id') }}">
        @endif
    </form>
@endsection

@section('content')
<div class="alert alert-info d-flex align-items-center p-5 mb-5" id="usage-alert">
    <i class="ki-duotone ki-information fs-2hx text-info me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
    <div class="d-flex flex-column flex-grow-1 pe-8">
        <h4 class="mb-1 text-info">Cara Penggunaan</h4>
        <span>Sistem akan mengelompokkan barang belanja secara otomatis ke dalam satu Nota jika **Tanggal, Pertanian, Toko, dan No. Nota**-nya sama. Isi baris kosong di bawah tabel untuk mencatat barang belanjaan. Data otomatis tersimpan ketika Anda mengetik.</span>
    </div>
    <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" id="btn-close-alert">
        <i class="ki-duotone ki-cross fs-2x text-info"><span class="path1"></span><span class="path2"></span></i>
    </button>
</div>

<div class="position-relative" id="spreadsheet-wrapper">
    <!-- Fullscreen Header -->
    <div class="spreadsheet-fs-header d-none">
        <div class="d-flex align-items-center">
            <h5 class="m-0 fw-bold text-gray-800">Pencatatan Pembelian & Pengeluaran</h5>
            <span id="auto-save-status-fs" class="badge badge-light-success fw-bold fs-8 ms-3">
                <i class="fas fa-check-circle text-success me-1"></i> <span class="status-text text-success">Tersimpan Otomatis</span>
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Fullscreen Auto-save Toggle -->
            <div class="d-flex align-items-center me-2">
                <div class="form-check form-switch form-check-custom form-check-solid">
                    <input class="form-check-input h-20px w-35px" type="checkbox" id="auto-save-toggle-fs" checked />
                    <label class="form-check-label fw-bold text-gray-700 fs-7 ms-2" for="auto-save-toggle-fs">Auto Simpan</label>
                </div>
            </div>
            
            <button type="button" class="btn btn-primary btn-sm me-2 d-none" id="btn-manual-save-fs">
                <i class="fas fa-save me-1"></i> Simpan
            </button>

            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-icon btn-secondary" onclick="document.getElementById('export-form-fs').submit()" data-bs-toggle="tooltip" title="Ekspor Excel">
                    <i class="ki-duotone ki-file-down fs-2"><span class="path1"></span><span class="path2"></span></i>
                </button>
                <button type="button" class="btn btn-sm btn-icon btn-secondary d-none" id="btn-global-reset-filter-fs" data-bs-toggle="tooltip" title="Reset Filter">
                    <i class="ki-duotone ki-cross fs-2"><span class="path1"></span><span class="path2"></span></i>
                </button>
                <button type="button" class="btn btn-sm btn-icon btn-secondary" data-bs-toggle="modal" data-bs-target="#columnVisibilityModal" title="Tampilkan/Sembunyikan Kolom">
                    <i class="ki-duotone ki-eye fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                </button>
                <button type="button" class="btn btn-sm btn-icon btn-secondary" id="btn-exit-fullscreen" data-bs-toggle="tooltip" title="Keluar Fullscreen">
                    <i class="ki-duotone ki-arrow-down-left fs-2"><span class="path1"></span><span class="path2"></span></i>
                </button>
            </div>
            <!-- Hidden form for export fs -->
            <form id="export-form-fs" action="{{ route('purchases.export') }}" method="GET" class="d-none">
                @if(request('pertanian_id'))
                    <input type="hidden" name="pertanian_id" value="{{ request('pertanian_id') }}">
                @endif
            </form>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div id="active-filters-display" class="d-flex flex-wrap align-items-center gap-2">
            <!-- Filter badges will be injected here -->
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-light-danger d-none" id="btn-global-reset-filter">
                <i class="ki-duotone ki-cross fs-2"><span class="path1"></span><span class="path2"></span></i> Reset Semua Filter
            </button>
        </div>
    </div>
    <div id="spreadsheet" class="w-100 overflow-auto"></div>
    <div class="d-flex justify-content-end align-items-center p-4 bg-light border-top sticky-bottom z-index-1" id="spreadsheet-footer" style="bottom: 0;">
        <h4 class="m-0 text-gray-800">Total Pengeluaran: <span id="total-amount" class="text-danger fw-bolder ms-2">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span></h4>
    </div>
</div>

<!-- Modal Universal Filter -->
<div class="modal fade" id="universalFilterModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <div class="modal-body scroll-y pt-0 pb-15 px-5 px-xl-15">
                <div class="mb-13 text-center">
                    <h1 class="mb-3" id="filter-modal-title">Filter Kolom</h1>
                    <div class="text-muted fw-semibold fs-5">Pilih nilai untuk memfilter data tabel</div>
                </div>
                
                <input type="hidden" id="current-filter-col" value="">
                
                <div class="d-flex flex-column mb-8 filter-container d-none" id="filter-date-container">
                    <label class="fs-6 fw-semibold mb-2">Pilih Rentang Waktu</label>
                    <input class="form-control form-control-solid" placeholder="Pilih tanggal" id="filter-date-picker"/>
                </div>

                <div class="d-flex flex-column mb-8 filter-container d-none" id="filter-select-container">
                    <label class="fs-6 fw-semibold mb-2">Pilih Opsi</label>
                    <select class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih opsi..." id="filter-select-input" multiple="multiple">
                    </select>
                </div>

                <div class="d-flex flex-column mb-8 filter-container d-none" id="filter-text-container">
                    <label class="fs-6 fw-semibold mb-2">Pencarian Teks</label>
                    <input type="text" class="form-control form-control-solid" placeholder="Ketik kata kunci pencarian..." id="filter-text-input"/>
                </div>

                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-sm btn-light me-3" id="btn-reset-filter">Reset Filter</button>
                    <button type="button" class="btn btn-sm btn-primary" id="btn-apply-filter">Terapkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Column Visibility -->
<div class="modal fade" id="columnVisibilityModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered mw-400px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Atur Tampilan Kolom</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-duotone ki-cross fs-2x"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <div class="modal-body scroll-y pt-5 pb-5 px-5 px-xl-10" id="column-visibility-list">
                <!-- Checkboxes will be injected here dynamically -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
    <!-- Jspreadsheet CE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4/dist/jspreadsheet.min.css" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsuites@4/dist/jsuites.min.css" type="text/css" />
    <style>
        /* Fullscreen Mode */
        #spreadsheet-wrapper.fullscreen-mode {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 100vw !important;
            height: 100vh !important;
            z-index: 1040;
            background-color: var(--bs-body-bg, #fff);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        [data-bs-theme="dark"] #spreadsheet-wrapper.fullscreen-mode {
            background-color: #1e1e2d;
        }
        #spreadsheet-wrapper.fullscreen-mode .spreadsheet-fs-header {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            border-bottom: 1px solid var(--bs-border-color, #e4e6ef);
            background-color: var(--bs-body-bg, #fff);
            flex-shrink: 0;
        }
        [data-bs-theme="dark"] #spreadsheet-wrapper.fullscreen-mode .spreadsheet-fs-header {
            border-bottom-color: #2b2b40;
            background-color: #1e1e2d;
        }
        #spreadsheet-wrapper.fullscreen-mode #spreadsheet {
            flex: 1;
            overflow: auto;
        }
        #spreadsheet-wrapper.fullscreen-mode #spreadsheet-footer {
            flex-shrink: 0;
        }
        #spreadsheet-wrapper.fullscreen-mode #btn-toggle-fullscreen {
            display: none !important;
        }
        #spreadsheet-wrapper.fullscreen-mode #btn-global-reset-filter {
            display: none !important;
        }

        .jexcel > thead > tr:first-child > td {
            font-size: 14px;
            font-weight: 600;
            background-color: #f4f6fa;
            white-space: nowrap !important;
            vertical-align: middle;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
        .jexcel > tbody > tr > td {
            font-size: 13px;
        }

        /* Dark Mode overrides for Jspreadsheet */
        [data-bs-theme="dark"] .jexcel_container {
            background-color: #1e1e2d;
        }
        [data-bs-theme="dark"] .jexcel {
            background-color: #1e1e2d;
            color: #dbdbf4;
            border-color: #151521 !important;
        }
        [data-bs-theme="dark"] .jexcel td {
            border-color: #151521 !important;
        }
        [data-bs-theme="dark"] .jexcel > thead > tr:first-child > td {
            background-color: #2b2b40;
            color: #ffffff;
            border-bottom: 1px solid #151521 !important;
            border-right: 1px solid #151521 !important;
        }
        [data-bs-theme="dark"] .jexcel > tbody > tr > td {
            background-color: #1e1e2d;
            color: #dbdbf4;
            border-bottom: 1px solid #151521 !important;
            border-right: 1px solid #151521 !important;
        }
        [data-bs-theme="dark"] .jexcel > tbody > tr > td.jexcel_row {
            background-color: #2b2b40;
            color: #a1a5b7;
            border-right: 1px solid #151521 !important;
            border-bottom: 1px solid #151521 !important;
        }
        [data-bs-theme="dark"] .jexcel_selectall {
            background-color: #2b2b40;
            border-right: 1px solid #151521 !important;
            border-bottom: 1px solid #151521 !important;
        }
        [data-bs-theme="dark"] .jexcel .jexcel_selected {
            background-color: rgba(9, 132, 227, 0.25) !important;
            color: #ffffff !important;
        }
        [data-bs-theme="dark"] .jexcel input,
        [data-bs-theme="dark"] .jexcel select,
        [data-bs-theme="dark"] .jexcel textarea {
            background-color: #151521 !important;
            color: #ffffff !important;
        }

        /* Mobile Bottom Sheet Layout for jSuites Dropdown Searchbar */
        .jdropdown-searchbar.jdropdown-focus {
            position: fixed !important;
            top: 0px !important;
            left: 0px !important;
            width: 100% !important;
            height: 100% !important;
            background-color: transparent !important; /* Transparent wrapper to allow full-screen backdrop click */
            z-index: 9001 !important;
            overflow: hidden !important;
        }

        /* Show full screen backdrop */
        .jdropdown-searchbar.jdropdown-focus .jdropdown-backdrop {
            display: block !important;
            background-color: rgba(0, 0, 0, 0.4) !important;
        }

        /* Position the search header at the top of the 50vh bottom sheet (bottom: 50vh) */
        .jdropdown-searchbar.jdropdown-focus .jdropdown-container-header {
            position: absolute !important;
            bottom: 50vh !important; /* Duduk tepat di atas area setengah layar */
            top: auto !important;
            left: 0px !important;
            width: 100% !important;
            height: 56px !important;
            z-index: 9002 !important;
            padding: 10px !important;
            box-shadow: 0 -2px 10px rgba(0,0,0,.05) !important;
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            border-bottom: 1px solid #f1f3f9 !important;
        }

        .jdropdown-searchbar.jdropdown-focus .jdropdown-header {
            height: 36px !important;
            line-height: 36px !important;
            padding-left: 30px !important;
            padding-right: 60px !important;
            margin: 0px !important;
            width: calc(100% - 70px) !important; /* Make space for Done button */
            display: inline-block !important;
        }

        .jdropdown-searchbar.jdropdown-focus .jdropdown-close {
            position: absolute !important;
            top: 0px !important;
            right: 0px !important;
            height: 56px !important;
            line-height: 56px !important;
            padding: 0 15px !important;
            background-color: transparent !important;
            box-shadow: none !important;
        }

        /* Make container act as the bottom-sheet scrollable list */
        .jdropdown-searchbar.jdropdown-focus .jdropdown-container {
            position: absolute !important;
            bottom: 0px !important;
            top: auto !important;
            left: 0px !important;
            width: 100% !important;
            height: 50vh !important; /* Setengah layar */
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.15) !important;
            overflow-y: auto !important;
            display: block !important;
            margin-top: 0px !important;
            border-top-left-radius: 0px !important; /* Header has the rounded corners now */
            border-top-right-radius: 0px !important;
        }

        /* Make the content list scrollable inside the bottom sheet */
        .jdropdown-searchbar.jdropdown-focus .jdropdown-content {
            height: 100% !important;
            max-height: none !important;
            overflow-y: auto !important;
            margin-top: 0px !important;
            padding-bottom: 20px !important;
        }

        /* Mobile Bottom Sheet Layout for JSuites standard picker */
        .jdropdown-picker.jdropdown-focus .jdropdown-container {
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            box-shadow: 0px -5px 15px rgba(0, 0, 0, 0.15) !important;
            height: 40vh !important;
            overflow: hidden !important;
        }
        .jdropdown-picker.jdropdown-focus .jdropdown-content {
            height: 100% !important;
            max-height: none !important;
            overflow-y: auto !important;
        }

        .jdropdown-default .jdropdown-container {
            z-index: 9000 !important;
            min-width: 240px !important;
            max-width: calc(100vw - 24px) !important;
        }

        .jdropdown-container,
        .jdropdown-picker,
        .jdropdown-picker .jdropdown-container,
        .jdropdown-searchbar {
            background-color: #ffffff !important;
            color: #181C32 !important;
        }
        .jdropdown-searchbar.jdropdown-focus {
            background-color: transparent !important;
            color: #181C32 !important;
        }

        .jdropdown-header,
        .jdropdown-picker .jdropdown-header,
        .jdropdown-container-header,
        .jdropdown-searchbar.jdropdown-focus .jdropdown-container-header {
            background-color: #ffffff !important;
            color: #181C32 !important;
            border-bottom: 1px solid #f1f3f9 !important;
        }

        .jdropdown-content,
        .jdropdown-picker .jdropdown-content,
        .jdropdown-searchbar.jdropdown-focus .jdropdown-content {
            background-color: #ffffff !important;
        }

        .jdropdown-item,
        .jdropdown-picker .jdropdown-item,
        .jdropdown-searchbar .jdropdown-item {
            background-color: #ffffff !important;
            color: #181C32 !important;
            border-bottom: 1px solid #f1f3f9 !important;
        }

        .jdropdown-item:hover,
        .jdropdown-cursor,
        .jdropdown-picker .jdropdown-cursor,
        .jdropdown-searchbar .jdropdown-cursor {
            background-color: #f1f3f9 !important;
            color: #181C32 !important;
        }

        .jdropdown-selected,
        .jdropdown-picker .jdropdown-selected,
        .jdropdown-searchbar .jdropdown-selected {
            background-color: #3e97ff !important;
            color: #ffffff !important;
        }

        .jdropdown-searchbar .jdropdown-group,
        .jdropdown-searchbar.jdropdown-focus .jdropdown-group {
            background-color: #ffffff !important;
        }

        .jdropdown-group-name,
        .jdropdown-picker .jdropdown-group-name,
        .jdropdown-searchbar .jdropdown-group-name {
            background-color: #f8f9fa !important;
            color: #5e6278 !important;
            border-top: 1px solid #f1f3f9 !important;
            border-bottom: 1px solid #f1f3f9 !important;
        }

        .jdropdown-picker .jdropdown-close,
        .jdropdown-searchbar .jdropdown-close {
            background-color: #ffffff !important;
            color: #3e97ff !important;
        }

        .jdropdown-container input,
        .jdropdown-searchbar input {
            background-color: #ffffff !important;
            color: #181C32 !important;
            border: 1px solid #e4e6ef !important;
        }

        /* Dark Mode */
        [data-bs-theme="dark"] .jdropdown-container,
        [data-bs-theme="dark"] .jdropdown-picker,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-container,
        [data-bs-theme="dark"] .jdropdown-searchbar {
            background-color: #1e1e2d !important;
            color: #dbdbf4 !important;
            border: 1px solid #2b2b40 !important;
        }
        [data-bs-theme="dark"] .jdropdown-searchbar.jdropdown-focus {
            background-color: transparent !important;
            color: #dbdbf4 !important;
            border: none !important;
        }

        [data-bs-theme="dark"] .jdropdown-header,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-header,
        [data-bs-theme="dark"] .jdropdown-container-header,
        [data-bs-theme="dark"] .jdropdown-searchbar.jdropdown-focus .jdropdown-container-header {
            background-color: #2b2b40 !important;
            color: #ffffff !important;
            border-bottom: 1px solid #151521 !important;
        }

        [data-bs-theme="dark"] .jdropdown-content,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-content,
        [data-bs-theme="dark"] .jdropdown-searchbar.jdropdown-focus .jdropdown-content {
            background-color: #1e1e2d !important;
        }

        [data-bs-theme="dark"] .jdropdown-item,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-item,
        [data-bs-theme="dark"] .jdropdown-searchbar .jdropdown-item {
            background-color: #1e1e2d !important;
            color: #dbdbf4 !important;
            border-bottom: 1px solid #151521 !important;
        }

        [data-bs-theme="dark"] .jdropdown-item:hover,
        [data-bs-theme="dark"] .jdropdown-cursor,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-cursor,
        [data-bs-theme="dark"] .jdropdown-searchbar .jdropdown-cursor {
            background-color: rgba(9, 132, 227, 0.15) !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .jdropdown-selected,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-selected,
        [data-bs-theme="dark"] .jdropdown-searchbar .jdropdown-selected {
            background-color: rgba(9, 132, 227, 0.25) !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .jdropdown-searchbar .jdropdown-group,
        [data-bs-theme="dark"] .jdropdown-searchbar.jdropdown-focus .jdropdown-group {
            background-color: #1e1e2d !important;
        }

        [data-bs-theme="dark"] .jdropdown-group-name,
        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-group-name,
        [data-bs-theme="dark"] .jdropdown-searchbar .jdropdown-group-name {
            background-color: #2b2b40 !important;
            color: #ffffff !important;
            border-top: 1px solid #151521 !important;
            border-bottom: 1px solid #151521 !important;
        }

        [data-bs-theme="dark"] .jdropdown-picker .jdropdown-close,
        [data-bs-theme="dark"] .jdropdown-searchbar .jdropdown-close {
            background-color: #2b2b40 !important;
            color: #3b82f6 !important;
        }

        [data-bs-theme="dark"] .jdropdown-container input,
        [data-bs-theme="dark"] .jdropdown-searchbar input {
            background-color: #151521 !important;
            color: #ffffff !important;
            border: 1px solid #2b2b40 !important;
        }
    </style>
@endpush

@push('scripts')
    <!-- Jspreadsheet CE -->
    <script src="https://cdn.jsdelivr.net/npm/jspreadsheet-ce@4/dist/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsuites@4/dist/jsuites.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize tooltips manually for buttons that toggle modals to avoid conflict
            $('[data-bs-target="#columnVisibilityModal"]').tooltip();
            $('[data-control="select2"]').select2();

            let dirtyRows = new Set();

            @php
                $pertanianData = $pertanians->map(fn($p) => ['id' => $p->id, 'name' => '[' . ($p->kebun->name ?? 'Tanpa Kebun') . '] - ' . $p->name])->toArray();
            @endphp
            
            let categories = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->toArray());
            categories.unshift({ id: 'NEW_CATEGORY', name: '+ Tambah Kategori Baru...' });
            
            let stores = @json($stores->map(fn($s) => ['id' => $s->id, 'name' => $s->name])->toArray());
            stores.unshift({ id: 'NEW_STORE', name: '+ Tambah Toko Baru...' });
            
            const proofsData = @json(isset($proofs) ? $proofs->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'url' => $p->url])->toArray() : []);
            
            const proofs = proofsData;
            const proofUrls = {};
            proofs.forEach(function(p) {
                proofUrls[p.id] = p.url;
            });

            let pertanians = @json($pertanianData);

            const initialData = @json($initialData);

            // Always add 10 empty rows at the bottom for easy data entry
            for (let i = 0; i < 10; i++) {
                initialData.push(['', '', '', '', '', '', '', '', '', '', '']);
            }

            function resolveDropdownId(sourceList, val) {
                if (val === null || val === undefined || val === '') return null;
                var list = Array.isArray(sourceList) ? sourceList : [];
                var strVal = String(val).trim();
                if (!strVal) return null;

                var byId = list.find(function(item) {
                    return item && String(item.id) === strVal;
                });
                if (byId) return byId.id;

                var lower = strVal.toLowerCase();
                var byExactName = list.find(function(item) {
                    return item && item.name && String(item.name).trim().toLowerCase() === lower;
                });
                if (byExactName) return byExactName.id;

                var byPrefix = list.find(function(item) {
                    return item && item.name && String(item.name).trim().toLowerCase().indexOf(lower) === 0;
                });
                if (byPrefix) return byPrefix.id;

                return undefined;
            }

            function resolveProofId(val) {
                var sourceList = (spreadsheet && spreadsheet.options && spreadsheet.options.columns[10] && spreadsheet.options.columns[10].source)
                    ? spreadsheet.options.columns[10].source
                    : proofs;
                return resolveDropdownId(sourceList, val);
            }

            function parseQty(val) {
                if (val === null || val === undefined || val === '') return null;
                if (typeof val === 'number') return isNaN(val) ? null : val;
                var s = String(val).trim().replace(/\s/g, '');
                if (!s) return null;
                if (s.indexOf(',') !== -1 && s.indexOf('.') !== -1) {
                    if (s.lastIndexOf(',') > s.lastIndexOf('.')) {
                        s = s.replace(/\./g, '').replace(',', '.');
                    } else {
                        s = s.replace(/,/g, '');
                    }
                } else if (s.indexOf(',') !== -1) {
                    s = s.replace(',', '.');
                }
                var num = parseFloat(s);
                return isNaN(num) ? null : num;
            }

            function updateTotalAndRow() {
                if (!spreadsheet) return;
                let data = spreadsheet.getData();
                let tbody = spreadsheet.tbody || document.querySelector('#spreadsheet > div > table > tbody');
                let total = 0;
                for(let i=0; i<data.length; i++) {
                     let isSoftDeleted = false;
                     if (!data[i][1] && !data[i][2] && !data[i][5] && !data[i][6] && !data[i][7] && !data[i][8]) {
                         isSoftDeleted = true;
                     }

                     let qty = parseQty(data[i][7]);
                     let priceStr = data[i][8] !== null && data[i][8] !== '' ? String(data[i][8]).replace(/[^0-9.-]/g, '') : '0';
                     let price = parseFloat(priceStr);
                     
                     if(qty !== null && !isNaN(qty) && !isNaN(price)) {
                         let rowTotal = Math.round(qty * price);
                         let currentTotalStr = data[i][9] !== null && data[i][9] !== '' ? String(data[i][9]).replace(/[^0-9.-]/g, '') : '0';
                         let currentTotal = parseFloat(currentTotalStr);
                         if(Math.abs(currentTotal - rowTotal) > 0.001) {
                             spreadsheet.setValueFromCoords(9, i, rowTotal, true);
                         }
                         
                         if (!isSoftDeleted) {
                             let tr = tbody ? tbody.querySelector('tr[data-y="' + i + '"]') : null;
                             if (!tr || (tr.style.display !== 'none' && !tr.classList.contains('jexcel_row_hidden') && !tr.classList.contains('jss_row_hidden'))) {
                                 total += rowTotal;
                             }
                         }
                     }
                 }
                 $('#total-amount').text('Rp ' + new Intl.NumberFormat('id-ID').format(total));
             }

             let lastEditionStartTime = 0;

             var spreadsheet = jspreadsheet(document.getElementById('spreadsheet'), {
                 data: initialData,
                 tableOverflow: true,
                 oneditionstart: function() {
                     lastEditionStartTime = Date.now();
                     setTimeout(function() {
                         var openCont = document.querySelector('.jdropdown-default.jdropdown-focus .jdropdown-container');
                         if (openCont) {
                             var rect = openCont.getBoundingClientRect();
                             if (rect.right > window.innerWidth - 12) {
                                 openCont.style.left = Math.max(12, window.innerWidth - rect.width - 12) + 'px';
                             }
                         }
                     }, 0);
                 },
                 onbeforepaste: function(instance, data, x, y) {
                    var sheetInstance = instance.jexcel || instance.jspreadsheet || spreadsheet;
                    if (!data) return data;
                    
                    var isString = typeof data === 'string';
                    var rows = isString ? data.split(/\r?\n/) : data;
                    var processedData = [];

                    for (var row = 0; row < rows.length; row++) {
                        var cols = isString ? rows[row].split('\t') : rows[row];
                        if (isString && cols.length === 1 && cols[0] === '') continue; // skip empty trailing row

                        var processedCols = [];
                        for (var col = 0; col < cols.length; col++) {
                            var targetCol = parseInt(x) + col;
                            var colOptions = sheetInstance.options.columns[targetCol];
                            var val = String(cols[col]);

                            if (colOptions && colOptions.type === 'numeric') {
                                // Strip Rp, IDR, spaces
                                val = val.replace(/Rp|IDR/gi, '').trim();
                                
                                // Determine decimal separator
                                var cleanVal = val;
                                if (val.includes('.') && val.includes(',')) {
                                    var lastDot = val.lastIndexOf('.');
                                    var lastComma = val.lastIndexOf(',');
                                    if (lastComma > lastDot) {
                                        cleanVal = val.replace(/\./g, '').replace(',', '.');
                                    } else {
                                        cleanVal = val.replace(/,/g, '');
                                    }
                                } else if (val.includes(',')) {
                                    if (val.match(/,\d{1,2}$/)) cleanVal = val.replace(',', '.');
                                    else cleanVal = val.replace(/,/g, '');
                                } else if (val.includes('.')) {
                                    if (val.match(/\.\d{1,2}$/)) cleanVal = val;
                                    else cleanVal = val.replace(/\./g, '');
                                }

                                var num = parseFloat(cleanVal);
                                if (!isNaN(num)) {
                                    if (targetCol === 7) {
                                        val = (Math.round(num * 100) / 100).toString().replace('.', ',');
                                    } else {
                                        val = Math.round(num).toString();
                                    }
                                }
                            } else if (colOptions && colOptions.type === 'dropdown' && colOptions.source) {
                                var matchedDropdownId = resolveDropdownId(colOptions.source, val);
                                if (matchedDropdownId !== undefined && matchedDropdownId !== null) {
                                    val = String(matchedDropdownId);
                                } else if (targetCol === 10) {
                                    val = '';
                                }
                            }
                            processedCols.push(val);
                        }
                        processedData.push(isString ? processedCols.join('\t') : processedCols);
                    }
                    
                    return isString ? processedData.join('\n') : processedData;
                },
                 onselection: function(instance, x1, y1, x2, y2, origin) {
                     var sheetInstance = instance.jexcel || instance.jspreadsheet || spreadsheet;
                     handleSelection(sheetInstance, x1, y1, x2, y2);
                 },
                 tableHeight: '70vh',
                tableWidth: '100%',
                search: false,
                columns: [
                    { type: 'hidden', title: 'ID' }, // 0
                    { type: 'calendar', title: 'Tanggal <span class="text-danger">*</span>', width: 120, options: { format: 'YYYY-MM-DD' } }, // 1
                    { type: 'dropdown', title: 'Pertanian <span class="text-danger">*</span>', width: 220, source: pertanians, autocomplete: true }, // 2
                    { type: 'dropdown', title: 'Toko / Vendor', width: 180, source: stores, autocomplete: true }, // 3
                    { type: 'dropdown', title: 'Kategori Barang', width: 150, source: categories, autocomplete: true }, // 4
                    { type: 'text', title: 'Nama Barang / Deskripsi', width: 220 }, // 5
                    { type: 'text', title: 'Key', width: 130 }, // 6
                    { type: 'numeric', title: 'Qty', width: 80, allowEmpty: true }, // 7
                    { type: 'numeric', title: 'Harga Satuan (Rp)', width: 130, mask: '#,##0' }, // 8
                    { type: 'numeric', title: 'Total (Rp)', width: 150, mask: '#,##0', readOnly: true }, // 9
                    { type: 'dropdown', title: 'Bukti Transaksi', width: 250, source: proofs, autocomplete: true } // 10
                ],
                updateTable: function(instance, cell, col, row, val, label, cellName) {
                    if (col == 10 && val && proofUrls[val]) {
                        cell.innerHTML = '<span onclick="openLightbox(event, \'' + proofUrls[val] + '\')" class="cursor-pointer me-2" title="Lihat Bukti"><i class="ki-duotone ki-eye text-primary fs-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i></span> ' + label;
                    }
                },
                onload: function() {
                    setTimeout(function() {
                        var headers = $('#spreadsheet .jexcel > thead > tr:first-child > td[data-x]');
                        if (headers.length === 0) {
                            headers = $('#spreadsheet > div > table > thead > tr:first-child > td[data-x]');
                        }
                        headers.each(function() {
                            var colIndex = parseInt($(this).attr('data-x'));
                            if (colIndex > 0 && colIndex < spreadsheet.options.columns.length) {
                                var originalTitle = spreadsheet.options.columns[colIndex].title;
                                var iconHtml = ' <i class="ki-duotone ki-filter ms-2 custom-filter-icon text-gray-500" data-col="'+colIndex+'" style="cursor: pointer;" onclick="openUniversalFilter(event, '+colIndex+')"><span class="path1"></span><span class="path2"></span></i>';
                                $(this).html(originalTitle + iconHtml);
                            }
                        });
                        applyAllFilters();
                        applyHiddenColumns();
                        updateTotalAndRow();
                        
                        // Scroll to bottom (WhatsApp style) robustly for lazy loading
                        var contentDiv = document.querySelector('.jexcel_content');
                        if (contentDiv) {
                            var scrollAttempts = 0;
                            var scrollInterval = setInterval(function() {
                                contentDiv.scrollTop = contentDiv.scrollHeight + 10000;
                                scrollAttempts++;
                                if (scrollAttempts > 8) clearInterval(scrollInterval);
                            }, 150);
                        }
                    }, 100);
                },
                minDimensions: [11, {{ count($initialData) > 20 ? count($initialData) + 10 : 30 }}],
                defaultColAlign: 'left',
                lazyLoading: false,
                allowInsertRow: true,
                allowManualInsertRow: true,
                allowInsertColumn: false,
                onchange: function(instance, cell, x, y, value) {
                    if (x == 3 && value === 'NEW_STORE') {
                        // Revert cell value temporarily while waiting for prompt
                        spreadsheet.setValueFromCoords(x, y, '', true);
                        Swal.fire({
                            title: 'Tambah Toko Baru',
                            input: 'text',
                            inputPlaceholder: 'Masukkan nama toko / vendor baru...',
                            showCancelButton: true,
                            confirmButtonText: 'Simpan',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed && result.value) {
                                $.post('{{ route("purchases.ajax-store") }}', { name: result.value, _token: '{{ csrf_token() }}' }, function(res) {
                                    stores.push({ id: res.id, name: res.name });
                                    spreadsheet.options.columns[3].source = stores;
                                    spreadsheet.setValueFromCoords(x, y, res.id, true);
                                    updateTotalAndRow();
                                    autoSave();
                                });
                            }
                        });
                    } else if (x == 4 && value === 'NEW_CATEGORY') {
                        // Revert cell value temporarily while waiting for prompt
                        spreadsheet.setValueFromCoords(x, y, '', true);
                        Swal.fire({
                            title: 'Tambah Kategori Baru',
                            input: 'text',
                            inputPlaceholder: 'Masukkan nama kategori baru...',
                            showCancelButton: true,
                            confirmButtonText: 'Simpan',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed && result.value) {
                                $.post('{{ route("purchases.ajax-category") }}', { name: result.value, _token: '{{ csrf_token() }}' }, function(res) {
                                    categories.push({ id: res.id, name: res.name });
                                    spreadsheet.options.columns[4].source = categories;
                                    spreadsheet.setValueFromCoords(x, y, res.id, true);
                                    updateTotalAndRow();
                                    autoSave();
                                });
                            }
                        });
                    } else if (x == 10 && value !== null && value !== '') {
                        var resolvedProofOnEdit = resolveProofId(value);
                        if (resolvedProofOnEdit === undefined) {
                            spreadsheet.setValueFromCoords(10, y, '', true);
                            var proofListNow = (spreadsheet.options && spreadsheet.options.columns[10] && spreadsheet.options.columns[10].source) || proofs;
                            if (!proofListNow || proofListNow.length === 0) {
                                toastr.warning('Daftar Bukti Transaksi masih kosong. Unggah bukti terlebih dahulu di menu Bukti Transaksi.');
                            } else {
                                toastr.warning('Bukti transaksi "' + value + '" tidak ditemukan. Pilih dari daftar dropdown yang tersedia.');
                            }
                        } else if (String(resolvedProofOnEdit) !== String(value)) {
                            spreadsheet.setValueFromCoords(10, y, resolvedProofOnEdit, true);
                        }
                        updateTotalAndRow();
                    } else {
                        if (x == 7 || x == 8) {
                            var sheetInstance = instance.jexcel || instance.jspreadsheet || spreadsheet;
                            var qty = sheetInstance.getValueFromCoords(7, y);
                            var price = sheetInstance.getValueFromCoords(8, y);
                            var qVal = parseQty(qty) || 0;
                            var pClean = price !== null && price !== '' ? String(price).replace(/[^0-9.-]/g, '') : '0';
                            var pVal = parseFloat(pClean) || 0;
                            sheetInstance.setValueFromCoords(9, y, Math.round(qVal * pVal), true);
                        }
                        updateTotalAndRow();
                    }
                    dirtyRows.add(parseInt(y));
                    autoSave();

                    // Auto insert row if last row is filled
                    var sheetInstance = instance.jexcel || instance.jspreadsheet || spreadsheet;
                    var totalRows = sheetInstance.options.data.length;
                    if (parseInt(y) === totalRows - 1) {
                        var rowData = sheetInstance.getRowData(y);
                        var hasData = false;
                        for (var i = 1; i < rowData.length; i++) {
                            if (rowData[i] !== null && rowData[i] !== '') {
                                hasData = true;
                                break;
                            }
                        }
                        if (hasData) {
                            sheetInstance.insertRow(5);
                        }
                    }
                },
                oninsertrow: function() {
                    updateTotalAndRow();
                    autoSave();
                },
                 onbeforedeleterow: function(instance, rowNumber) {
                    var id = spreadsheet.getValueFromCoords(0, rowNumber);
                    if (id) {
                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: 'Data pembelian ini akan dihapus secara permanen dari database.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal',
                            customClass: {
                                confirmButton: 'btn btn-danger',
                                cancelButton: 'btn btn-light'
                            }
                        }).then(function(result) {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: '{{ url("console/purchases") }}/' + id,
                                    type: 'POST',
                                    data: {
                                        _method: 'DELETE',
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: function() {
                                        spreadsheet.options.onbeforedeleterow = null;
                                        spreadsheet.deleteRow(rowNumber);
                                        spreadsheet.options.onbeforedeleterow = purchaseBeforeDeleteRow;
                                        updateTotalAndRow();
                                        toastr.success('Data pembelian berhasil dihapus.');
                                    },
                                    error: function() {
                                        toastr.error('Gagal menghapus data di database. Harap muat ulang halaman.');
                                    }
                                });
                            }
                        });
                    } else {
                        setTimeout(function() {
                            spreadsheet.options.onbeforedeleterow = null;
                            spreadsheet.deleteRow(rowNumber);
                            spreadsheet.options.onbeforedeleterow = purchaseBeforeDeleteRow;
                            updateTotalAndRow();
                        }, 0);
                    }
                    return false;
                },
                ondeleterow: function(instance, rowNumber, numOfRows, rowDOMElement, rowData) {
                    updateTotalAndRow();
                }
            });

            // Prevent jexcel scrollControls from immediately closing dropdowns on right/bottom edge cells
            if (typeof spreadsheet.scrollControls === 'function') {
                var origPurchaseScrollControls = spreadsheet.scrollControls;
                spreadsheet.scrollControls = function(e) {
                    if (spreadsheet.edition && (Date.now() - lastEditionStartTime < 450)) {
                        if (typeof spreadsheet.wheelControls === 'function') spreadsheet.wheelControls();
                        return;
                    }
                    if (spreadsheet.edition && document.activeElement && document.activeElement.classList && document.activeElement.classList.contains('jdropdown-header')) {
                        if (typeof spreadsheet.wheelControls === 'function') spreadsheet.wheelControls();
                        return;
                    }
                    return origPurchaseScrollControls.call(this, e);
                };
            }

            var purchaseBeforeDeleteRow = spreadsheet.options.onbeforedeleterow;

            // Intercept keyboard delete / backspace to prevent browser's native confirm
            document.addEventListener('keydown', function(e) {
                if ((e.which === 46 || e.which === 8) && spreadsheet && spreadsheet.selectedRow !== null && spreadsheet.selectedRow !== undefined && spreadsheet.selectedRow !== false) {
                    e.preventDefault();
                    e.stopPropagation();
                    var selectedRows = spreadsheet.getSelectedRows(true);
                    if (selectedRows && selectedRows.length > 0) {
                        var rowsToDelete = [...selectedRows].sort(function(a, b) { return b - a; });
                        rowsToDelete.forEach(function(rowNum) {
                            spreadsheet.deleteRow(parseInt(rowNum));
                        });
                    }
                }
            }, true);

            updateTotalAndRow();

            let debounceTimer;

            function updateSaveStatus(status, errorMsg) {
                let statusHtml = '';
                let badgeClass = '';
                
                if (status === 'saving') {
                    statusHtml = '<i class="fas fa-spinner fa-spin text-warning me-1"></i> Menyimpan...';
                    badgeClass = 'badge-light-warning';
                } else if (status === 'saved') {
                    statusHtml = '<i class="fas fa-check-circle text-success me-1"></i> <span class="status-text text-success">Tersimpan Otomatis</span>';
                    badgeClass = 'badge-light-success';
                } else if (status === 'saved_manual') {
                    statusHtml = '<i class="fas fa-check-circle text-success me-1"></i> <span class="status-text text-success">Tersimpan</span>';
                    badgeClass = 'badge-light-success';
                } else if (status === 'incomplete') {
                    statusHtml = '<i class="fas fa-info-circle text-warning me-1"></i> <span class="status-text text-warning">Menunggu Data Lengkap</span>';
                    badgeClass = 'badge-light-warning';
                } else if (status === 'unsaved') {
                    statusHtml = '<i class="fas fa-exclamation-circle text-primary me-1"></i> <span class="status-text text-primary">Belum Disimpan (Manual)</span>';
                    badgeClass = 'badge-light-primary';
                } else if (status === 'error') {
                    statusHtml = '<i class="fas fa-exclamation-circle text-danger me-1"></i> <span class="status-text text-danger">' + (errorMsg || 'Gagal menyimpan') + '</span>';
                    badgeClass = 'badge-light-danger';
                }

                $('#auto-save-status').html(statusHtml).removeClass('badge-light-success badge-light-danger badge-light-warning badge-light-primary d-none').addClass(badgeClass);
                $('#auto-save-status-fs').html(statusHtml).removeClass('badge-light-success badge-light-danger badge-light-warning badge-light-primary d-none').addClass(badgeClass);
            }

            function autoSave() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    if (!spreadsheet) return;
                    
                    if (!$('#auto-save-toggle').is(':checked')) {
                        updateSaveStatus('unsaved');
                        return;
                    }
                    
                    performSave();
                }, 1500);
            }

            function performSave(callback) {
                if (dirtyRows.size === 0) {
                    if (callback) callback(true);
                    return;
                }

                var data = spreadsheet.getData();
                var validData = [];
                var hasIncompleteRow = false;
                var styles = {};

                for (let i of dirtyRows) {
                    if (i >= data.length) continue;
                    var row = data[i];

                    var pertanianVal = row[2];
                    if (!pertanianVal) {
                        var cellEl = spreadsheet.getCell(jspreadsheet.helpers.getColumnNameFromCoords(2, i));
                        if (cellEl && cellEl.innerText.trim() !== '') pertanianVal = cellEl.innerText.trim();
                    }

                    var storeVal = row[3];
                    if (!storeVal) {
                        var cellStore = spreadsheet.getCell(jspreadsheet.helpers.getColumnNameFromCoords(3, i));
                        if (cellStore && cellStore.innerText.trim() !== '') storeVal = cellStore.innerText.trim();
                    }
                    var storeStr = (storeVal !== null && storeVal !== undefined) ? String(storeVal) : '';
                    if (storeStr && (storeStr === 'NEW_STORE' || storeStr.indexOf('+ Tambah') !== -1 || storeStr.indexOf('...') !== -1 || storeStr.length > 60)) {
                        storeVal = '';
                    }

                    var categoryVal = row[4];
                    if (!categoryVal) {
                        var cellCat = spreadsheet.getCell(jspreadsheet.helpers.getColumnNameFromCoords(4, i));
                        if (cellCat && cellCat.innerText.trim() !== '') categoryVal = cellCat.innerText.trim();
                    }
                    var categoryStr = (categoryVal !== null && categoryVal !== undefined) ? String(categoryVal) : '';
                    if (categoryStr && (categoryStr === 'NEW_CATEGORY' || categoryStr.indexOf('+ Tambah') !== -1 || categoryStr.indexOf('...') !== -1 || categoryStr.length > 60)) {
                        categoryVal = '';
                    }

                    var hasAnyData = false;
                    for (var j = 1; j < row.length; j++) {
                        if (row[j] !== null && row[j] !== '') {
                            hasAnyData = true;
                            break;
                        }
                    }

                    var requiredCols = [1, 2, 4]; // Tanggal, Pertanian, Kategori

                    if (row[0] || (row[1] && pertanianVal && categoryVal)) {
                        if (!row[1] || !pertanianVal || !categoryVal) {
                            hasIncompleteRow = true;
                            requiredCols.forEach(function(colIdx) {
                                if (!row[colIdx]) styles[jspreadsheet.helpers.getColumnNameFromCoords(colIdx, i)] = 'background-color: #f1416c !important; color: white !important;';
                                else styles[jspreadsheet.helpers.getColumnNameFromCoords(colIdx, i)] = '';
                            });
                        } else {
                            requiredCols.forEach(function(colIdx) {
                                styles[jspreadsheet.helpers.getColumnNameFromCoords(colIdx, i)] = '';
                            });
                        }

                        let cleanTotal = row[9];
                        if (typeof cleanTotal === 'string') cleanTotal = cleanTotal.replace(/,/g, '');

                        let proofVal = row[10] || null;
                        if (proofVal !== null) {
                            let resolvedProofForSave = resolveProofId(proofVal);
                            if (resolvedProofForSave === undefined) {
                                spreadsheet.setValueFromCoords(10, i, '', true);
                                proofVal = null;
                            } else {
                                proofVal = resolvedProofForSave;
                            }
                        }

                        validData.push({
                            index: i,
                            id: row[0] || null,
                            date: row[1] || null,
                            pertanian_id: pertanianVal || null,
                            store_id: storeVal || null,
                            category_id: categoryVal || null,
                            description: row[5] || null,
                            key: row[6] || null,
                            qty: row[7] !== "" && row[7] !== null ? parseQty(row[7]) : null,
                            unit_price: row[8] !== "" && row[8] !== null ? row[8] : null,
                            total_price: cleanTotal,
                            transaction_proof_id: proofVal
                        });
                    } else if (hasAnyData) {
                        hasIncompleteRow = true;
                        requiredCols.forEach(function(colIdx) {
                            if (!row[colIdx]) styles[jspreadsheet.helpers.getColumnNameFromCoords(colIdx, i)] = 'background-color: #f1416c !important; color: white !important;';
                            else styles[jspreadsheet.helpers.getColumnNameFromCoords(colIdx, i)] = '';
                        });
                    }
                }

                spreadsheet.setStyle(styles);

                if (validData.length === 0) {
                    if (hasIncompleteRow) {
                        updateSaveStatus('incomplete');
                    }
                    if (callback) callback(false);
                    return;
                }

                updateSaveStatus('saving');

                $.ajax({
                    url: '{{ route("purchases.store") }}',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        _token: '{{ csrf_token() }}',
                        data: validData
                    }),
                    success: function(response) {
                        if (response.savedData) {
                            for (var j = 0; j < response.savedData.length; j++) {
                                var gridRowIndex = response.savedData[j].index;
                                var newId = response.savedData[j].id;
                                var currentId = spreadsheet.getValueFromCoords(0, gridRowIndex);
                                if (!currentId) {
                                    spreadsheet.setValueFromCoords(0, gridRowIndex, newId, true);
                                }
                                dirtyRows.delete(gridRowIndex);
                            }
                        }

                        if (hasIncompleteRow) {
                            updateSaveStatus('incomplete');
                        } else {
                            if ($('#auto-save-toggle').is(':checked')) {
                                updateSaveStatus('saved');
                            } else {
                                updateSaveStatus('saved_manual');
                            }
                        }
                        if (callback) callback(true);
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Gagal menyimpan';
                        updateSaveStatus('error', msg);
                        if (callback) callback(false);
                    }
                });
            }

            // Sync Auto-save Toggle
            $('#auto-save-toggle, #auto-save-toggle-fs').change(function() {
                let isChecked = $(this).is(':checked');
                $('#auto-save-toggle, #auto-save-toggle-fs').prop('checked', isChecked);
                
                try {
                    localStorage.setItem('purchases_auto_save', isChecked ? 'true' : 'false');
                } catch(e) {}

                if (isChecked) {
                    $('#btn-manual-save, #btn-manual-save-fs').addClass('d-none');
                    performSave();
                } else {
                    $('#btn-manual-save, #btn-manual-save-fs').removeClass('d-none');
                    updateSaveStatus('unsaved');
                }
            });

            // Manual Save Button Click
            $('#btn-manual-save, #btn-manual-save-fs').click(function() {
                let btn = $(this);
                btn.prop('disabled', true);
                performSave(function(success) {
                    btn.prop('disabled', false);
                });
            });

            // Cek local storage saat load
            try {
                let autoSaveStored = localStorage.getItem('purchases_auto_save');
                if (autoSaveStored === 'false') {
                    $('#auto-save-toggle, #auto-save-toggle-fs').prop('checked', false);
                    $('#btn-manual-save, #btn-manual-save-fs').removeClass('d-none');
                    setTimeout(function() { updateSaveStatus('unsaved'); }, 200);
                } else {
                    $('#auto-save-toggle, #auto-save-toggle-fs').prop('checked', true);
                    $('#btn-manual-save, #btn-manual-save-fs').addClass('d-none');
                }
            } catch(e) {}

            if (localStorage.getItem('hideUsageAlert') === 'true') {
                $('#usage-alert').removeClass('d-flex').addClass('d-none');
                $('#btn-show-alert').removeClass('d-none');
            }

            $('#btn-close-alert').click(function() {
                $('#usage-alert').removeClass('d-flex').addClass('d-none');
                $('#btn-show-alert').removeClass('d-none');
                localStorage.setItem('hideUsageAlert', 'true');
            });

            $('#btn-show-alert').click(function() {
                $('#usage-alert').removeClass('d-none').addClass('d-flex');
                $('#btn-show-alert').addClass('d-none');
                localStorage.removeItem('hideUsageAlert');
            });

            setInterval(function() {
                $.get('{{ route("purchases.ajax-dropdowns") }}', function(res) {
                    if (spreadsheet) {
                        stores = res.stores;
                        stores.unshift({ id: 'NEW_STORE', name: '+ Tambah Toko Baru...' });
                        categories = res.categories;
                        categories.unshift({ id: 'NEW_CATEGORY', name: '+ Tambah Kategori Baru...' });
                        spreadsheet.options.columns[3].source = stores;
                        spreadsheet.options.columns[4].source = categories;

                        if (res.proofs) {
                            spreadsheet.options.columns[10].source = res.proofs;
                            res.proofs.forEach(function(p) {
                                proofUrls[p.id] = p.url;
                            });
                        }
                    }
                });
            }, 5000);

            // Column Visibility Logic
            let hiddenColumns = [];
            try {
                if (localStorage.getItem('purchases_hidden_cols') && !localStorage.getItem('purchases_hidden_cols_v2')) {
                    localStorage.removeItem('purchases_hidden_cols');
                }
                const storedCols = localStorage.getItem('purchases_hidden_cols_v2');
                if (storedCols) hiddenColumns = JSON.parse(storedCols);
            } catch(e) {}

            function applyHiddenColumns() {
                let html = '';
                for (let i = 1; i < spreadsheet.options.columns.length; i++) {
                    let col = spreadsheet.options.columns[i];
                    let cleanTitle = col.title.replace(/<[^>]*>?/gm, '').trim();
                    let isChecked = !hiddenColumns.includes(i) ? 'checked' : '';
                    
                    if (hiddenColumns.includes(i)) {
                        spreadsheet.hideColumn(i);
                    }

                    html += `
                    <div class="d-flex align-items-center mb-4">
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input col-vis-toggle" type="checkbox" value="${i}" id="col_vis_${i}" ${isChecked} />
                            <label class="form-check-label fw-semibold text-gray-700 cursor-pointer" for="col_vis_${i}">
                                ${cleanTitle}
                            </label>
                        </div>
                    </div>`;
                }
                $('#column-visibility-list').html(html);

                $('.col-vis-toggle').change(function() {
                    let cIdx = parseInt($(this).val());
                    if ($(this).is(':checked')) {
                        spreadsheet.showColumn(cIdx);
                        hiddenColumns = hiddenColumns.filter(c => c !== cIdx);
                    } else {
                        spreadsheet.hideColumn(cIdx);
                        if (!hiddenColumns.includes(cIdx)) hiddenColumns.push(cIdx);
                    }
                    try {
                        localStorage.setItem('purchases_hidden_cols_v2', JSON.stringify(hiddenColumns));
                    } catch(e) {}
                });
            }

            // Filter Logic
            let universalFilterModal = new bootstrap.Modal(document.getElementById('universalFilterModal'));
             let activeFilters = {};
             let stored = null;
             try {
                 stored = localStorage.getItem('purchases_filters');
                 if (stored) {
                     activeFilters = JSON.parse(stored);
                 }
             } catch (e) {
                 console.error('Failed to load activeFilters:', e);
             }

             if (!stored) {
                 let now = new Date();
                 let y = now.getFullYear();
                 let m = now.getMonth();
                 activeFilters['1'] = [new Date(y, m, 1), new Date(y, m + 1, 0)];
             }
            let datePicker = flatpickr("#filter-date-picker", {
                mode: "range",
                dateFormat: "Y-m-d",
                inline: true
            });

            window.openUniversalFilter = function(e, colIndex) {
                e.stopPropagation();
                $('#current-filter-col').val(colIndex);
                var column = spreadsheet.options.columns[colIndex];
                var cleanTitle = column.title.replace(/<[^>]*>?/gm, '').trim();
                $('#filter-modal-title').html('Filter ' + cleanTitle);
                $('.filter-container').addClass('d-none');
                let currentVal = activeFilters[colIndex] || null;

                if (column.type === 'calendar') {
                    $('#filter-date-container').removeClass('d-none');
                    if (currentVal) datePicker.setDate(currentVal);
                    else datePicker.clear();
                } else if (column.type === 'dropdown') {
                    $('#filter-select-container').removeClass('d-none');
                    var select = $('#filter-select-input');
                    select.empty();
                    var source = column.source;
                    if(source) {
                        source.forEach(function(item) {
                            var id = typeof item === 'object' ? item.id : item;
                            var name = typeof item === 'object' ? item.name : item;
                            select.append(new Option(name, id));
                        });
                    }
                    select.val(currentVal || []).trigger('change');
                    select.select2({
                        dropdownParent: $('#universalFilterModal'),
                        allowClear: true
                    });
                } else {
                    $('#filter-text-container').removeClass('d-none');
                    $('#filter-text-input').val(currentVal || '');
                }
                universalFilterModal.show();
            };

            $('#btn-reset-filter').click(function() {
                var colIndex = $('#current-filter-col').val();
                delete activeFilters[colIndex];
                applyAllFilters();
                universalFilterModal.hide();
            });

            $('#btn-apply-filter').click(function() {
                var colIndex = $('#current-filter-col').val();
                var column = spreadsheet.options.columns[colIndex];
                if(column.type === 'calendar') {
                    let selectedDates = datePicker.selectedDates;
                    if(selectedDates.length === 2) activeFilters[colIndex] = [selectedDates[0], selectedDates[1]];
                    else if (selectedDates.length === 1) activeFilters[colIndex] = [selectedDates[0], selectedDates[0]];
                    else delete activeFilters[colIndex];
                } else if(column.type === 'dropdown') {
                    var val = $('#filter-select-input').val();
                    if(val && val.length > 0) activeFilters[colIndex] = val;
                    else delete activeFilters[colIndex];
                } else {
                    var val = $('#filter-text-input').val();
                    if(val) activeFilters[colIndex] = val;
                    else delete activeFilters[colIndex];
                }
                applyAllFilters();
                universalFilterModal.hide();
            });

            $('#btn-global-reset-filter').click(function() {
                activeFilters = {};
                if(datePicker) datePicker.clear();
                applyAllFilters();
            });
            
            window.removeFilter = function(colIndex) {
                delete activeFilters[colIndex];
                if(colIndex == 1 && datePicker) {
                    datePicker.clear();
                }
                applyAllFilters();
            };

            function applyAllFilters() {
                try {
                    localStorage.setItem('purchases_filters', JSON.stringify(activeFilters));
                } catch(e) {
                    console.error('Failed to save activeFilters:', e);
                }
                let data = spreadsheet.getData();
                let rows = $('#spreadsheet > div > table > tbody > tr');
                
                if(Object.keys(activeFilters).length > 0) {
                    $('#btn-global-reset-filter').removeClass('d-none');
                } else {
                    $('#btn-global-reset-filter').addClass('d-none');
                }

                let activeFilterHtml = '';
                $('#spreadsheet .custom-filter-icon').each(function() {
                    var cIdx = $(this).attr('data-col');
                    if(activeFilters[cIdx]) {
                        $(this).removeClass('text-gray-500').addClass('text-success');
                        
                        let colTitle = spreadsheet.options.columns[cIdx].title.replace(/<[^>]*>?/gm, '').trim();
                        let filterVal = activeFilters[cIdx];
                        let filterText = '';
                        if (spreadsheet.options.columns[cIdx].type === 'calendar') {
                            let start = new Date(filterVal[0]);
                            let end = new Date(filterVal[1]);
                            filterText = start.toLocaleDateString('id-ID') + ' - ' + end.toLocaleDateString('id-ID');
                        } else if (spreadsheet.options.columns[cIdx].type === 'dropdown') {
                            let names = [];
                            let source = spreadsheet.options.columns[cIdx].source;
                            for (let k = 0; k < filterVal.length; k++) {
                                let match = source.find(s => (s.id || s) == filterVal[k]);
                                if (match) names.push(match.name || match);
                                else names.push(filterVal[k]);
                            }
                            filterText = names.join(', ');
                        } else {
                            filterText = filterVal;
                        }
                        activeFilterHtml += '<span class="badge badge-light-primary fw-bold px-3 py-2 border border-primary d-inline-flex align-items-center"><span class="text-gray-600 me-2">' + colTitle + ':</span> <span>' + filterText + '</span><i class="ki-duotone ki-cross fs-2 ms-2 cursor-pointer text-hover-danger" onclick="removeFilter(' + cIdx + ')" title="Hapus Filter"><span class="path1"></span><span class="path2"></span></i></span>';
                    } else {
                        $(this).removeClass('text-success').addClass('text-gray-500');
                    }
                });

                if (activeFilterHtml !== '') {
                    $('#active-filters-display').html('<span class="text-muted fw-semibold fs-7 me-1">Filter Aktif:</span>' + activeFilterHtml);
                    $('#active-filters-display').removeClass('d-none');
                } else {
                    $('#active-filters-display').addClass('d-none');
                }

                for(let i = 0; i < data.length; i++) {
                    let rowData = data[i];
                    
                    let isEmpty = true;
                    for(let j=1; j<=10; j++) {
                        if(rowData[j]) { isEmpty = false; break; }
                    }
                    if(isEmpty) {
                        rows.eq(i).show();
                        continue;
                    }

                    let match = true;
                    for(let colIndex in activeFilters) {
                        let filterVal = activeFilters[colIndex];
                        let cellVal = rowData[colIndex];
                        let colType = spreadsheet.options.columns[colIndex].type;

                        if(cellVal === null || cellVal === undefined || cellVal === '') {
                            match = false;
                            break;
                        }

                        if(colType === 'calendar') {
                            let rowDate = new Date(cellVal);
                            rowDate.setHours(0,0,0,0);
                            let start = new Date(filterVal[0]); start.setHours(0,0,0,0);
                            let end = new Date(filterVal[1]); end.setHours(0,0,0,0);
                            if(rowDate < start || rowDate > end) { 
                                match = false; 
                                break; 
                            }
                        } else if(colType === 'dropdown') {
                            let found = false;
                            for(let k=0; k<filterVal.length; k++) {
                                if(cellVal == filterVal[k]) { found = true; break; }
                            }
                            if(!found) { match = false; break; }
                        } else {
                            if(String(cellVal).toLowerCase().indexOf(String(filterVal).toLowerCase()) === -1) {
                                match = false;
                                break;
                            }
                        }
                    }

                    if(match) spreadsheet.showRow(i);
                    else spreadsheet.hideRow(i);
                }

                updateTotalAndRow();
             }

            // Selection summary helper
            function handleSelection(instance, x1, y1, x2, y2) {
                let startX = Math.min(x1, x2);
                let endX = Math.max(x1, x2);
                let startY = Math.min(y1, y2);
                let endY = Math.max(y1, y2);

                let sum = 0;
                let count = 0;
                let numericCount = 0;
                let hasCurrency = false;

                // Check if any of the selected columns has currency title/formatting
                for (let col = startX; col <= endX; col++) {
                    let colHeader = instance.options.columns[col];
                    if (colHeader && colHeader.title) {
                        let title = colHeader.title.toLowerCase();
                        if (title.includes('rp') || title.includes('harga') || title.includes('nominal') || title.includes('upah')) {
                            hasCurrency = true;
                        }
                    }
                }

                let rows = $('#spreadsheet > div > table > tbody > tr');
                for (let row = startY; row <= endY; row++) {
                    // Check if row is visible (skip filtered out rows)
                    let rowEl = rows.eq(row);
                    if (rowEl.length > 0 && !rowEl.is(':visible')) {
                        continue;
                    }

                    for (let col = startX; col <= endX; col++) {
                        let valStr = instance.getValueFromCoords(col, row);
                        if (valStr !== null && valStr !== undefined && valStr !== '') {
                            let val;
                            if (hasCurrency) {
                                let cleanValStr = String(valStr).replace(/Rp|[\s,]/g, '');
                                if (cleanValStr.trim() === '') continue;
                                val = parseFloat(cleanValStr);
                            } else {
                                val = parseQty(valStr);
                            }
                            if (val !== null && !isNaN(val)) {
                                sum += val;
                                numericCount++;
                            }
                            count++;
                        }
                    }
                }

                // Show only if selection is more than a single cell and we found numbers
                if (numericCount > 0 && (endX - startX > 0 || endY - startY > 0)) {
                    let avg = sum / numericCount;
                    
                    // Format output
                    let sumText, avgText;
                    if (hasCurrency) {
                        sumText = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(sum));
                        avgText = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(avg));
                    } else {
                        sumText = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(sum);
                        avgText = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(avg);
                    }

                    showFloatingSummary(avgText, numericCount, sumText);
                } else {
                    hideFloatingSummary();
                }
            }

            function showFloatingSummary(avg, count, sum) {
                let summaryDiv = $('#spreadsheet-selection-summary');
                if (summaryDiv.length === 0) {
                    summaryDiv = $(`
                        <div id="spreadsheet-selection-summary" class="position-fixed bottom-0 start-50 translate-middle-x mb-10 shadow-lg d-flex align-items-center gap-4 px-6 py-3 rounded-pill" style="transition: all 0.25s ease-in-out; z-index: 1050; opacity: 0; transform: translate(-50%, 20px) scale(0.95); pointer-events: none;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted fw-semibold fs-8 text-uppercase">Rata-rata:</span>
                                <span class="fw-bold fs-7 sum-val-avg"></span>
                            </div>
                            <div class="vr bg-gray-300" style="height: 16px; width: 1px;"></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted fw-semibold fs-8 text-uppercase">Jumlah Sel:</span>
                                <span class="fw-bold fs-7 sum-val-count"></span>
                            </div>
                            <div class="vr bg-gray-300" style="height: 16px; width: 1px;"></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted fw-semibold fs-8 text-uppercase">Jumlah:</span>
                                <span class="fw-bold fs-6 sum-val-sum"></span>
                            </div>
                        </div>
                    `);
                    $('body').append(summaryDiv);
                }

                // Check Dark Mode
                const isDark = $('html').attr('data-bs-theme') === 'dark' || $('body').attr('data-bs-theme') === 'dark';
                if (isDark) {
                    summaryDiv.css({
                        'background-color': 'rgba(30, 30, 45, 0.95)',
                        'border': '1px solid rgba(255, 255, 255, 0.1)',
                        'color': '#ffffff'
                    });
                    summaryDiv.find('.sum-val-avg, .sum-val-count').css('color', '#ffffff');
                    summaryDiv.find('.sum-val-sum').css('color', '#50cd89'); // green
                    summaryDiv.find('.vr').css('background-color', 'rgba(255, 255, 255, 0.15)');
                } else {
                    summaryDiv.css({
                        'background-color': 'rgba(255, 255, 255, 0.95)',
                        'border': '1px solid rgba(0, 0, 0, 0.1)',
                        'color': '#181C32'
                    });
                    summaryDiv.find('.sum-val-avg, .sum-val-count').css('color', '#181C32');
                    summaryDiv.find('.sum-val-sum').css('color', '#009EF7'); // primary blue
                    summaryDiv.find('.vr').css('background-color', 'rgba(0, 0, 0, 0.1)');
                }

                summaryDiv.find('.sum-val-avg').text(avg);
                summaryDiv.find('.sum-val-count').text(count);
                summaryDiv.find('.sum-val-sum').text(sum);

                summaryDiv.show();
                // Trigger reflow
                summaryDiv[0].offsetHeight;
                summaryDiv.css({
                    'opacity': '1',
                    'transform': 'translate(-50%, 0) scale(1)'
                });
            }

            function hideFloatingSummary() {
                let summaryDiv = $('#spreadsheet-selection-summary');
                if (summaryDiv.length > 0 && summaryDiv.css('opacity') !== '0') {
                    summaryDiv.css({
                        'opacity': '0',
                        'transform': 'translate(-50%, 20px) scale(0.95)'
                    });
                    setTimeout(function() {
                        if (summaryDiv.css('opacity') === '0') {
                            summaryDiv.hide();
                        }
                    }, 250);
                }
            }

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#spreadsheet').length) {
                    hideFloatingSummary();
                }
            });
            // Fullscreen toggle
            var savedTableHeight = null;
            var wrapperPlaceholder = $('<div id="spreadsheet-placeholder" style="display:none;"></div>');

            function enterFullscreen() {
                var wrapper = $('#spreadsheet-wrapper');
                wrapper.before(wrapperPlaceholder);
                wrapper.appendTo('body');
                wrapper.addClass('fullscreen-mode');
                var el = document.getElementById('spreadsheet');
                if (el && el.jexcel) {
                    savedTableHeight = el.jexcel.options.tableHeight;
                }
                $('body').css('overflow', 'hidden');
                // Delay resize until browser has reflowed the fullscreen layout
                requestAnimationFrame(function() {
                    resizeSpreadsheetForFullscreen();
                });
            }

            function exitFullscreen() {
                var wrapper = $('#spreadsheet-wrapper');
                wrapperPlaceholder.after(wrapper);
                wrapperPlaceholder.hide();
                wrapper.removeClass('fullscreen-mode');
                var el = document.getElementById('spreadsheet');
                if (el && el.jexcel && savedTableHeight) {
                    el.jexcel.options.tableHeight = savedTableHeight;
                    el.jexcel.setHeight();
                }
                $('body').css('overflow', '');
            }

            function resizeSpreadsheetForFullscreen() {
                var el = document.getElementById('spreadsheet');
                if (!el || !el.jexcel) return;
                var headerH = $('.spreadsheet-fs-header:visible').outerHeight(true) || 0;
                var footerH = $('#spreadsheet-footer:visible').outerHeight(true) || 0;
                var toolbarH = $('#spreadsheet-wrapper > .d-flex.justify-content-end.mb-2:visible').outerHeight(true) || 0;
                var availableH = window.innerHeight - headerH - footerH - toolbarH;
                el.jexcel.options.tableHeight = availableH + 'px';
                el.jexcel.setHeight();
                // Also force the jexcel_content to match
                $(el).find('.jexcel_content').css('max-height', availableH + 'px');
            }

            $('#btn-toggle-fullscreen').click(function() { enterFullscreen(); });
            $('#btn-exit-fullscreen').click(function() { exitFullscreen(); });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('#spreadsheet-wrapper').hasClass('fullscreen-mode')) exitFullscreen();
            });
            $(window).on('resize', function() {
                if ($('#spreadsheet-wrapper').hasClass('fullscreen-mode')) resizeSpreadsheetForFullscreen();
            });

         });
    </script>
@endpush
