<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Manajemen Proyek')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6ff;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .app-shell {
            min-height: 100vh;
            display: flex;
        }
        .app-sidebar {
            width: 250px;
            background: linear-gradient(180deg, #0d6efd, #001c57);
            color: #fff;
        }
        .app-sidebar .brand {
            padding: 1.2rem 1.5rem;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .app-sidebar .brand span.icon {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: rgba(255,255,255,.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .app-sidebar .nav-link {
            color: #dbe6ff;
            border-radius: .75rem;
            margin: .25rem .75rem;
            padding: .6rem .9rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .app-sidebar .nav-link.active,
        .app-sidebar .nav-link:hover {
            background: rgba(255,255,255,.16);
            color: #fff;
        }
        .app-main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .app-header {
            background: #ffffff;
            border-bottom: 1px solid #e4e7f0;
        }
        .app-header-inner {
            padding: .9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .app-page-title h5 {
            margin: 0;
            font-weight: 600;
        }
        .app-content {
            padding: 1.5rem;
        }

        @media (max-width: 768px) {
            .app-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    {{-- SIDEBAR --}}
    <aside class="app-sidebar">
        <div class="brand">
            <span class="icon">P</span>
            <div>
                <div>CRUD Proyek</div>
                <small class="text-white-50">Manajemen data kampus</small>
            </div>
        </div>

        <nav class="mt-3">
            <a href="{{ route('mahasiswa.index') }}"
               class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
                <span class="bi bi-mortarboard"></span>
                <span>Mahasiswa</span>
            </a>
            <a href="{{ route('dosen.index') }}"
               class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                <span class="bi bi-person-badge"></span>
                <span>Dosen</span>
            </a>
            <a href="{{ route('proyek.index') }}"
               class="nav-link {{ request()->routeIs('proyek.*') ? 'active' : '' }}">
                <span class="bi bi-kanban"></span>
                <span>Proyek</span>
            </a>
        </nav>
    </aside>

    {{-- MAIN AREA --}}
    <div class="app-main">
        <header class="app-header">
            <div class="app-header-inner">
                <div class="app-page-title">
                    <h5>@yield('page_title','Dashboard')</h5>
                    <small class="text-muted">@yield('page_subtitle','Kelola data proyek, dosen, dan mahasiswa')</small>
                </div>

                <div class="d-flex align-items-center gap-3">
                    {{-- Tempat notifikasi / profil kecil dll --}}
                    <span class="badge text-bg-light">
                        {{ now()->format('d M Y') }}
                    </span>
                </div>
            </div>
        </header>

        <main class="app-content">
            @if (session('ok'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    {{ session('ok') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
{{-- Bootstrap Icons (untuk ikon di sidebar/action) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</body>
</html>
