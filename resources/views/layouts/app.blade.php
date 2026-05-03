<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<title>E-Learning SMK Bakung</title>
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-smkbakung.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-smkbakung.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo-smkbakung.png') }}">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Fontawesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- SweetAlert -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>

body {
    background: #d1d3d6;
    font-family: 'Poppins', sans-serif;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: #6fb9df;
    position: fixed;
    transition: transform 0.3s ease; /* ✅ tambahan */
}

.logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.4);
    margin-bottom: 10px;
}

.logo img { width: 65px; }

.logo-text {
    font-family: 'Montserrat', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: white;
    margin: 0;
}

.menu-dashboard { margin-top: 80px; }
.menu-main { margin-top: 25px; }

.menu-title {
    color: white;
    font-size: 12px;
    padding-left: 12px;
    margin-bottom: 15px;
    opacity: 0.8;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 10px 14px;
    text-decoration: none;
    font-size: 15px;
    margin-bottom: 8px;
}

.sidebar a:hover {
    background: #5dade2;
    border-radius: 5px;
}

.sidebar .btn-logout {
    display: block;
    color: white;
    padding: 10px 14px;
    font-size: 15px;
    background: none;
    border: none;
    width: 100%;
    text-align: left;
}

.sidebar .btn-logout:hover {
    background: rgba(220, 53, 69, 0.4);
    border-radius: 5px;
}

.content { margin-left: 250px; }
.dashboard-container { padding: 20px; }

/* FIX SweetAlert di atas modal */
.swal2-container { z-index: 99999 !important; }

/* ================= TAMBAHAN RESPONSIVE ================= */
@media (max-width: 768px) {

    .sidebar {
        transform: translateX(-100%);
        z-index: 1050;
    }

    .sidebar.show {
        transform: translateX(0);
    }

    .content {
        margin-left: 0 !important;
    }

}

.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 1040;
    display: none;
}

.sidebar-overlay.show {
    display: block;
}

</style>
</head>


<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <a href="{{ route('admin.dashboard') }}" style="display:flex; align-items:center; gap:8px;">
            <img src="{{ asset('images/logo-smkbakung.png') }}">
            <h6 class="logo-text">E-Learning SMKN 1 Bakung</h6>
        </a>
    </div>

    <div class="menu-dashboard">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa fa-home me-2"></i> Dashboard
        </a>
    </div>

    <div class="menu-main">

        <p class="menu-title">MENU UTAMA</p>
    
        <div class="d-flex flex-column gap-2">
    
            <a href="{{ route('datapendidik.index') }}">
                <i class="fa fa-users me-2"></i> Data Pendidik
            </a>
    
            <a href="{{ route('mapel.index') }}">
                <i class="fa fa-book me-2"></i> Mata Pelajaran
            </a>
    
            <a href="{{ route('kelas.index') }}">
                <i class="fa fa-school me-2"></i> Kelas & Jurusan
            </a>
    
            <a href="{{ route('manajemen.index') }}">
                <i class="fa fa-tasks me-2"></i> Manajemen Akademik
            </a>
    
        </div>
    
        <form id="form-logout" action="{{ url('/logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    
        <button class="btn-logout mt-3"
            data-swal="logout"
            data-form="form-logout">
            <i class="fa fa-sign-out-alt me-2"></i> Logout
        </button>
    
    </div>

</div>

<!-- ✅ OVERLAY TAMBAHAN -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- CONTENT -->
<div class="content">

    <!-- NAVBAR -->
    <div class="card shadow-sm border-0 rounded-0">
        <div class="card-body d-flex justify-content-between align-items-center">

            <!-- ✅ TOMBOL MOBILE -->
            <button class="btn btn-primary d-md-none" id="toggleSidebar">
                <i class="fa fa-bars"></i>
            </button>

            <h5 class="fw-semibold mb-0">
                <i class="fa fa-home me-2 text-primary"></i>
                @yield('page_title', 'Dashboard Admin')
            </h5>
            <div>
                <i class="fa fa-user-circle me-1"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
        </div>
    </div>

    <!-- KONTEN HALAMAN -->
    <div class="dashboard-container">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer class="footer mt-5">
        <div class="card shadow-sm border-0 rounded-0">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span>© {{ date('Y') }} E-Learning SMKN 1 Bakung</span>
                    <span>Powered by Laravel Framework</span>
                </div>
            </div>
        </div>
    </footer>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="{{ asset('js/sweetalert-global.js') }}"></script>

@include('layouts.sweetalert')

@stack('scripts')

<!-- ✅ SCRIPT TAMBAHAN -->
<script>
const toggleBtn = document.getElementById("toggleSidebar");
const sidebar = document.querySelector(".sidebar");
const overlay = document.getElementById("sidebarOverlay");

toggleBtn.addEventListener("click", function () {
    sidebar.classList.toggle("show");
    overlay.classList.toggle("show");
});

overlay.addEventListener("click", function () {
    sidebar.classList.remove("show");
    overlay.classList.remove("show");
});
</script>

</body>
</html>