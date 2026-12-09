@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')
@php
$rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
$dt = fn ($d, $f = 'd/m/Y H:i') => $d ? $d->timezone('Asia/Jakarta')->format($f) : '—';
$vehicleLabel = $booking->vehicle_type === 'personal' ? 'Motor Pribadi' : ($booking->vehicle_type === 'company' ? 'Motor Kantor' : '—');
@endphp

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2" style="min-width:0;">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary" aria-label="Kembali ke daftar">
            <i class="bi bi-arrow-left"></i><span class="d-none d-sm-inline ms-1">Kembali</span>
        </a>
        <code class="fs-6">{{ $booking->booking_code }}</code>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-{{ $booking->booking_status_badge }}">{{ $booking->booking_status_label }}</span>
        <span class="badge bg-{{ $booking->payment_status_badge }}">{{ $booking->payment_status_label }}</span>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-person me-2"></i>Data Customer</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="mx-label">Nama Lengkap</div>
                        <div class="fw-semibold mx-break">{{ $booking->customer?->full_name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">Nomor HP</div>
                        <div class="fw-semibold">{{ $booking->customer?->phone_number ?? '—' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="mx-label">Alamat Pengiriman</div>
                        <div class="mx-break">{{ $booking->delivery_address ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">Koordinat</div>
                        <div class="small mx-break">{{ $booking->latitude ?? '—' }}, {{ $booking->longitude ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">Jarak</div>
                        <div class="fw-semibold">{{ number_format((float) $booking->distance_km, 2, ',', '.') }} km</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-controller me-2"></i>Detail Sewa</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="mx-label">Paket</div>
                        <div class="fw-semibold">{{ $booking->rentalPackage?->name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">Unit PlayStation</div>
                        <div class="fw-semibold">{{ $booking->playstationUnit?->name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">Mulai Sewa</div>
                        <div class="fw-semibold">{{ $booking->rental_start_at ? $dt($booking->rental_start_at, 'd M Y, H:i') . ' WIB' : '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">Selesai Sewa</div>
                        <div class="fw-semibold">{{ $booking->rental_end_at ? $dt($booking->rental_end_at, 'd M Y, H:i') . ' WIB' : '—' }}</div>
                    </div>
                    @if($booking->customer_notes)
                    <div class="col-12">
                        <div class="mx-label">Catatan</div>
                        <div class="mx-break">{{ $booking->customer_notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6><i class="bi bi-receipt me-2"></i>Riwayat Pembayaran</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-stack">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tipe</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($booking->payments as $payment)
                        <tr>
                            <td data-label="Kode"><code>{{ $payment->payment_code }}</code></td>
                            <td data-label="Tipe">{{ $payment->payment_type === 'initial' ? 'Pembayaran Awal' : 'Pelunasan' }}</td>
                            <td data-label="Nominal">{{ $rp($payment->requested_amount) }}</td>
                            <td data-label="Status">
                                @if($payment->status === 'succeeded')
                                <span class="badge bg-success">Berhasil</span>
                                @elseif($payment->status === 'pending')
                                <span class="badge bg-warning">Menunggu</span>
                                @else
                                <span class="badge bg-danger">{{ $payment->status_label }}</span>
                                @endif
                            </td>
                            <td data-label="Tanggal">{{ $dt($payment->paid_at) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada pembayaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-truck me-2"></i>Penugasan Driver</h6>
            </div>
            <div class="card-body">
                @if($booking->driver)
                <div class="border rounded-3 p-3 mb-3">
                    <div class="mx-label">Driver Saat Ini</div>
                    <div class="fw-semibold fs-5 mx-break">{{ $booking->driver->name }}</div>
                </div>
                @else
                <div class="alert alert-light border small">Belum ada driver yang menerima atau ditugaskan.</div>
                @endif

                @if(in_array($booking->booking_status, ['delivered', 'assigned'], true))
                <form action="{{ route('admin.bookings.assign-driver', $booking->id) }}" method="POST"
                    class="border rounded-3 p-3 bg-light">
                    @csrf

                    <label class="form-label" for="driver_id">{{ $booking->driver ? 'Ganti Driver' : 'Tugaskan Driver' }}</label>
                    <select id="driver_id" name="driver_id" class="form-select mb-3" required>
                        <option value="">Pilih driver...</option>
                        @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ $booking->driver_id === $driver->id ? 'selected' : '' }}>{{ $driver->name }}</option>
                        @endforeach
                    </select>

                    <label class="form-label" for="vehicle_type">Kendaraan</label>
                    <select id="vehicle_type" name="vehicle_type" class="form-select mb-3" required>
                        <option value="personal" {{ $booking->vehicle_type === 'personal' ? 'selected' : '' }}>Motor Pribadi</option>
                        <option value="company" {{ $booking->vehicle_type === 'company' ? 'selected' : '' }}>Motor Kantor</option>
                    </select>

                    <button type="submit" class="btn btn-primary w-100" data-loading-text="Menyimpan...">
                        <i class="bi bi-person-check me-1"></i>Simpan Penugasan
                    </button>
                </form>
                <div class="small text-muted mt-2">Driver yang melakukan pengantaran menjadi driver pickup.</div>
                @elseif($booking->driver)
                <div class="small text-muted">Driver sudah menerima tugas pengantaran.</div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-wallet2 me-2"></i>Pendapatan Driver</h6>
            </div>
            <div class="card-body">
                <div class="mx-row"><span>Ongkir Customer</span><strong>{{ $rp($booking->delivery_fee) }}</strong></div>
                <div class="mx-row"><span>Pendapatan Kotor</span><strong>{{ $rp($booking->driver_fee) }}</strong></div>
                <div class="mx-row"><span>Potongan Bensin</span><strong class="text-danger">{{ $rp($booking->fuel_deduction) }}</strong></div>
                <hr class="my-2">
                <div class="mx-row"><span class="fw-semibold text-body">Pendapatan Bersih</span><strong class="text-success">{{ $rp($booking->driver_income) }}</strong></div>
                @if($booking->vehicle_type)
                <div class="small text-muted mt-1">Kendaraan: {{ $vehicleLabel }}</div>
                @endif
            </div>
        </div>

        @if($booking->delivery_photo_path)
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-camera me-2"></i>Dokumentasi Pengantaran</h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.bookings.photo', $booking->id) }}" target="_blank" rel="noopener">
                    <img src="{{ route('admin.bookings.photo', $booking->id) }}" alt="Dokumentasi customer dan unit PS" class="mx-photo" loading="lazy">
                </a>
                <div class="small text-muted mt-2">
                    Diambil {{ $booking->delivery_photo_taken_at ? $dt($booking->delivery_photo_taken_at, 'd M Y, H:i') : '—' }} WIB
                </div>
            </div>
        </div>
        @endif

        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-clock-history me-2"></i>Timeline</h6>
            </div>
            <div class="card-body">
                <div class="mx-row"><span>Driver Ditugaskan</span><span>{{ $dt($booking->driver_assigned_at) }}</span></div>
                <div class="mx-row"><span>Mulai Pengantaran</span><span>{{ $dt($booking->delivery_started_at) }}</span></div>
                <div class="mx-row"><span>Selesai Antar</span><span>{{ $dt($booking->delivered_at) }}</span></div>
                <div class="mx-row"><span>Pickup Dimulai</span><span>{{ $dt($booking->pickup_started_at) }}</span></div>
                <div class="mx-row"><span>PS Diambil</span><span>{{ $dt($booking->picked_up_at) }}</span></div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-cash-stack me-2"></i>Ringkasan Tagihan</h6>
            </div>
            <div class="card-body">
                <div class="mx-row"><span>Harga Paket</span><strong>{{ $rp($booking->package_price) }}</strong></div>
                <div class="mx-row"><span>Biaya Pengiriman</span><strong>{{ $rp($booking->delivery_fee) }}</strong></div>
                <div class="mx-row"><span>Diskon</span><strong>{{ $rp($booking->discount_amount) }}</strong></div>
                <hr class="my-2">
                <div class="mx-row"><span class="fw-semibold text-body">Total</span><strong>{{ $rp($booking->total_amount) }}</strong></div>
                <div class="mx-row"><span>Sisa</span><strong class="text-danger">{{ $rp($booking->remaining_amount) }}</strong></div>
            </div>
        </div>

        @if(in_array($booking->booking_status, ['pending_payment', 'delivered', 'assigned'], true))
        <div class="card border-danger-subtle">
            <div class="card-header" style="background:var(--mx-danger);">
                <h6><i class="bi bi-x-circle me-2"></i>Batalkan Pesanan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST">
                    @csrf
                    <label class="form-label" for="reason">Alasan pembatalan</label>
                    <input type="text" id="reason" name="reason" class="form-control mb-3" placeholder="Opsional">

                    <button type="submit" class="btn btn-danger w-100"
                        data-loading-text="Membatalkan..."
                        onclick="return confirm('Yakin membatalkan pesanan ini?')">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection