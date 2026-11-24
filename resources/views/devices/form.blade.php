
<div class="mb-3">
    <label class="form-label">Kode Perangkat</label>

    <input type="text"
        name="device_code"
        class="form-control"
        value="{{ old('device_code', $device->device_code ?? '') }}"
        placeholder="Contoh: ESP32-GERBANG-01"
        maxlength="50"
        required>

    <small class="text-muted">
        Kode unik yang digunakan untuk mengenali ESP32.
    </small>
</div>

<div class="mb-3">
    <label class="form-label">Nama Perangkat</label>

    <input type="text"
        name="device_name"
        class="form-control"
        value="{{ old('device_name', $device->device_name ?? '') }}"
        placeholder="Contoh: ESP32 Absensi Gerbang"
        maxlength="100"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Lokasi Perangkat</label>

    <input type="text"
        name="location"
        class="form-control"
        value="{{ old('location', $device->location ?? '') }}"
        placeholder="Contoh: Gerbang Utama Sekolah"
        maxlength="150">
</div>

<div class="mb-3">
    <label class="form-label">Status Perangkat</label>

    <select name="is_active" class="form-select" required>
        <option value="1"
            @selected((string) old('is_active', $device->is_active ?? 1) === '1')>
            Aktif
        </option>

        <option value="0"
            @selected((string) old('is_active', $device->is_active ?? 1) === '0')>
            Nonaktif
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    {{ $buttonText }}
</button>

<a href="{{ route('devices.index') }}"
    class="btn btn-secondary">
    Kembali
</a>
