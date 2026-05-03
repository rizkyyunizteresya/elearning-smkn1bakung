<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>E-Learning SMK Bakung</title>
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-smkbakung.png') }}">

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

/* JARAK KHUSUS PER MENU */
.menu-section { margin-top: 20px; }
.menu-dashboard { margin-top: 50px; }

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

    <!-- LOGO -->
    <div class="logo">
        <a href="{{ route('guru.dashboard') }}" style="display:flex; align-items:center; gap:8px;">
            <img src="{{ asset('images/logo-smkbakung.png') }}">
            <h6 class="logo-text">E-Learning SMKN 1 Bakung</h6>
        </a>
    </div>

    <!-- DASHBOARD -->
    <div class="menu-dashboard">
        <a href="{{ route('guru.dashboard') }}">
            <i class="fa fa-home me-2"></i> Dashboard
        </a>
    </div>

    <!-- MENU AKADEMIK -->
    <div class="menu-section">
        <p class="menu-title">AKADEMIK</p>

        <a href="{{ route('guru.materi.index') }}">
            <i class="fa fa-book-open me-2"></i> Manajemen Materi
        </a>

        <a href="{{ route('guru.tugas.index') }}">
            <i class="fa fa-clipboard-question me-2"></i>Tugas & Kuis
        </a>

        <a href="{{ route('guru.nilai.index') }}">
            <i class="fa fa-chart-line me-2"></i> Nilai
        </a>
    </div>

    <!-- MENU INTERAKSI -->
    <div class="menu-section">
        <p class="menu-title">INTERAKSI</p>

        <a href="{{ route('guru.meeting.index') }}">
            <i class="fa fa-video me-2"></i> Meeting Video
        </a>

        <a href="{{ route('guru.forum.index') }}">
            <i class="fa fa-comments me-2"></i> Forum Diskusi
        </a>
    </div>

    <!-- LOGOUT -->
    <div class="menu-section">

        <form id="form-logout" action="{{ url('/logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <button class="btn-logout"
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
                <i class="fa fa-chalkboard-teacher me-2 text-primary"></i>
                @yield('page_title', 'Dashboard Guru')
            </h5>

             <!-- PROFIL DATA GURU  -->
            @php
            $guru = auth()->user()->guru;
            @endphp
            
            <div onclick="openModalGuru()" style="cursor:pointer;" 
                 class="d-flex align-items-center gap-2">
            
                <img 
                    src="{{ $guru->foto ? asset('storage/'.$guru->foto) : 'https://ui-avatars.com/api/?name='.$guru->nama_guru }}" 
                    class="rounded-circle"
                    width="35" height="35"
                    style="object-fit:cover;">
            
                <div class="d-flex flex-column">
                    <span class="fw-semibold" style="font-size:14px;">
                        {{ $guru->nama_guru ?? 'Guru' }}
                    </span>
                    <small class="text-muted" style="font-size:11px;">
                        Guru
                    </small>
                </div>
            
            </div>
       
        </div>



    </div>

    <!-- KONTEN -->
    <div class="dashboard-container">
        @yield('content')
        @php
$guru = auth()->user()->guru;
@endphp

<!-- 🔥 MODAL PROFIL GURU -->
<div class="modal fade" id="modalGuru" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow border-0">

            <!-- HEADER -->
            <div class="modal-header border-0 justify-content-center position-relative pb-2">
                <h5 class="modal-title fw-semibold text-center w-100">
                    Profil Guru
                </h5>
                <button type="button"
    class="btn-close position-absolute top-0 end-0 m-3"
    onclick="closeModalGuru()">
</button>
            </div>

            <!-- BODY -->
            <div class="modal-body px-4 pt-3 pb-4">

                <!-- FOTO -->
                <div class="text-center mb-4">
                    <img 
                        src="{{ $guru->foto ? asset('storage/'.$guru->foto) : 'https://ui-avatars.com/api/?name='.$guru->nama_guru }}" 
                        class="rounded-circle shadow"
                        width="110" height="110"
                        style="object-fit:cover; border:5px solid #e3f2fd;">
                </div>

                <!-- FORM UPLOAD -->
                <div class="mb-4">
                    <form action="{{ route('guru.profile.upload') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf

                        <label class="form-label text-muted small mb-2">
                            Ganti Foto Profil
                        </label>

                        <input type="file" name="foto" class="form-control mb-3">

                        <button class="btn btn-primary w-100">
                            Upload Foto
                        </button>
                    </form>
                </div>

                <!-- DATA -->
                <div class="bg-light rounded-3 p-3 small">

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Nama</span>
                        <strong>{{ $guru->nama_guru ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">NIP</span>
                        <strong>{{ $guru->nip ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Jenis Kelamin</span>
                        <strong>{{ $guru->jenis_kelamin ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Email</span>
                        <strong>{{ $guru->email ?? '-' }}</strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted">No Telp</span>
                        <strong>{{ $guru->no_telp ?? '-' }}</strong>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
</div>


    

    <!-- FOOTER -->
    <footer class="footer mt-5">
        <div class="card shadow-sm border-0 rounded-0">
            <div class="card-body d-flex justify-content-between">
                <span>© {{ date('Y') }} E-Learning SMKN 1 Bakung</span>
                <span>Powered by Laravel Framework</span>
            </div>
        </div>
    </footer>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

function openModalGuru() {
    let modal = new bootstrap.Modal(document.getElementById('modalGuru'));
    modal.show();
}

function closeModalGuru() {
    let modalEl = document.getElementById('modalGuru');
    let modal = bootstrap.Modal.getInstance(modalEl);
    modal.hide();
}
</script>

</body>
</html>