<!DOCTYPE html>
<html lang="en">
<head>
    <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mastermind MBC</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    /* Sidebar base */
    .sidebar {
      position: fixed;
      top: 0; bottom: 0; left: 0;
      width: 220px;
      background: #1e1e2d;
      padding-top: 48px;
      transition: transform 0.3s ease;
      overflow-y: auto;
    }

    .sidebar .nav-link {
      color: #bbb;
      font-size: 15px;
      padding: 10px 15px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .sidebar .nav-link:hover {
      background: #343a40;
      color: #fff;
      transform: translateX(5px);
    }

    .sidebar .nav-link.active {
      background: #0d6efd;
      color: #fff !important;
      font-weight: bold;
    }

    .sidebar .nav-link.sub-link {
      padding-left: 35px;
      font-size: 14px;
    }

    main {
      margin-left: 220px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        z-index: 1030;
      }
      .sidebar.show { transform: translateX(0); }
      main { margin-left: 0; }
    }

    #sidebarOverlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 1025;
    }
    #sidebarOverlay.show { display: block; }

    #sidebarGrup { background-color: #212529; }
    #sidebarGrup .collapse-item { color: #f8f9fa !important; }
    #sidebarGrup .collapse-item:hover {
      background: #343a40;
      border-left: 3px solid #17a2b8;
      color: #17a2b8 !important;
    }
  </style>

  @stack('styles')
</head>

<body>
  <!-- Overlay -->
  <div id="sidebarOverlay" onclick="toggleSidebar()"></div>

  <!-- Top Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Mastermind MBC</a>
      <button class="navbar-toggler" type="button" id="sidebarToggle">
        <span class="navbar-toggler-icon"></span>
      </button>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" data-bs-toggle="dropdown">
            {{ Auth::user()->name ?? 'User' }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#" onclick="confirmLogout()">Logout</a></li>
          </ul>
        </li>
      </ul>

      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;"> @csrf </form>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <nav id="sidebarMenu" class="col-md-2 d-md-block bg-dark sidebar">
        <div class="position-sticky">
          <ul class="nav flex-column mt-3">
            {{-- Dashboard link --}}
            @if(Auth::user()->role === 'admin')
              <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                  <i class="fa fa-chart-line"></i> Dashboard Admin
                </a>
              </li>
            @elseif(Auth::user()->role === 'coach')
              <li class="nav-item">
                <a class="nav-link {{ request()->is('coach/dashboard') ? 'active' : '' }}" href="{{ route('coach.dashboard') }}">
                  <i class="fa fa-chart-line"></i> Dashboard Anda
                </a>
              </li>
            @else
              <li class="nav-item">
                <a class="nav-link {{ request()->is('peserta/dashboard') ? 'active' : '' }}" href="{{ route('peserta.dashboard') }}">
                  <i class="fa fa-chart-line"></i> Dashboard Peserta
                </a>
              </li>
            @endif

            {{-- Task --}}
            @if(auth()->check() && auth()->user()->role != 'admin')
              <li class="nav-item">
                <a class="nav-link {{ request()->is('task*') ? 'active' : '' }}" href="{{ route('task.index') }}">
                  <i class="fa fa-tasks"></i> Task
                </a>
              </li>
            @endif

            {{-- Inisiatif (Coach) --}}
            @if(auth()->check() && auth()->user()->role == 'coach')
              <li class="nav-item">
                <a class="nav-link {{ request()->is('sprints') ? 'active' : '' }}" href="{{ route('sprints.index') }}">
                  <i class="fa fa-clipboard-list"></i> Inisiatif
                </a>
              </li>

              {{-- Sprint --}}
              <li class="nav-item">
                <a class="nav-link {{ request()->is('sprints/gantt*') ? 'active' : '' }}" href="{{ route('sprints.gantt') }}">
                  <i class="fa fa-layer-group"></i> Sprint
                </a>
                <ul class="nav flex-column" id="sprintLinks"></ul>
              </li>
            @endif

            {{-- Grup --}}
            @if(auth()->check() && auth()->user()->role == 'coach')
              <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseGrup">
                  <i class="fas fa-users"></i> Grup
                </a>
                <div id="collapseGrup" class="collapse">
                  <div class="collapse-inner bg-dark rounded" id="sidebarGrup">
                    <div class="px-3 py-2">
                      <button class="btn btn-sm btn-success w-100" data-bs-toggle="modal" data-bs-target="#modalTambahGrupSidebar">
                        <i class="fas fa-plus"></i> Tambah Grup
                      </button>
                    </div>
                    <hr class="my-1 border-light">
                    @forelse(App\Models\Grup::withCount('mentees')->where('created_by', Auth::id())->get() as $g)
                      <a href="{{ route('grup.show', $g->id) }}" class="d-flex justify-content-between align-items-center py-2 px-3 rounded small text-white fw-semibold">
                        <div class="d-flex align-items-center gap-2">
                          <i class="fas fa-layer-group text-info"></i>
                          <span>{{ $g->nama_grup }}</span>
                        </div>
                        <span class="badge bg-info text-dark rounded-pill">{{ $g->mentees_count }}</span>
                      </a>
                    @empty
                      <span class="text-muted fst-italic d-block px-3 py-2">Belum ada grup</span>
                    @endforelse
                  </div>
                </div>
              </li>
            @endif

            {{-- Admin Only --}}
            @if(auth()->user()->role == 'admin')
              <li class="nav-item"><a class="nav-link {{ request()->is('coach*') ? 'active' : '' }}" href="{{ route('coach.index') }}"><i class="fa fa-chalkboard-teacher"></i> Coaches</a></li>
              <li class="nav-item"><a class="nav-link {{ request()->is('settings*') ? 'active' : '' }}" href="{{ route('settings.index') }}"><i class="fa fa-cogs"></i> Settings</a></li>
            @endif
          </ul>
        </div>
      </nav>

      <!-- Main content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        @yield('content')
      </main>
    </div>
  </div>

  <!-- Modal Tambah Grup -->
  <div class="modal fade" id="modalTambahGrupSidebar" tabindex="-1">
    <div class="modal-dialog">
      <form action="{{ route('grup.store') }}" method="POST">@csrf
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title">Tambah Grup</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label>Nama Grup</label>
              <input type="text" name="nama_grup" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const sidebar = document.getElementById('sidebarMenu');
    const overlay = document.getElementById('sidebarOverlay');
    const toggler = document.getElementById('sidebarToggle');

    function toggleSidebar() {
      sidebar.classList.toggle('show');
      overlay.classList.toggle('show');
    }

    if (toggler) toggler.addEventListener('click', toggleSidebar);

    async function loadSidebarSprints() {
      try {
        const res = await fetch("{{ route('sprints.sidebar') }}");
        const sprints = await res.json();
        const container = document.getElementById("sprintLinks");
        container.innerHTML = "";

        if (!sprints.length) {
          container.innerHTML = `<li><small class="text-muted ms-3">Belum ada Sprint</small></li>`;
          return;
        }

        const params = new URLSearchParams(window.location.search);
        const currentSprint = params.get("sprint");

        sprints.forEach(s => {
          if (s.id) {
            const li = document.createElement("li");
            const link = document.createElement("a");
            link.href = `/sprints/gantt?sprint=${s.id}`;
            link.className = "nav-link sub-link";
            link.innerHTML = `<i class="bi bi-kanban"></i> ${s.nama}`;
            if (currentSprint == s.id) link.classList.add("active");
            li.appendChild(link);
            container.appendChild(li);
          }
        });
      } catch (err) {
        console.error("Gagal load sidebar sprints", err);
      }
    }

    document.addEventListener("DOMContentLoaded", loadSidebarSprints);
 function confirmLogout() {
    Swal.fire({
      title: 'Yakin ingin logout?',
      text: "Kamu akan keluar dari sesi saat ini.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Logout',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('logout-form').submit();
      }
    });
  }

  </script>

  @stack('scripts')
</body>
</html>
