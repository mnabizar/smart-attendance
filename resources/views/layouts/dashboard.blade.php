
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Smart Attendance</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f7fb;
            color: #1f2937;
        }

        .sidebar {
            min-height: 100vh;
            background: #172554;
            color: #fff;
        }

        .sidebar a {
            color: #dbeafe;
            text-decoration: none;
            display: block;
            padding: 11px 14px;
            border-radius: 8px;
            margin: 4px 0;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1e40af;
            color: #fff;
        }

        .sidebar a.active {
            background: #2563eb;
            color: #fff;
            font-weight: 600;
        }

        .brand {
            font-weight: 700;
            letter-spacing: .2px;
        }

        .stat-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
        }

        .content-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .05);
        }

        .muted {
            color: #64748b;
        }

        @media(max-width: 767px) {
            .sidebar {
                min-height: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="container-fluid">
    <div class="row">

        {{-- SIDEBAR --}}
        <aside class="col-md-2 sidebar p-3">

            {{-- Brand --}}
            <div class="brand fs-5 mb-4">
                Smart Attendance
            </div>

            <div class="small text-uppercase text-white-50 mb-2">
                Menu
            </div>

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard', 'dashboard.admin', 'dashboard.teacher', 'dashboard.parent') ? 'active' : '' }}">

                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            {{-- Data Absensi --}}
            <a href="{{ route('attendance.index') }}"
               class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">

                <i class="bi bi-calendar-check me-2"></i>
                Data Absensi
            </a>

            {{-- MENU KHUSUS ADMIN --}}
            @if(auth()->user()->role === 'admin')

                {{-- Data Siswa --}}
                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? 'active' : '' }}">

                    <i class="bi bi-people me-2"></i>
                    Data Siswa
                </a>

                {{-- Data Kelas --}}
                <a href="{{ route('classes.index') }}"
                   class="{{ request()->routeIs('classes.*') ? 'active' : '' }}">

                    <i class="bi bi-building me-2"></i>
                    Data Kelas
                </a>

                {{-- Data Guru --}}
                <a href="{{ route('accounts.index', ['role' => 'teacher']) }}"
                   class="{{ request()->is('accounts/teacher*') ? 'active' : '' }}">

                    <i class="bi bi-person-workspace me-2"></i>
                    Data Guru
                </a>

                {{-- Data Orang Tua --}}
                <a href="{{ route('accounts.index', ['role' => 'parent']) }}"
                   class="{{ request()->is('accounts/parent*') ? 'active' : '' }}">

                    <i class="bi bi-people me-2"></i>
                    Data Orang Tua
                </a>

                {{-- Perangkat IoT --}}
                <a href="{{ route('devices.index') }}"
                   class="{{ request()->routeIs('devices.*') ? 'active' : '' }}">

                    <i class="bi bi-cpu me-2"></i>
                    Perangkat IoT
                </a>

                {{-- Pengaturan Absensi --}}
                <a href="{{ route('attendance-settings.edit') }}"
                   class="{{ request()->routeIs('attendance-settings.*') ? 'active' : '' }}">

                    <i class="bi bi-clock-history me-2"></i>
                    Pengaturan Absensi
                </a>

            @endif

            {{-- MENU KHUSUS GURU --}}
            @if(auth()->user()->role === 'teacher')

                {{-- Izin dan Sakit Siswa --}}
                <a href="{{ route('teacher.absences.index') }}"
                   class="{{ request()->routeIs('teacher.absences.*') ? 'active' : '' }}">

                    <i class="bi bi-calendar2-check me-2"></i>
                    Izin & Sakit Siswa
                </a>

                {{-- Siswa Perlu Perhatian --}}
                <a href="{{ route('teacher.concerns.index') }}"
                   class="{{ request()->routeIs('teacher.concerns.*') ? 'active' : '' }}">

                    <i class="bi bi-exclamation-circle me-2"></i>
                    Siswa Perlu Perhatian
                </a>

            @endif

            <hr class="border-light">

            {{-- INFORMASI PENGGUNA --}}
            <div class="small mb-2">
                {{ auth()->user()->name }}
            </div>

            <div class="small text-white-50 mb-3">
                {{ ucfirst(auth()->user()->role) }}
            </div>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </button>
            </form>

        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="col-md-10 p-3 p-md-4">

            {{-- Notifikasi sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            {{-- Notifikasi error --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ $errors->first() }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            {{-- Isi halaman --}}
            @yield('content')

        </main>

    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
