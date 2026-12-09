<form action="{{ route('driver.bookings.accept', $booking->id) }}" method="POST">
    @csrf

    <div class="row g-2 mb-3">
        <div class="col-sm-6">
            <label class="vehicle-option">
                <input type="radio" name="vehicle_type" value="personal"
                    {{ old('vehicle_type', $booking->vehicle_type) === 'personal' ? 'checked' : '' }} required>
                <span>
                    <strong>Motor Pribadi</strong>
                    <small>Pendapatan: <b>Rp {{ number_format($booking->driver_fee, 0, ',', '.') }}</b></small>
                </span>
            </label>
        </div>

        <div class="col-sm-6">
            <label class="vehicle-option">
                <input type="radio" name="vehicle_type" value="company"
                    {{ old('vehicle_type', $booking->vehicle_type) === 'company' ? 'checked' : '' }} required>
                <span>
                    <strong>Motor Kantor</strong>
                    <small>Pendapatan bersih:
                        <b>Rp {{ number_format(max(0, $booking->driver_fee - $booking->fuel_deduction), 0, ',', '.') }}</b>
                    </small>
                </span>
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-lg-touch w-100" data-loading-text="Memproses...">
        <i class="bi bi-{{ $submitIcon }} me-2"></i>{{ $submitLabel }}
    </button>
</form>