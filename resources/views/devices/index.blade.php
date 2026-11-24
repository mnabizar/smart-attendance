
@extends('layouts.dashboard')

@section('title', 'Perangkat IoT')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Perangkat IoT</h3>
        <p class="text-muted mb-0">
            Kelola perangkat ESP32 untuk sistem absensi.
        </p>
    </div>

    <a href="{{ route('devices.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Perangkat
    </a>
</div>

<div class="card content-card">
    <div class="card-body">

        <form method="GET" action="{{ route('devices.index') }}"
            class="mb-3">
            <div class="input-group">
                <input type="text" name="search"
                    class="form-control"
                    placeholder="Cari kode, nama, atau lokasi perangkat..."
                    value="{{ request('search') }}">

                <button class="btn btn-primary">Cari</button>

                <a href="{{ route('devices.index') }}"
                    class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Perangkat</th>
                        <th>Nama Perangkat</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Terakhir Terhubung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($devices as $device)
                        <tr>
                            <td>{{ $devices->firstItem() + $loop->index }}</td>

                            <td>
                                <code>{{ $device->device_code }}</code>
                            </td>

                            <td>{{ $device->device_name }}</td>

                            <td>{{ $device->location ?? '-' }}</td>

                            <td>
                                @if($device->is_active)
                                    <span class="badge bg-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $device->last_seen_at
                                    ? $device->last_seen_at->format('d/m/Y H:i:s')
                                    : 'Belum pernah terhubung' }}
                            </td>

                            <td>
                                <a href="{{ route('devices.edit', $device) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                @if($device->is_active)
                                    <form
                                        action="{{ route('devices.destroy', $device) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Nonaktifkan perangkat ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Belum ada perangkat yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $devices->links() }}

    </div>
</div>

@endsection
