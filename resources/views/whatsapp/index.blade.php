@extends('layouts.metronic')

@section('title', 'Koneksi WhatsApp Gateway')

@section('page_title')
    Pengaturan Sistem <span class="text-gray-500 fw-semibold fs-7 ms-2">(WhatsApp Gateway)</span>
@endsection

@section('content')
<div class="app-content flex-column-fluid pb-15">
    <div class="app-container container-fluid">
        @if(session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-5 rounded-3 shadow-xs">
            <i class="ki-duotone ki-check-circle fs-2hx text-success me-4"><span class="path1"></span><span class="path2"></span></i>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-success">Berhasil</h4>
                <span>{{ session('success') }}</span>
            </div>
        </div>
        @endif

        <div class="row g-6">
            <!-- 3 Columns: Settings Navigation Sidebar -->
            <div class="col-xl-3 col-lg-4">
                <div class="card card-flush shadow-sm sticky-top" style="top: 90px; z-index: 10;">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title fw-bold text-gray-800 fs-5">
                            <i class="ki-duotone ki-setting-3 fs-3 me-2 text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                            Menu Pengaturan
                        </h3>
                    </div>
                    <div class="card-body pt-2 pb-5">
                        <div class="nav flex-column nav-pills" role="tablist" aria-orientation="vertical">
                            <!-- General Settings Menu Item -->
                            <a href="{{ route('settings.general.index') }}" class="nav-link d-flex align-items-center py-3 px-4 mb-2 rounded-3 text-gray-700 text-hover-primary fw-semibold fs-7 {{ request()->routeIs('settings.general.*') ? 'active bg-light-primary text-primary fw-bold border border-primary border-opacity-25' : 'bg-hover-light' }}">
                                <i class="ki-duotone ki-setting-2 fs-2 me-3 {{ request()->routeIs('settings.general.*') ? 'text-primary' : 'text-gray-500' }}"><span class="path1"></span><span class="path2"></span></i>
                                <div class="d-flex flex-column">
                                    <span class="fs-7 fw-bold">Pengaturan Umum</span>
                                    <span class="fs-9 text-muted">Profil Aplikasi & Sistem</span>
                                </div>
                            </a>

                            <!-- WhatsApp Menu Item -->
                            <a href="{{ route('whatsapp.index') }}" class="nav-link d-flex align-items-center py-3 px-4 mb-2 rounded-3 text-gray-700 text-hover-primary fw-semibold fs-7 {{ request()->routeIs('whatsapp.*') ? 'active bg-light-primary text-primary fw-bold border border-primary border-opacity-25' : 'bg-hover-light' }}">
                                <i class="ki-duotone ki-whatsapp fs-2 me-3 {{ request()->routeIs('whatsapp.*') ? 'text-primary' : 'text-gray-500' }}"><span class="path1"></span><span class="path2"></span></i>
                                <div class="d-flex flex-column">
                                    <span class="fs-7 fw-bold">WhatsApp Gateway</span>
                                    <span class="fs-9 text-muted">Bot, QR Code & Webhook</span>
                                </div>
                            </a>
                            
                            <!-- Storage Menu Item -->
                            <a href="{{ route('settings.storage.index') }}" class="nav-link d-flex align-items-center py-3 px-4 mb-2 rounded-3 text-gray-700 text-hover-primary fw-semibold fs-7 {{ request()->routeIs('settings.storage.*') ? 'active bg-light-primary text-primary fw-bold border border-primary border-opacity-25' : 'bg-hover-light' }}">
                                <i class="ki-duotone ki-cloud-change fs-2 me-3 {{ request()->routeIs('settings.storage.*') ? 'text-primary' : 'text-gray-500' }}"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                <div class="d-flex flex-column">
                                    <span class="fs-7 fw-bold">Storage (R2)</span>
                                    <span class="fs-9 text-muted">Monitoring & Cloud Storage</span>
                                </div>
                            </a>

                            <!-- Backup Database Menu Item -->
                            <a href="{{ route('settings.backup.index') }}" class="nav-link d-flex align-items-center py-3 px-4 mb-2 rounded-3 text-gray-700 text-hover-primary fw-semibold fs-7 {{ request()->routeIs('settings.backup.*') ? 'active bg-light-primary text-primary fw-bold border border-primary border-opacity-25' : 'bg-hover-light' }}">
                                <i class="ki-duotone ki-data fs-2 me-3 {{ request()->routeIs('settings.backup.*') ? 'text-primary' : 'text-gray-500' }}"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                <div class="d-flex flex-column">
                                    <span class="fs-7 fw-bold">Backup Database</span>
                                    <span class="fs-9 text-muted">Gzip Dump & Telegram</span>
                                </div>
                            </a>

                            <!-- Pembaruan Sistem (Git & Migrasi) -->
                            <a href="{{ route('settings.system.index') }}" class="nav-link d-flex align-items-center py-3 px-4 mb-2 rounded-3 text-gray-700 text-hover-primary fw-semibold fs-7 {{ request()->routeIs('settings.system.*') ? 'active bg-light-primary text-primary fw-bold border border-primary border-opacity-25' : 'bg-hover-light' }}">
                                <i class="ki-duotone ki-cloud-download fs-2 me-3 {{ request()->routeIs('settings.system.*') ? 'text-primary' : 'text-gray-500' }}"><span class="path1"></span><span class="path2"></span></i>
                                <div class="d-flex flex-column">
                                    <span class="fs-7 fw-bold">Pembaruan Sistem</span>
                                    <span class="fs-9 text-muted">Git Pull & Migrasi Database</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 9 Columns: WhatsApp Content -->
            <div class="col-xl-9 col-lg-8">
                <div class="d-flex flex-column gap-6">
                    <div class="row g-6">
                        <!-- Status Gateway WA -->
                        <div class="col-xl-6">
                            <div class="card card-flush shadow-sm h-100">
                                <div class="card-header pt-7">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-800">Status Gateway WhatsApp</span>
                                        <span class="text-gray-500 mt-1 fw-semibold fs-6">Kelola koneksi bot WhatsApp ({{ $gowa_device_id }})</span>
                                    </h3>
                                    <div class="card-toolbar">
                                        <span class="badge {{ $gowa_api_version === 'v10' ? 'badge-light-primary' : 'badge-light-info' }} fw-bold px-3 py-2">
                                            GOWA {{ strtoupper($gowa_api_version) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    @if($status === 'connected')
                                        <div class="notice d-flex bg-light-success rounded border-success border border-dashed mb-9 p-6">
                                            <i class="ki-duotone ki-check-circle fs-2tx text-success me-4">
                                                <span class="path1"></span><span class="path2"></span>
                                            </i>
                                            <div class="d-flex flex-stack flex-grow-1">
                                                <div class="fw-semibold">
                                                    <h4 class="text-gray-900 fw-bold">WhatsApp Terhubung!</h4>
                                                    <div class="fs-6 text-gray-700">
                                                        Bot WhatsApp berjalan lancar. Akun yang terhubung: <br>
                                                        <strong>{{ $jid }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($status === 'disconnected')
                                        <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                                            <i class="ki-duotone ki-information-5 fs-2tx text-warning me-4">
                                                <span class="path1"></span><span class="path2"></span><span class="path3"></span>
                                            </i>
                                            <div class="d-flex flex-stack flex-grow-1">
                                                <div class="fw-semibold">
                                                    <h4 class="text-gray-900 fw-bold">WhatsApp Terputus</h4>
                                                    <div class="fs-6 text-gray-700">
                                                        Bot WhatsApp belum terhubung. Silakan scan QR Code di bawah ini menggunakan aplikasi WhatsApp di HP Anda (Pilih Linked Devices -> Link a Device).
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($qrData)
                                            <div class="text-center mt-5">
                                                <h5>Scan QR Code ini:</h5>
                                                <div class="border border-dashed border-gray-300 p-5 d-inline-block rounded bg-white">
                                                    @php
                                                        $qrSrc = $qrData['qr_link'] ?? $qrData['qr_code'] ?? $qrData['qr'] ?? null;
                                                    @endphp
                                                    @if($qrSrc)
                                                        <img src="{{ $qrSrc }}" alt="WhatsApp QR Code" class="img-fluid" style="max-width: 300px; max-height: 300px;">
                                                    @else
                                                        <div class="alert alert-danger">Gagal memuat gambar QR Code. Coba muat ulang (refresh) halaman ini.</div>
                                                        <p class="text-muted" style="font-size: 10px;">{{ json_encode($qrData) }}</p>
                                                    @endif
                                                </div>
                                                <p class="text-muted mt-3">Sistem akan secara otomatis me-refresh halaman ini dalam <span id="countdown">30</span> detik.</p>
                                                <a href="{{ route('whatsapp.index') }}" class="btn btn-primary mt-2">Refresh Manual</a>
                                            </div>
                                        @endif
                                    @else
                                        <div class="notice d-flex bg-light-danger rounded border-danger border border-dashed mb-9 p-6">
                                            <i class="ki-duotone ki-cross-circle fs-2tx text-danger me-4">
                                                <span class="path1"></span><span class="path2"></span>
                                            </i>
                                            <div class="d-flex flex-stack flex-grow-1">
                                                <div class="fw-semibold">
                                                    <h4 class="text-gray-900 fw-bold">Gagal Menghubungi Gateway</h4>
                                                    <div class="fs-6 text-gray-700">
                                                        Terjadi kesalahan saat mencoba mengambil status dari gateway. Pastikan gateway WhatsApp menyala dan dapat diakses.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Instruksi Auto Login -->
                        <div class="col-xl-6">
                            <div class="card card-flush shadow-sm h-100">
                                <div class="card-header pt-7">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-800">Instruksi Login Ajaib (Auto Login)</span>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <p>Fitur Auto-Login memungkinkan pengguna untuk masuk ke dalam aplikasi secara otomatis hanya dengan mengirimkan pesan WhatsApp.</p>
                                    <ol class="fs-6 text-gray-700">
                                        <li class="mb-2">Pastikan status gateway <strong>Terhubung</strong>.</li>
                                        <li class="mb-2">Pastikan nomor pengguna sudah terdaftar di sistem dengan nomor WhatsApp aktif (awalan <code>628...</code>, <code>08...</code>, atau <code>+62...</code>).</li>
                                        <li class="mb-2">Pengguna mengirimkan pesan chat dengan teks <strong><code>login</code></strong> ke nomor bot ini.</li>
                                        <li class="mb-2">Sistem akan merespons dengan link unik yang otomatis kedaluwarsa dalam 5 menit.</li>
                                        <li>Pengguna mengklik link tersebut dan akan langsung dialihkan ke Dashboard tanpa perlu memasukkan password.</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-6">
                        <!-- Form Pengaturan Bukti Transaksi -->
                        <div class="col-xl-6">
                            <div class="card card-flush shadow-sm h-100">
                                <div class="card-header pt-7">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-800">Pengaturan Bukti Transaksi</span>
                                        <span class="text-gray-500 mt-1 fw-semibold fs-6">Hubungkan Grup WA untuk otomatisasi bukti</span>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('whatsapp.settings.save') }}" method="POST">
                                        @csrf
                                        <div class="mb-5">
                                            <label class="form-label fw-bold">Versi API GOWA (Switcher Dual-Mode)</label>
                                            <div class="d-flex gap-3">
                                                <label class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex align-items-center p-4 flex-grow-1 {{ $gowa_api_version === 'v9' ? 'active' : '' }}">
                                                    <input class="form-check-input me-3" type="radio" name="gowa_api_version" value="v9" {{ $gowa_api_version === 'v9' ? 'checked' : '' }} />
                                                    <span class="d-flex flex-column text-start">
                                                        <span class="fw-bold fs-6">GOWA v9</span>
                                                        <span class="text-muted fs-8">Legacy (/app/status, /app/login)</span>
                                                    </span>
                                                </label>
                                                <label class="btn btn-outline btn-outline-dashed btn-active-light-primary d-flex align-items-center p-4 flex-grow-1 {{ $gowa_api_version === 'v10' ? 'active' : '' }}">
                                                    <input class="form-check-input me-3" type="radio" name="gowa_api_version" value="v10" {{ $gowa_api_version === 'v10' ? 'checked' : '' }} />
                                                    <span class="d-flex flex-column text-start">
                                                        <span class="fw-bold fs-6">GOWA v10</span>
                                                        <span class="text-muted fs-8">Multi-Device (/devices/{id}/...)</span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="mb-5">
                                            <label class="form-label fw-bold">GOWA Base URL</label>
                                            <input type="url" name="gowa_base_url" class="form-control" value="{{ $gowa_base_url }}" placeholder="https://wag.nams.my.id" />
                                            <div class="form-text">Production: <code>https://wag.nams.my.id</code> | Staging v10: <code>https://wag2.nams.my.id</code></div>
                                        </div>
                                        <div class="mb-5">
                                            <label class="form-label fw-bold">GOWA Device ID</label>
                                            <input type="text" name="gowa_device_id" class="form-control" value="{{ $gowa_device_id }}" placeholder="tanisync" />
                                        </div>
                                        <div class="mb-5">
                                            <label class="form-label fw-bold">ID Grup WhatsApp</label>
                                            <input type="text" name="wa_proof_group_id" class="form-control" value="{{ $wa_proof_group_id }}" placeholder="Contoh: 120363041234567890@g.us" />
                                            <div class="form-text">
                                                Masukkan ID Grup yang akan digunakan sebagai tempat mengunggah bukti transaksi. Anda dapat mengirimkan pesan sembarang ke grup dan melihat ID-nya pada Log Webhook di samping.
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Log Webhook Viewer -->
                        <div class="col-xl-6">
                            <div class="card card-flush shadow-sm h-100">
                                <div class="card-header pt-7">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-gray-800">Log Webhook</span>
                                        <span class="text-gray-500 mt-1 fw-semibold fs-6">20 Log Terakhir</span>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="bg-dark text-light p-4 rounded" style="max-height: 300px; overflow-y: auto; font-family: monospace; font-size: 12px; white-space: pre-wrap;">
@forelse($webhookLogs as $log)
{{ $log }}
@empty
Tidak ada log webhook.
@endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    @if($status === 'disconnected' && $qrData)
    let timeLeft = 30;
    const countdownEl = document.getElementById('countdown');
    setInterval(function() {
        timeLeft--;
        if (countdownEl) {
            countdownEl.textContent = timeLeft;
        }
        if (timeLeft <= 0) {
            window.location.reload();
        }
    }, 1000);
    @endif
</script>
@endpush
