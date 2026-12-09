@extends('layouts.admin')

@section('title', $section === 'driver-income' ? 'Pendapatan Driver' : 'Dashboard Admin')
@section('page-title', $section === 'driver-income' ? 'Pendapatan Driver' : 'Dashboard')

@section('content')

@if($section !== 'driver-income')

<div class="row g-2 g-md-3 mb-3">
    <div class="col-6 col-lg-3">
        <x-stat-card label="Pesanan Hari Ini" :value="$totalOrdersToday" icon="bag-check"
            :href="route('admin.bookings.index')" />
    </div>
    <div class="col-6 col-lg-3">
        <x-stat-card label="Menunggu Bayar" :value="$pendingPayment" icon="clock" tone="warning"
            :href="route('admin.bookings.index', ['booking_status' => 'pending_payment'])" />
    </div>
    <div class="col-6 col-lg-3">
        <x-stat-card label="Siap Diantar" :value="$readyToDeliver" icon="truck" tone="info"
            :href="route('admin.bookings.index', ['booking_status' => 'delivered'])" />
    </div>
    <div class="col-6 col-lg-3">
        <x-stat-card label="Sudah Sampai" :value="$arrived" icon="house-check" tone="success"
            :href="route('admin.bookings.index', ['booking_status' => 'arrived'])" />
    </div>
</div>

<div class="row g-2 g-md-3 mb-4">
    <div class="col-12 col-md-4">
        <x-stat-card label="Pemasukan Hari Ini"
            :value="'Rp ' . number_format($incomeToday, 0, ',', '.')" icon="cash-stack" sm />
    </div>
    <div class="col-12 col-md-4">
        <x-stat-card label="Pemasukan Bulan Ini"
            :value="'Rp ' . number_format($incomeMonth, 0, ',', '.')" icon="graph-up-arrow" sm />
    </div>
    <div class="col-6 col-md-2">
        <x-stat-card label="Unit Aktif" :value="$activeUnits" icon="controller" tone="success" />
    </div>
    <div class="col-6 col-md-2">
        <x-stat-card label="Maintenance" :value="$maintenanceUnits" icon="tools" tone="warning" />
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h6><i class="bi bi-list-ul me-2"></i>Pesanan Terbaru</h6>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-on-dark">Lihat Semua</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-stack">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Paket</th>
                    <th>Driver</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status Pesanan</th>
                    <th>Status Bayar</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $b)
                <tr>
                    <td data-label="Kode"><code>{{ $b->booking_code }}</code></td>
                    <td data-label="Customer">{{ $b->customer?->full_name ?? '—' }}</td>
                    <td data-label="Paket">{{ $b->rentalPackage?->name ?? '—' }}</td>
                    <td data-label="Driver">{{ $b->driver?->name ?? '—' }}</td>
                    <td data-label="Jadwal">
                        {{ $b->rental_start_at ? $b->rental_start_at->timezone('Asia/Jakarta')->format('d/m H:i') : '—' }}
                    </td>
                    <td data-label="Total">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                    <td data-label="Status Pesanan">
                        <span class="badge bg-{{ $b->booking_status_badge }}">{{ $b->booking_status_label }}</span>
                    </td>
                    <td data-label="Status Bayar">
                        <span class="badge bg-{{ $b->payment_status_badge }}">{{ $b->payment_status_label }}</span>
                    </td>
                    <td class="td-actions">
                        <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">Belum ada pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@else

<div class="row g-2 g-md-3 mb-3">
    <div class="col-6 col-xl-3">
        <x-stat-card label="Pendapatan Kotor" :value="'Rp ' . number_format($driverIncomeTotals['gross'], 0, ',', '.')" icon="cash-stack" sm />
    </div>
    <div class="col-6 col-xl-3">
        <x-stat-card label="Potongan Bensin" :value="'Rp ' . number_format($driverIncomeTotals['fuel'], 0, ',', '.')" icon="fuel-pump" tone="warning" sm />
    </div>
    <div class="col-6 col-xl-3">
        <x-stat-card label="Pendapatan Bersih" :value="'Rp ' . number_format($driverIncomeTotals['net'], 0, ',', '.')" icon="wallet2" tone="success" sm />
    </div>
    <div class="col-6 col-xl-3">
        <x-stat-card label="Pengantaran Selesai" :value="$driverIncomeTotals['deliveries']" icon="check2-circle" tone="info" sm />
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h6><i class="bi bi-calendar3 me-2"></i>Filter Periode</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="section" value="driver-income">

            <div class="col-6 col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control" required>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control" required>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter me-1"></i>Filter</button>
            </div>
            <div class="col-6 col-md-2">
                <a href="{{ route('admin.dashboard', ['section' => 'driver-income']) }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="small text-muted mt-3">
            Periode laporan: <strong>{{ $startDate }}</strong> sampai <strong>{{ $endDate }}</strong>.
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6><i class="bi bi-people me-2"></i>Pendapatan Driver</h6>
        <span class="small text-muted">{{ $driverIncome->count() }} driver</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle table-stack">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Driver</th>
                    <th>Pengantaran</th>
                    <th>Pendapatan Kotor</th>
                    <th>Potongan Bensin</th>
                    <th>Pendapatan Bersih</th>
                </tr>
            </thead>
            <tbody>
                @forelse($driverIncome as $index => $row)
                <tr>
                    <td data-label="No">{{ $index + 1 }}</td>
                    <td data-label="Driver" class="fw-semibold">{{ $row['driver_name'] }}</td>
                    <td data-label="Pengantaran">{{ $row['deliveries'] }} kali</td>
                    <td data-label="Kotor">Rp {{ number_format($row['gross'], 0, ',', '.') }}</td>
                    <td data-label="Bensin" class="text-warning">Rp {{ number_format($row['fuel'], 0, ',', '.') }}</td>
                    <td data-label="Bersih" class="fw-semibold text-success">Rp {{ number_format($row['net'], 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">Tidak ada pendapatan driver pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>

            @if($driverIncome->count())
            <tfoot>
                <tr>
                    <th colspan="2">TOTAL</th>
                    <th data-label="Pengantaran">{{ $driverIncomeTotals['deliveries'] }} kali</th>
                    <th data-label="Kotor">Rp {{ number_format($driverIncomeTotals['gross'], 0, ',', '.') }}</th>
                    <th data-label="Bensin" class="text-warning">Rp {{ number_format($driverIncomeTotals['fuel'], 0, ',', '.') }}</th>
                    <th data-label="Bersih" class="text-success">Rp {{ number_format($driverIncomeTotals['net'], 0, ',', '.') }}</th>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

@endif

@endsection