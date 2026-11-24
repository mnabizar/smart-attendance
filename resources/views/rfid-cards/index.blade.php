
@extends('layouts.dashboard')

@section('title', 'Data Kartu RFID')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Kartu RFID</h3>
        <p class="text-muted mb-0">Kelola kartu RFID milik siswa.</p>
    </div>

    <a href="{{ route('rfid-cards.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kartu
    </a>
</div>

<div class="card content-card">
    <div class="card-body">
        <form method="GET" action="{{ route('rfid-cards.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari UID atau nama siswa..."
                    value="{{ request('search') }}">
                <button class="btn btn-primary">Cari</button>
                <a href="{{ route('rfid-cards.index') }}" class="btn btn-outline-secondary">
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
                            <td><code>{{ $card->uid }}</code></td>
                            <td>{{ $card->student?->name ?? '-' }}</td>
                            <td>{{ $card->student?->student_number ?? '-' }}</td>
                            <td>{{ $card->student?->schoolClass?->class_name ?? '-' }}</td>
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
                                    <form action="{{ route('rfid-cards.destroy', $card) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('Nonaktifkan kartu RFID ini?')">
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
