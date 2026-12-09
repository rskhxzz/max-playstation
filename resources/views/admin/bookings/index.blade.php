@extends('layouts.admin')
@section('title', 'Pemesanan')
@section('page-title', 'Daftar Pemesanan')

@section('content')
@php
$activeFilters = collect(request()->only([
'search', 'booking_status', 'payment_status', 'driver_id', 'date_from', 'date_to',
]))->filter(fn ($v) => $v !== null && $v !== '')->count();
@endphp

<div class="card mb-3">
    <button class="btn d-md-none d-flex justify-content-between align-items-center w-100 text-start px-3"
        type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel"
        aria-expanded="{{ $activeFilters ? 'true' : 'false' }}" aria-controls="filterPanel">
        <span><i class="bi bi-funnel me-2"></i>Filter & Cari
            @if($activeFilters)
            <span class="badge bg-primary ms-1">{{ $activeFilters }}</span>
            @endif
        </span>
        <i class="bi bi-chevron-down"></i>
    </button>

    <div class="collapse d-md-block {{ $activeFilters ? 'show' : '' }}" id="filterPanel">
        <form method="GET" id="filterForm" class="row g-2 align-items-end mx-filter">
            <div class="col-12 col-lg-2 col-md-4">
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm"
                    value="{{ request('search') }}" placeholder="Kode, nama, HP...">
            </div>

            <div class="col-6 col-lg-2 col-md-4">
                <label class="form-label mb-1">Status Pesanan</label>
                <select name="booking_status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach([
                    'pending_payment' => 'Menunggu Bayar',
                    'delivered' => 'Siap Diantar',
                    'assigned' => 'Ditugaskan',
                    'on_delivery' => 'Sedang Diantar',
                    'arrived' => 'Sudah Sampai',
                    'completed' => 'Selesai',
                    'expired' => 'Kedaluwarsa',
                    'canceled' => 'Dibatalkan',
                    ] as $key => $label)
                    <option value="{{ $key }}" {{ request('booking_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-lg-2 col-md-4">
                <label class="form-label mb-1">Pembayaran</label>
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach(['unpaid' => 'Belum Bayar', 'partial' => 'Sudah DP', 'paid' => 'Lunas'] as $key => $label)
                    <option value="{{ $key }}" {{ request('payment_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-lg-2 col-md-4">
                <label class="form-label mb-1">Driver</label>
                <select name="driver_id" class="form-select form-select-sm">
                    <option value="">Semua Driver</option>
                    @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}" {{ (string) request('driver_id') === (string) $driver->id ? 'selected' : '' }}>{{ $driver->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-lg-1 col-md-4">
                <label class="form-label mb-1">Dari</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>

            <div class="col-6 col-lg-1 col-md-4">
                <label class="form-label mb-1">Sampai</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>

            <div class="col-12 col-lg-2 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-filter me-1"></i>Terapkan
                </button>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset" aria-label="Reset filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h6>
            <i class="bi bi-bag-check me-2"></i>Pemesanan
            <span class="ms-1 badge bg-light">{{ $bookings->total() }} data</span>
        </h6>

        <a id="exportBtn"
            href="{{ route('admin.bookings.export', request()->query()) }}"
            data-export-base="{{ route('admin.bookings.export') }}"
            class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i>
            <span>Export .xlsx</span>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-stack">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Driver</th>
                    <th>Kendaraan</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Bayar</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td data-label="Kode"><code>{{ $booking->booking_code }}</code></td>
                    <td data-label="Customer">
                        <div class="td-v">
                            <div class="fw-semibold">{{ $booking->customer?->full_name ?? '—' }}</div>
                            <small class="text-muted">{{ $booking->customer?->phone_number ?? '—' }}</small>
                        </div>
                    </td>
                    <td data-label="Driver">{{ $booking->driver?->name ?? 'Belum ada' }}</td>
                    <td data-label="Kendaraan">
                        @if($booking->vehicle_type === 'personal') Motor Pribadi
                        @elseif($booking->vehicle_type === 'company') Motor Kantor
                        @else — @endif
                    </td>
                    <td data-label="Jadwal">
                        {{ $booking->rental_start_at ? $booking->rental_start_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '—' }}
                    </td>
                    <td data-label="Total">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    <td data-label="Status">
                        <span class="badge bg-{{ $booking->booking_status_badge }}">{{ $booking->booking_status_label }}</span>
                    </td>
                    <td data-label="Bayar">
                        <span class="badge bg-{{ $booking->payment_status_badge }}">{{ $booking->payment_status_label }}</span>
                    </td>
                    <td class="td-actions">
                        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">Tidak ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div class="p-3 border-top">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const filterForm = document.getElementById('filterForm');
        const exportBtn = document.getElementById('exportBtn');
        if (!filterForm || !exportBtn) return;

        const exportBase = exportBtn.dataset.exportBase;

        function syncExportUrl() {
            const params = new URLSearchParams(new FormData(filterForm));
            for (const [key, value] of Array.from(params.entries())) {
                if (!value) params.delete(key);
            }
            const query = params.toString();
            exportBtn.href = query ? exportBase + '?' + query : exportBase;
        }

        filterForm.addEventListener('change', syncExportUrl);
        filterForm.addEventListener('input', syncExportUrl);
        syncExportUrl();
    })();
</script>
@endpush