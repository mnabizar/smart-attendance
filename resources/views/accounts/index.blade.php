
@extends('layouts.dashboard')

@section('title', 'Data ' . $roleName)

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Data {{ $roleName }}</h3>
        <p class="text-muted mb-0">
            Kelola akun {{ strtolower($roleName) }} Smart Attendance.
        </p>
    </div>

    <a href="{{ route('accounts.create', ['role' => $role]) }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah {{ $roleName }}
    </a>
</div>

<div class="card content-card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar {{ $roleName }}</h5>

            <span class="badge bg-primary">
                {{ $accounts->total() }} akun
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($accounts as $account)
                        <tr>
                            <td>{{ $accounts->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $account->name }}
                            </td>

                            <td>{{ $account->email }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst($account->role) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('accounts.edit', [
                                    'role' => $role,
                                    'user' => $account->id
                                ]) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('accounts.destroy', [
                                        'role' => $role,
                                        'user' => $account->id
                                    ]) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada akun {{ strtolower($roleName) }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $accounts->links() }}

    </div>
</div>

@endsection
