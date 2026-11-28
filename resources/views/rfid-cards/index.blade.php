
@extends('layouts.dashboard')

@section('title', 'Manajemen Kartu RFID')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Manajemen Kartu RFID</h3>
        <p class="text-muted mb-0">
            Kelola kartu RFID yang terhubung dengan siswa.
        </p>
    </div>

    <a href="{{ route('rfid-cards.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Daftarkan Kartu
    </a>
</div>

<div class="card content-card">
    <div class="card-body">

        <form method="GET" action="{{ route('rfid-cards.index') }}"
              class="row g-2 mb-4">

            <div class="col-md-6">
                <input type="text"
                    name="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Cari UID, nama, atau NIS siswa...">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('status') === '1')>
                        Aktif
                    </option>
                    <option value="0" @selected(request('status') === '0')>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    Cari
                </button>

                <a href="{{ route('rfid-cards.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>UID Kartu</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($cards as $card)
                        <tr>
                            <td>{{ $cards->firstItem() + $loop->index }}</td>

                            <td>
                                <code>{{ $card->uid }}</code>
                            </td>

                            <td class="fw-semibold">
                                {{ $card->student?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $card->student?->student_number ?? '-' }}
                            </td>

                            <td>
                                {{ $card->student?->schoolClass?->class_name ?? '-' }}
                            </td>

                            <td>
                                @if($card->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('rfid-cards.edit', $card) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                @if($card->is_active)
                                    <form
                                        action="{{ route('rfid-cards.destroy', $card) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Nonaktifkan kartu ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                @else
                                    <form
                                        action="{{ route('rfid-cards.activate', $card) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Aktifkan kembali kartu ini?')">

                                        @csrf

                                        <button class="btn btn-sm btn-success">
                                            Aktifkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada kartu RFID yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $cards->links() }}

    </div>
</div>

@endsection
