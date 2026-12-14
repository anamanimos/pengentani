@php
    $ext = strtolower(pathinfo($transactionProof->file_path, PATHINFO_EXTENSION));
    $isPdf = ($ext === 'pdf');

    $outsidePurchaseTotal = 0;
    $outsideIncomeTotal = 0;
    $outsideWorkerTotal = 0;
    $hasOutsideItems = false;

    foreach ($transactionProof->purchaseItems as $pItem) {
        $pid = optional($pItem->purchase)->pertanian_id;
        if ($pid && !in_array($pid, $userInvestedPertanianIds)) {
            $hasOutsideItems = true;
            $outsidePurchaseTotal += (float) $pItem->total_price;
        }
    }
    foreach ($transactionProof->incomes as $inc) {
        if ($inc->pertanian_id && !in_array($inc->pertanian_id, $userInvestedPertanianIds)) {
            $hasOutsideItems = true;
            $outsideIncomeTotal += (float) $inc->amount;
        }
    }
    foreach ($transactionProof->workerJobs as $wj) {
        if ($wj->pertanian_id && !in_array($wj->pertanian_id, $userInvestedPertanianIds)) {
            $hasOutsideItems = true;
            $outsideWorkerTotal += (float) ($wj->wage + $wj->konsumsi);
        }
    }

    $renderScopeBadge = function ($itemPertanianId) use ($pertanian, $isInvestor, $userInvestedPertanianIds) {
        if ((int) $itemPertanianId === (int) $pertanian->id) {
            return '<span class="proof-badge proof-badge-current">Proyek Ini</span>';
        }
        if ($isInvestor && !in_array($itemPertanianId, $userInvestedPertanianIds)) {
            return '<span class="proof-badge proof-badge-outside">Di Luar Investasi Anda</span>';
        }
        if ($isInvestor) {
            return '<span class="proof-badge proof-badge-other-invest">Proyek Investasi Anda Lainnya</span>';
        }
        return '<span class="proof-badge proof-badge-outside">Proyek / Kebun Lain</span>';
    };
@endphp

<div class="proof-detail-layout">
    <div class="proof-media-col">
        <div class="proof-media-box">
            @if($isPdf)
                <iframe src="{{ $transactionProof->url }}" class="proof-pdf-frame"></iframe>
            @else
                <a href="{{ $transactionProof->url }}" target="_blank" title="Klik untuk melihat gambar ukuran penuh">
                    <img src="{{ $transactionProof->url }}" alt="{{ $transactionProof->name }}" class="proof-preview-img" />
                </a>
            @endif
        </div>
        <div class="proof-media-actions">
            <a href="{{ $transactionProof->url }}" target="_blank" class="proof-btn proof-btn-secondary">Buka Tab Baru</a>
            <a href="{{ $transactionProof->url }}" download="{{ $transactionProof->name }}.{{ $ext }}" class="proof-btn proof-btn-primary">Download Bukti</a>
        </div>
    </div>

    <div class="proof-points-col">
        <div class="proof-meta-card">
            <div>
                <div class="proof-meta-label">Nama Bukti Transaksi</div>
                <div class="proof-meta-title">{{ $transactionProof->name }}</div>
                <div class="proof-meta-date">Diunggah: {{ $transactionProof->created_at ? $transactionProof->created_at->format('d M Y, H:i') : '-' }} WIB</div>
            </div>
            <div class="proof-metrics-grid">
                <div class="proof-metric-pill proof-metric-income">
                    <span>Pendapatan</span>
                    <strong>Rp {{ number_format($totalIncomes, 0, ',', '.') }}</strong>
                </div>
                <div class="proof-metric-pill proof-metric-purchase">
                    <span>Pembelian</span>
                    <strong>Rp {{ number_format($totalPurchases, 0, ',', '.') }}</strong>
                </div>
                <div class="proof-metric-pill proof-metric-worker">
                    <span>Upah Pekerja</span>
                    <strong>Rp {{ number_format($totalWorkerJobs, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        @if($hasOutsideItems)
            <div class="proof-outside-alert">
                <strong>Catatan Transparansi Kebun Lain:</strong> Sebagian poin pada bukti transaksi ini terkait dengan kebun/proyek lain <strong>di luar investasi Anda</strong>. Poin tersebut tetap ditampilkan agar rincian sesuai dengan total pada bukti asli.
            </div>
        @endif

        @if($transactionProof->purchaseItems->isNotEmpty())
            <div class="proof-section">
                <h4 class="proof-section-heading">Poin Pembelian Material ({{ $transactionProof->purchaseItems->count() }} item)</h4>
                <div class="proof-table-wrap">
                    <table class="proof-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kebun / Proyek</th>
                                <th>Rincian Item</th>
                                <th class="text-right">Qty x Harga</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactionProof->purchaseItems as $idx => $item)
                                @php
                                    $itemPertanian = optional($item->purchase)->pertanian;
                                    $itemPid = $itemPertanian ? $itemPertanian->id : null;
                                    $isOutside = $itemPid && !in_array($itemPid, $userInvestedPertanianIds);
                                    $kebunName = optional(optional($itemPertanian)->kebun)->name;
                                @endphp
                                <tr class="{{ $isOutside ? 'proof-row-outside' : '' }}">
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td>{{ optional(optional($item->purchase)->date)->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        <div class="proof-farm-name">
                                            {{ $kebunName ? $kebunName . ' - ' : '' }}{{ $itemPertanian->name ?? '-' }}
                                        </div>
                                        @if($itemPid)
                                            {!! $renderScopeBadge($itemPid) !!}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="proof-item-title">{{ $item->description ?: ($item->category ?: '-') }}</div>
                                        <div class="proof-item-sub">
                                            {{ $item->purchaseCategory->name ?? $item->category ?? 'Lain-lain' }}
                                            @if(optional(optional($item->purchase)->store)->name)
                                                &bull; {{ $item->purchase->store->name }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        {{ rtrim(rtrim(number_format((float) $item->qty, 2, ',', '.'), '0'), ',') }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-right proof-amount-danger">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right">Total Poin Pembelian pada Bukti Ini</td>
                                <td class="text-right proof-amount-danger">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</td>
                            </tr>
                            @if($outsidePurchaseTotal > 0)
                                <tr class="proof-foot-outside">
                                    <td colspan="5" class="text-right">Porsi Di Luar Investasi Anda</td>
                                    <td class="text-right">Rp {{ number_format($outsidePurchaseTotal, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

        @if($transactionProof->incomes->isNotEmpty())
            <div class="proof-section">
                <h4 class="proof-section-heading">Poin Pemasukan / Penjualan ({{ $transactionProof->incomes->count() }} item)</h4>
                <div class="proof-table-wrap">
                    <table class="proof-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kebun / Proyek</th>
                                <th>Deskripsi</th>
                                <th class="text-right">Qty x Harga</th>
                                <th class="text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactionProof->incomes as $idx => $income)
                                @php
                                    $itemPertanian = $income->pertanian;
                                    $itemPid = $itemPertanian ? $itemPertanian->id : null;
                                    $isOutside = $itemPid && !in_array($itemPid, $userInvestedPertanianIds);
                                    $kebunName = optional(optional($itemPertanian)->kebun)->name;
                                @endphp
                                <tr class="{{ $isOutside ? 'proof-row-outside' : '' }}">
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td>{{ $income->date ? \Carbon\Carbon::parse($income->date)->format('d M Y') : '-' }}</td>
                                    <td>
                                        <div class="proof-farm-name">
                                            {{ $kebunName ? $kebunName . ' - ' : '' }}{{ $itemPertanian->name ?? '-' }}
                                        </div>
                                        @if($itemPid)
                                            {!! $renderScopeBadge($itemPid) !!}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="proof-item-title">{{ $income->description ?: '-' }}</div>
                                        <div class="proof-item-sub">
                                            {{ $income->category->name ?? $income->type ?? 'Panen' }}
                                            @if($income->tengkulak)
                                                &bull; {{ $income->tengkulak->name }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        @if(!is_null($income->qty) && !is_null($income->unit_price))
                                            {{ rtrim(rtrim(number_format((float) $income->qty, 2, ',', '.'), '0'), ',') }} x Rp {{ number_format($income->unit_price, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-right proof-amount-success">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right">Total Poin Pemasukan pada Bukti Ini</td>
                                <td class="text-right proof-amount-success">Rp {{ number_format($totalIncomes, 0, ',', '.') }}</td>
                            </tr>
                            @if($outsideIncomeTotal > 0)
                                <tr class="proof-foot-outside">
                                    <td colspan="5" class="text-right">Porsi Di Luar Investasi Anda</td>
                                    <td class="text-right">Rp {{ number_format($outsideIncomeTotal, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

        @if($transactionProof->workerJobs->isNotEmpty())
            <div class="proof-section">
                <h4 class="proof-section-heading">Poin Upah Pekerja ({{ $transactionProof->workerJobs->count() }} item)</h4>
                <div class="proof-table-wrap">
                    <table class="proof-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kebun / Proyek</th>
                                <th>Pekerja &amp; Pekerjaan</th>
                                <th class="text-right">Upah / Konsumsi</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactionProof->workerJobs as $idx => $job)
                                @php
                                    $itemPertanian = $job->pertanian;
                                    $itemPid = $itemPertanian ? $itemPertanian->id : null;
                                    $isOutside = $itemPid && !in_array($itemPid, $userInvestedPertanianIds);
                                    $kebunName = optional(optional($itemPertanian)->kebun)->name;
                                @endphp
                                <tr class="{{ $isOutside ? 'proof-row-outside' : '' }}">
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td>{{ $job->date ? \Carbon\Carbon::parse($job->date)->format('d M Y') : '-' }}</td>
                                    <td>
                                        <div class="proof-farm-name">
                                            {{ $kebunName ? $kebunName . ' - ' : '' }}{{ $itemPertanian->name ?? '-' }}
                                        </div>
                                        @if($itemPid)
                                            {!! $renderScopeBadge($itemPid) !!}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="proof-item-title">{{ $job->worker->name ?? '-' }}</div>
                                        <div class="proof-item-sub">
                                            {{ $job->category->name ?? '-' }}
                                            @if($job->description)
                                                &bull; {{ $job->description }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        Rp {{ number_format($job->wage, 0, ',', '.') }}
                                        @if((float) $job->konsumsi > 0)
                                            <div class="proof-item-sub">Konsumsi: Rp {{ number_format($job->konsumsi, 0, ',', '.') }}</div>
                                        @endif
                                    </td>
                                    <td class="text-right proof-amount-danger">Rp {{ number_format($job->wage + $job->konsumsi, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right">Total Poin Upah &amp; Konsumsi pada Bukti Ini</td>
                                <td class="text-right proof-amount-danger">Rp {{ number_format($totalWorkerJobs, 0, ',', '.') }}</td>
                            </tr>
                            @if($outsideWorkerTotal > 0)
                                <tr class="proof-foot-outside">
                                    <td colspan="5" class="text-right">Porsi Di Luar Investasi Anda</td>
                                    <td class="text-right">Rp {{ number_format($outsideWorkerTotal, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

        @if($transactionProof->purchaseItems->isEmpty() && $transactionProof->incomes->isEmpty() && $transactionProof->workerJobs->isEmpty())
            <div class="proof-empty-box">
                Belum ada poin rincian transaksi lain yang terhubung ke bukti transaksi ini.
            </div>
        @endif
    </div>
</div>
