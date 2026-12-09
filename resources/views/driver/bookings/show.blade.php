@extends('layouts.driver')
@section('title', 'Detail Pesanan')

@section('content')
@php
$isMyBooking = $booking->driver_id && (string) $booking->driver_id === (string) auth('driver')->id();
$isPickupDue = $booking->booking_status === 'arrived' && $booking->rental_end_at && now()->gte($booking->rental_end_at);
$rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
$wib = fn ($d, $f = 'd M Y, H:i') => $d ? $d->timezone('Asia/Jakarta')->format($f) . ' WIB' : '—';
$vehicleLabel = $booking->vehicle_type === 'personal' ? 'Motor Pribadi' : ($booking->vehicle_type === 'company' ? 'Motor Kantor' : '—');

if ($booking->booking_status === 'delivered' && !$booking->driver_id) {
$next = ['action', 'hand-thumbs-up', 'Terima pesanan ini', 'Pilih kendaraan lalu tekan Terima Pesanan.'];
} elseif ($isMyBooking && in_array($booking->booking_status, ['assigned', 'delivered'], true)) {
$next = ['action', 'person-check', 'Konfirmasi penerimaan', 'Admin menugaskan pesanan ini kepada Anda.'];
} elseif ($isMyBooking && $booking->booking_status === 'on_delivery') {
$next = ['info', 'truck', 'Sedang diantar',
$booking->payment_status !== 'paid' ? 'Selesaikan pelunasan, lalu upload foto dokumentasi.' : 'Antar ke customer, lalu upload foto customer + unit PS.'];
} elseif ($isMyBooking && $booking->booking_status === 'arrived') {
$next = $isPickupDue
? ['action', 'arrow-return-left', 'Waktunya pickup', 'Ambil unit PS dari customer, lalu konfirmasi.']
: ['wait', 'hourglass-split', 'Menunggu waktu sewa berakhir', 'Pickup dilakukan setelah ' . $wib($booking->rental_end_at, 'd M, H:i') . '.'];
} elseif ($isMyBooking && $booking->booking_status === 'completed') {
$next = ['done', 'check-all', 'Pesanan selesai', 'Unit sudah kembali. Tidak ada tindakan lagi.'];
} else {
$next = ['wait', 'info-circle', $booking->booking_status_label, 'Lihat detail pesanan di bawah.'];
}
@endphp

<div id="driverBookingContext"
    data-booking-id="{{ $booking->id }}"
    data-snap-token="{{ $snapToken ?? '' }}"
    data-csrf-token="{{ csrf_token() }}"></div>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <a href="{{ route('driver.dashboard') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <span class="badge bg-{{ $booking->booking_status_badge }}">{{ $booking->booking_status_label }}</span>
        @if($booking->latitude && $booking->longitude)
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $booking->latitude }},{{ $booking->longitude }}"
            target="_blank" rel="noopener" class="btn btn-sm btn-success">
            <i class="bi bi-map me-1"></i>Buka Rute
        </a>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5 order-1 order-lg-2">
        <div class="mx-banner is-{{ $next[0] }} mb-3">
            <i class="bi bi-{{ $next[1] }}"></i>
            <div>
                <strong>{{ $next[2] }}</strong>
                <small>{{ $next[3] }}</small>
            </div>
        </div>

        @if($booking->booking_status === 'delivered' && !$booking->driver_id)
        <div class="card mb-3 border-primary">
            <div class="card-header">
                <h6><i class="bi bi-check2-square me-2"></i>Terima Pesanan</h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">Pilih kendaraan yang Anda gunakan. Pilihan ini menentukan pendapatan driver.</p>
                @include('driver.bookings._accept-form', ['booking' => $booking, 'submitLabel' => 'Terima Pesanan', 'submitIcon' => 'hand-thumbs-up'])
            </div>
        </div>
        @endif

        @if($isMyBooking && in_array($booking->booking_status, ['assigned', 'delivered'], true))
        <div class="card mb-3 border-primary">
            <div class="card-header">
                <h6><i class="bi bi-person-check me-2"></i>Pesanan Ditugaskan ke Anda</h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">Admin menugaskan pesanan ini kepada Anda. Konfirmasi penerimaan dan pilih kendaraan.</p>
                @include('driver.bookings._accept-form', ['booking' => $booking, 'submitLabel' => 'Konfirmasi Terima', 'submitIcon' => 'play-circle'])
            </div>
        </div>
        @endif

        @if($isMyBooking && $booking->booking_status === 'on_delivery')
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-truck me-2"></i>Penugasan Driver</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="mx-label">Kendaraan</div><strong>{{ $vehicleLabel }}</strong>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Pendapatan Bersih</div><strong class="text-success">{{ $rp($booking->driver_income) }}</strong>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Pendapatan Dasar</div><strong>{{ $rp($booking->driver_fee) }}</strong>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Potongan Bensin</div><strong class="text-danger">{{ $rp($booking->fuel_deduction) }}</strong>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($booking->payment_status === 'partial' && $isMyBooking && $booking->booking_status === 'on_delivery')
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-wallet2 me-2"></i>Pelunasan</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="mx-label">Sisa tagihan</div>
                    <div class="fs-4 fw-bold">{{ $rp($booking->remaining_amount) }}</div>
                </div>

                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn flex-fill method-tab active" id="tabQris"><i class="bi bi-qr-code me-1"></i>QRIS</button>
                    <button type="button" class="btn flex-fill method-tab" id="tabCash"><i class="bi bi-cash-coin me-1"></i>Tunai</button>
                </div>

                <div id="panelQris">
                    @if($snapToken && $clientKey)
                    <button type="button" class="btn btn-primary btn-lg-touch w-100" id="snapRemBtn">
                        <i class="bi bi-qr-code me-2"></i>Tampilkan QRIS
                    </button>
                    @else
                    <button type="button" class="btn btn-primary btn-lg-touch w-100" id="createRemBtn">
                        <i class="bi bi-qr-code me-2"></i>Buat QRIS Pelunasan
                    </button>
                    @endif
                    <div id="remStatus" class="small mt-2" role="status"></div>
                </div>

                <div id="panelCash" style="display:none;">
                    <div class="alert alert-warning py-2 small">
                        Pastikan uang tunai sebesar <strong>{{ $rp($booking->remaining_amount) }}</strong> sudah diterima.
                    </div>
                    <button type="button" class="btn btn-warning btn-lg-touch w-100" id="cashSettleBtn">
                        <i class="bi bi-cash-coin me-2"></i>Konfirmasi Terima Tunai
                    </button>
                    <div id="cashStatus" class="small mt-2" role="status"></div>
                </div>
            </div>
        </div>
        @endif

        @if($isMyBooking && $booking->booking_status === 'on_delivery')
        <div class="card mb-3 border-success">
            <div class="card-header" style="background:var(--mx-success);">
                <h6><i class="bi bi-camera me-2"></i>Dokumentasi Pengantaran</h6>
            </div>
            <div class="card-body">
                @if($booking->delivery_photo_path)
                <img src="{{ route('driver.bookings.photo', $booking->id) }}" alt="Dokumentasi customer dan unit PS" class="mx-photo mb-3">
                @endif

                @if($booking->payment_status !== 'paid')
                <div class="alert alert-warning py-2 small mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Pelunasan harus selesai sebelum pengantaran dikonfirmasi.
                </div>
                @else
                <div class="alert alert-light border small">
                    <strong>Wajib:</strong> upload satu foto yang memperlihatkan customer dan unit PlayStation dalam dokumentasi yang sama.
                </div>

                <form action="{{ route('driver.bookings.complete-delivery', $booking->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label" for="delivery_photo">Foto Customer + Unit PS</label>
                    <input type="file" id="delivery_photo" name="delivery_photo" class="form-control"
                        accept="image/jpeg,image/png,image/webp" required>
                    <div class="form-text">Upload dari galeri HP. Maksimal 5 MB.</div>
                    <img id="photoPreview" alt="Pratinjau foto" class="mx-photo mt-2" style="display:none;">
                    <div id="photoError" class="text-danger small mt-1"></div>

                    @error('delivery_photo')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="btn btn-success btn-lg-touch w-100 mt-3"
                        data-loading-text="Mengunggah..."
                        onclick="return confirm('Pastikan foto customer + unit PS sudah benar. Selesaikan pengantaran?')">
                        <i class="bi bi-check2-circle me-2"></i>Selesaikan Pengantaran
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif

        @if($booking->booking_status === 'arrived' && $isMyBooking)
        <div class="card mb-3 border-success">
            <div class="card-header" style="background:var(--mx-success);">
                <h6><i class="bi bi-house-check me-2"></i>Pengantaran Selesai</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-success py-2 small">
                    <i class="bi bi-check-circle me-1"></i>
                    Pengantaran dikonfirmasi pada {{ $wib($booking->delivered_at) }}.
                </div>
                @if($booking->delivery_photo_path)
                <img src="{{ route('driver.bookings.photo', $booking->id) }}" alt="Dokumentasi customer dan unit PS" class="mx-photo">
                @endif
            </div>
        </div>

        <div class="card mb-3 border-warning">
            <div class="card-header" style="background:#F59E0B;color:#1F2937;">
                <h6><i class="bi bi-arrow-return-left me-2"></i>Pengambilan Unit</h6>
            </div>
            <div class="card-body">
                @if($isPickupDue)
                <p class="small mb-3">Waktu sewa sudah selesai. Silakan ambil kembali unit PlayStation dari customer.</p>
                <form action="{{ route('driver.bookings.complete-pickup', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-lg-touch w-100"
                        data-loading-text="Memproses..."
                        onclick="return confirm('Konfirmasi bahwa unit PlayStation sudah benar-benar diambil dari customer?')">
                        <i class="bi bi-check2-square me-2"></i>Konfirmasi PS Sudah Diambil
                    </button>
                </form>
                @else
                <div class="alert alert-warning py-2 small mb-0">
                    Belum waktunya pengambilan. Driver yang sama tetap bertanggung jawab mengambil unit setelah waktu sewa selesai.
                </div>
                @endif
            </div>
        </div>
        @endif

        @if($booking->booking_status === 'completed' && $isMyBooking)
        <div class="card mb-3 border-success">
            <div class="card-header" style="background:var(--mx-success);">
                <h6><i class="bi bi-check-all me-2"></i>Pesanan Selesai</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-success py-2 small mb-2">Unit sudah dikonfirmasi kembali dan pesanan telah selesai.</div>
                <div class="small text-muted">Diambil pada {{ $wib($booking->picked_up_at) }}.</div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-7 order-2 order-lg-1">
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="bi bi-person me-2"></i>Data Customer</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="mx-label">Nama</div>
                        <div class="fw-semibold fs-5 mx-break">{{ $booking->customer?->full_name ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="mx-label">WhatsApp</div>
                        @if($booking->customer?->phone_number)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $booking->customer->phone_number) }}"
                            target="_blank" rel="noopener" class="btn btn-sm btn-success mt-1">
                            <i class="bi bi-whatsapp me-1"></i>{{ $booking->customer->phone_number }}
                        </a>
                        @else
                        <div>—</div>
                        @endif
                    </div>
                    <div class="col-12">
                        <div class="mx-label">Alamat Pengiriman</div>
                        <div class="mx-break">{{ $booking->delivery_address ?? '—' }}</div>
                    </div>
                    @if($booking->customer_notes)
                    <div class="col-12">
                        <div class="mx-label">Catatan Customer</div>
                        <div class="mx-break">{{ $booking->customer_notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6><i class="bi bi-controller me-2"></i>Detail Sewa</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="mx-label">Paket</div>
                        <div class="fw-semibold">{{ $booking->rentalPackage?->name ?? '—' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Unit</div>
                        <div class="fw-semibold">{{ $booking->playstationUnit?->name ?? '—' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Mulai</div>
                        <div class="fw-semibold">{{ $wib($booking->rental_start_at) }}</div>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Selesai</div>
                        <div class="fw-semibold">{{ $wib($booking->rental_end_at) }}</div>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Jarak</div>
                        <div class="fw-semibold">{{ number_format((float) $booking->distance_km, 2, ',', '.') }} km</div>
                    </div>
                    <div class="col-6">
                        <div class="mx-label">Kode Booking</div><code>{{ $booking->booking_code }}</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($clientKey)
<script src="{{ config('services.midtrans.snap_js_url') }}" data-client-key="{{ $clientKey }}"></script>
@endif

<script>
    (function() {
        const context = document.getElementById('driverBookingContext');
        if (!context) return;

        const bookingId = context.dataset.bookingId;
        const snapToken = context.dataset.snapToken;
        const csrfToken = context.dataset.csrfToken;

        const qrisTab = document.getElementById('tabQris');
        const cashTab = document.getElementById('tabCash');
        const qrisPanel = document.getElementById('panelQris');
        const cashPanel = document.getElementById('panelCash');

        qrisTab?.addEventListener('click', function() {
            if (qrisPanel) qrisPanel.style.display = '';
            if (cashPanel) cashPanel.style.display = 'none';
            qrisTab.classList.add('active');
            cashTab?.classList.remove('active');
        });

        cashTab?.addEventListener('click', function() {
            if (cashPanel) cashPanel.style.display = '';
            if (qrisPanel) qrisPanel.style.display = 'none';
            cashTab.classList.add('active');
            qrisTab?.classList.remove('active');
        });

        document.getElementById('snapRemBtn')?.addEventListener('click', function() {
            if (!snapToken || !window.snap) return;
            window.snap.pay(snapToken, {
                onSuccess: function() {
                    window.location.reload();
                },
                onPending: function() {
                    window.location.reload();
                }
            });
        });

        function showError(el, message) {
            if (!el) return;
            el.innerHTML = '';
            const span = document.createElement('span');
            span.className = 'text-danger';
            span.textContent = String(message);
            el.appendChild(span);
        }

        const qrisLabel = '<i class="bi bi-qr-code me-2"></i>Buat QRIS Pelunasan';
        const cashLabel = '<i class="bi bi-cash-coin me-2"></i>Konfirmasi Terima Tunai';

        document.getElementById('createRemBtn')?.addEventListener('click', async function() {
            const button = this;
            const status = document.getElementById('remStatus');
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Membuat QRIS...';

            try {
                const response = await fetch('/driver/pesanan/' + bookingId + '/qris-pelunasan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (!data.success || !data.snap_token || !window.snap) {
                    throw new Error(data.message || 'Gagal membuat QRIS.');
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: function() {
                        window.location.reload();
                    },
                    onPending: function() {
                        window.location.reload();
                    },
                    onClose: function() {
                        button.disabled = false;
                        button.innerHTML = qrisLabel;
                    }
                });
            } catch (error) {
                showError(status, error.message || 'Gagal membuat QRIS.');
                button.disabled = false;
                button.innerHTML = qrisLabel;
            }
        });

        document.getElementById('cashSettleBtn')?.addEventListener('click', async function() {
            const button = this;
            const status = document.getElementById('cashStatus');

            if (!window.confirm('Pastikan uang tunai sudah diterima dari customer. Lanjutkan?')) return;

            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

            try {
                const response = await fetch('/driver/pesanan/' + bookingId + '/cash-pelunasan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.success) {
                    window.location.reload();
                    return;
                }
                throw new Error(data.message || 'Gagal mencatat pembayaran.');
            } catch (error) {
                showError(status, error.message || 'Gagal mencatat pembayaran.');
                button.disabled = false;
                button.innerHTML = cashLabel;
            }
        });

        const photoInput = document.getElementById('delivery_photo');
        photoInput?.addEventListener('change', function() {
            const preview = document.getElementById('photoPreview');
            const err = document.getElementById('photoError');
            const file = photoInput.files && photoInput.files[0];
            if (err) err.textContent = '';
            if (preview) preview.style.display = 'none';
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                if (err) err.textContent = 'Ukuran foto melebihi 5 MB. Pilih foto lain.';
                photoInput.value = '';
                return;
            }
            if (preview) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    })();
</script>
@endpush