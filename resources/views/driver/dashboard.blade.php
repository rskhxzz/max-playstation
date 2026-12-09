@extends('layouts.driver')
@section('title', 'Dashboard Driver')

@section('content')
@php
$rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
$wib = fn ($d, $f = 'd/m H:i') => $d ? \Carbon\Carbon::parse($d)->timezone('Asia/Jakarta')->format($f) : '—';

$orderState = function ($b) {
$due = $b->booking_status === 'arrived' && $b->rental_end_at && now()->gte($b->rental_end_at);
return match ($b->booking_status) {
'assigned', 'delivered' => ['action', 'Perlu konfirmasi', 'Terima & pilih kendaraan', 'hand-thumbs-up'],
'on_delivery' => ['active', 'Sedang diantar',
$b->payment_status !== 'paid' ? 'Selesaikan pelunasan, lalu foto dokumentasi' : 'Foto dokumentasi & selesaikan antar',
'truck'],
'arrived' => $due
? ['action', 'Waktunya pickup', 'Ambil unit PS dari customer', 'arrow-return-left']
: ['wait', 'Sudah sampai', 'Menunggu waktu sewa berakhir', 'hourglass-split'],
'completed' => ['done', 'Selesai', 'Lihat detail', 'check2-all'],
default => ['wait', $b->booking_status_label, 'Lihat detail', 'eye'],
};
};
@endphp

<div class="mb-3">
    <h1 class="mx-page-title">Dashboard Driver</h1>
    <div class="mx-page-sub">Kelola pengantaran, pickup, dan pendapatan Anda.</div>
</div>

<div class="row g-2 g-md-3 mb-3">
    <div class="col-6 col-lg-3">
        <x-stat-card label="Siap Diantar" :value="$availableBookings->count()" icon="truck" href="#tersedia" />
    </div>
    <div class="col-6 col-lg-3">
        <x-stat-card label="Pesanan Saya" :value="$myDeliveries->count()" icon="clipboard-check" tone="info" href="#pesanan-saya" />
    </div>
    <div class="col-6 col-lg-3">
        <x-stat-card label="Pendapatan Bersih" :value="$rp($totalIncome)" icon="wallet2" tone="success" sm money href="#pendapatan" />
    </div>
    <div class="col-6 col-lg-3">
        <x-stat-card label="Pengantaran Selesai" :value="$totalDeliveries" icon="check2-circle" tone="warning" href="#riwayat" />
    </div>
</div>

@if($pickupReady->count())
<div class="section-card mb-3" style="border-color:#FCD34D;" id="pickup">
    <div class="section-head" style="background:#FFFBEB;">
        <h6><i class="bi bi-arrow-repeat me-2 text-warning"></i>Pickup Perlu Dilakukan</h6>
        <span class="badge bg-warning">{{ $pickupReady->count() }}</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Unit</th>
                    <th>Sewa Berakhir</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($pickupReady as $booking)
                <tr>
                    <td data-label="Kode"><code>{{ $booking->booking_code }}</code></td>
                    <td data-label="Customer">
                        <div class="td-v">
                            <div class="fw-semibold">{{ $booking->customer?->full_name ?? '—' }}</div>
                            <small class="text-muted">{{ $booking->customer?->phone_number ?? '—' }}</small>
                        </div>
                    </td>
                    <td data-label="Unit">{{ $booking->playstationUnit?->name ?? '—' }}</td>
                    <td data-label="Berakhir">{{ $wib($booking->rental_end_at, 'd/m/Y H:i') }}</td>
                    <td class="td-actions">
                        <a href="{{ route('driver.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-arrow-right-circle me-1"></i>Pickup
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="section-card mb-3" id="pesanan-saya">
    <div class="section-head">
        <h6><i class="bi bi-clipboard-check me-2"></i>Pesanan Saya</h6>
        <span class="badge bg-secondary">{{ $myDeliveries->count() }}</span>
    </div>

    <div class="p-3">
        @forelse($myDeliveries as $booking)
        @php [$state, $stateLabel, $cta, $ctaIcon] = $orderState($booking); @endphp
        <a href="{{ route('driver.bookings.show', $booking->id) }}" class="mx-order is-{{ $state }}">
            <div class="mx-order-top">
                <code>{{ $booking->booking_code }}</code>
                <span class="mx-pill">{{ $stateLabel }}</span>
            </div>

            <div class="mx-order-name">{{ $booking->customer?->full_name ?? '—' }}</div>

            <div class="mx-order-meta">
                <i class="bi bi-geo-alt"></i>
                <span>{{ \Illuminate\Support\Str::limit($booking->delivery_address ?? '—', 90) }}</span>
            </div>
            <div class="mx-order-meta">
                <i class="bi bi-calendar-event"></i>
                <span>{{ $wib($booking->rental_start_at) }} – {{ $wib($booking->rental_end_at) }} · {{ $booking->rentalPackage?->name ?? '—' }}</span>
            </div>
            @if($booking->vehicle_type)
            <div class="mx-order-meta">
                <i class="bi bi-speedometer2"></i>
                <span>{{ $booking->vehicle_type === 'company' ? 'Motor Kantor' : 'Motor Pribadi' }}
                    · Estimasi {{ $rp($booking->driver_income) }}</span>
            </div>
            @endif
            @if($booking->customer_notes)
            <div class="mx-order-meta">
                <i class="bi bi-chat-left-text"></i>
                <span>{{ \Illuminate\Support\Str::limit($booking->customer_notes, 100) }}</span>
            </div>
            @endif

            <div class="mx-order-cta">
                <span><i class="bi bi-{{ $ctaIcon }} me-2"></i>{{ $cta }}</span>
                <i class="bi bi-chevron-right"></i>
            </div>
        </a>
        @empty
        <div class="text-center text-muted py-4">
            <i class="bi bi-inbox fs-3 d-block mb-1"></i>
            Belum ada pesanan yang Anda terima.<br>
            <small>Pilih dari daftar “Siap Diantar”.</small>
        </div>
        @endforelse
    </div>
</div>

<div class="section-card mb-3" id="tersedia">
    <div class="section-head">
        <h6><i class="bi bi-truck me-2"></i>Pesanan Siap Diantar</h6>
        <span class="badge bg-primary">{{ $availableBookings->count() }}</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Jadwal</th>
                    <th>Jarak</th>
                    <th>Pembayaran</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($availableBookings as $booking)
                <tr>
                    <td data-label="Kode"><code>{{ $booking->booking_code }}</code></td>
                    <td data-label="Customer">
                        <div class="td-v">
                            <div class="fw-semibold">{{ $booking->customer?->full_name ?? '—' }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($booking->delivery_address, 40) }}</small>
                        </div>
                    </td>
                    <td data-label="Jadwal">{{ $wib($booking->rental_start_at) }}</td>
                    <td data-label="Jarak">{{ number_format((float) $booking->distance_km, 2, ',', '.') }} km</td>
                    <td data-label="Pembayaran">
                        <span class="badge bg-{{ $booking->payment_status_badge }}">{{ $booking->payment_status_label }}</span>
                    </td>
                    <td class="td-actions">
                        <a href="{{ route('driver.bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="section-card mb-3" id="pendapatan">
    <div class="section-head">
        <div>
            <h6><i class="bi bi-wallet2 me-2"></i>Pendapatan Driver</h6>
            <div class="small text-muted mt-1">Hanya pengantaran yang berhasil dan memiliki dokumentasi.</div>
        </div>
        <span class="small text-muted text-nowrap">{{ $totalDeliveries }} antar</span>
    </div>

    <div class="p-3">
        <form method="GET" action="{{ route('driver.dashboard') }}#pendapatan" class="row g-2 align-items-end mb-3">
            <div class="col-6 col-md-4">
                <label class="form-label mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-primary btn-sm w-100" type="submit"><i class="bi bi-filter me-1"></i>Filter</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('driver.dashboard') }}#pendapatan" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>

        <div class="row g-2 mb-3">
            <div class="col-12 col-md-4">
                <div class="border rounded-3 p-3 h-100">
                    <div class="mx-label">Pendapatan Bersih</div>
                    <div class="fs-5 fw-bold text-success">{{ $rp($totalIncome) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded-3 p-3 h-100">
                    <div class="mx-label">Pendapatan Kotor</div>
                    <div class="fs-6 fw-bold">{{ $rp($totalGross) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="border rounded-3 p-3 h-100">
                    <div class="mx-label">Potongan Bensin</div>
                    <div class="fs-6 fw-bold text-warning">{{ $rp($totalFuelDeduction) }}</div>
                </div>
            </div>
        </div>

        <div class="table-responsive border rounded-3">
            <table class="table table-hover table-stack">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Booking</th>
                        <th>Customer</th>
                        <th>Jarak</th>
                        <th>Kendaraan</th>
                        <th>Dasar</th>
                        <th>Potongan</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomeRows as $booking)
                    <tr>
                        <td data-label="Tanggal">{{ $wib($booking->delivered_at, 'd/m/Y H:i') }}</td>
                        <td data-label="Booking"><code>{{ $booking->booking_code }}</code></td>
                        <td data-label="Customer">{{ $booking->customer?->full_name ?? '—' }}</td>
                        <td data-label="Jarak">{{ number_format((float) $booking->distance_km, 2, ',', '.') }} km</td>
                        <td data-label="Kendaraan">{{ $booking->vehicle_type === 'company' ? 'Motor Kantor' : 'Motor Pribadi' }}</td>
                        <td data-label="Dasar">{{ $rp($booking->driver_fee) }}</td>
                        <td data-label="Potongan">{{ $booking->fuel_deduction > 0 ? $rp($booking->fuel_deduction) : '—' }}</td>
                        <td data-label="Pendapatan" class="fw-semibold text-success">{{ $rp($booking->driver_income) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada pendapatan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="section-card" id="riwayat">
    <div class="section-head">
        <h6><i class="bi bi-clock-history me-2"></i>Riwayat Pengantaran</h6>
        <span class="small text-muted">{{ $history->count() }} data</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Unit</th>
                    <th>Pengantaran</th>
                    <th>Pickup</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($history as $booking)
                <tr>
                    <td data-label="Kode"><code>{{ $booking->booking_code }}</code></td>
                    <td data-label="Customer">{{ $booking->customer?->full_name ?? '—' }}</td>
                    <td data-label="Unit">{{ $booking->playstationUnit?->name ?? '—' }}</td>
                    <td data-label="Antar">{{ $wib($booking->delivered_at, 'd/m/Y H:i') }}</td>
                    <td data-label="Pickup">{{ $wib($booking->picked_up_at, 'd/m/Y H:i') }}</td>
                    <td data-label="Status">
                        <span class="badge bg-{{ $booking->booking_status_badge }}">{{ $booking->booking_status_label }}</span>
                    </td>
                    <td class="td-actions">
                        <a href="{{ route('driver.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye me-1"></i>Lihat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pengantaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection