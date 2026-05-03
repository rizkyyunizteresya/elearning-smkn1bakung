<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
<title>E-Learning SMK Bakung</title>
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-smkbakung.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ICON -->
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#d1d3d6] font-sans">
    <form id="form-logout" action="{{ url('/logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
 
<div class="min-h-screen flex flex-col">

   
    <!-- 🔥 NAVBAR -->
    <div class="bg-[#6fb9df] px-6 py-3 shadow-md relative">
    <div class="flex items-center justify-between">

        <!-- ✅ LOGO -->
        <div class="logo">
            <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3">
        
                <!-- LOGO -->
                <img src="{{ asset('images/logo-smkbakung.png') }}" 
                     class="w-10 h-10 object-contain">
        
                <!-- TEXT -->
                <div class="flex flex-col leading-tight">
        
                    <!-- MAIN TITLE -->
                    <h6 class="text-sm font-semibold text-white">
                        E-Learning SMKN 1 Bakung
                    </h6>
        
                    <!-- SUB TITLE -->
                    <span class="text-[11px] text-white/70 italic tracking-wide">
                        Website Pembelajaran Online
                    </span>
        
                </div>
        
            </a>
        </div>

        <!-- 🔥 BUTTON HAMBURGER (HP ONLY) -->
        <button id="menu-btn" class="md:hidden text-white">
            <i class="fa fa-bars text-xl"></i>
        </button>

        <!-- 🔥 MENU -->
        <div id="menu"
    class="hidden md:flex flex-col md:flex-row md:items-center gap-4 md:gap-7 text-sm absolute md:static top-16 left-0 w-full md:w-auto bg-[#6fb9df] md:bg-transparent px-6 py-4 md:p-0 shadow md:shadow-none z-50 md:ml-auto md:mr-16">

            <!-- BERANDA -->
            <a href="{{ route('siswa.dashboard') }}" 
            class="flex items-center gap-2 px-3 py-2 rounded-lg shadow text-gray-800
            {{ request()->routeIs('siswa.dashboard') ? 'bg-white' : 'hover:bg-white/70' }}">
                <i data-feather="home" class="w-4 h-4"></i>
                Beranda
            </a>
        
            <!-- MATERI -->
            <a href="{{ route('siswa.materi.index') }}" 
            class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-800
            {{ request()->routeIs('siswa.materi.*') ? 'bg-white shadow' : 'hover:bg-white/70' }}">
                <i data-feather="book-open" class="w-4 h-4"></i>
                Materi
            </a>
        
            <!-- TUGAS -->
            <a href="{{ route('siswa.tugas.index') }}" 
            class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-800
            {{ request()->routeIs('siswa.tugas.*') ? 'bg-white shadow' : 'hover:bg-white/70' }}">
            <i data-feather="file-text" class="w-4 h-4"></i>
             Tugas
            </a>
            
            <!-- NILAI -->
            <a href="{{ route('siswa.nilai.index') }}" 
        class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-800
        {{ request()->routeIs('siswa.nilai.*') ? 'bg-white shadow' : 'hover:bg-white/70' }}">
        <i data-feather="bar-chart-2" class="w-4 h-4"></i>
            Nilai
        </a>
        
            <!-- MEETING -->
    <a href="{{ route('siswa.meeting.index') }}" 
    class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-800
    {{ request()->routeIs('siswa.meeting.*') ? 'bg-white shadow' : 'hover:bg-white/70' }}">
    <i data-feather="video" class="w-4 h-4"></i>
        Meeting
        </a>
        <!-- FORUM -->
<a href="{{ route('siswa.forum.index') }}" 
class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-800
{{ request()->routeIs('siswa.forum.*') ? 'bg-white shadow' : 'hover:bg-white/70' }}">
    <i data-feather="message-circle" class="w-4 h-4"></i>
    Forum
</a>
            <!-- 🔴 LOGOUT (ikut turun di HP) -->
         

<!-- PROFIL -->
@php
$siswa = auth()->user()->siswa;
@endphp

<!-- PROFIL -->
<a href="#" onclick="openModalProfil()" 
   class="flex items-center gap-2 px-3 py-2 rounded-lg text-gray-800 hover:bg-white/70">
    <i data-feather="user" class="w-4 h-4"></i>
    {{ $siswa->nama ?? 'Siswa' }}
</a>

<!-- LOGOUT -->
<button data-swal="logout" data-form="form-logout"
    class="flex items-center gap-2 bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition">
    <i class="fa fa-sign-out-alt"></i>
    Logout
</button>

        </div>

        

    </div>
</div>

    <!-- 🔥 CONTENT -->
    <div class="flex-1 p-6">
        @yield('content')

        @php
$siswa = auth()->user()->siswa;
@endphp

<!-- 🔥 MODAL PROFIL -->
<div id="modalProfil" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6 relative">

        <!-- CLOSE -->
        <button onclick="closeModalProfil()" 
            class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-lg">
            ✖
        </button>

        <!-- HEADER -->
        <div class="text-center mb-5">
            <h2 class="text-xl font-bold text-gray-700">Profil Siswa</h2>
            <p class="text-xs text-gray-400">Informasi data siswa</p>
        </div>

        <!-- FOTO -->
        <div class="flex flex-col items-center mb-6">

            <img 
                src="{{ $siswa->foto ? asset('storage/'.$siswa->foto) : 'https://ui-avatars.com/api/?name='.$siswa->nama }}" 
                class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 shadow">

            <!-- FORM -->
            <form action="{{ route('siswa.profile.upload') }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  class="w-full mt-4 text-center">
                @csrf

                <label class="block text-sm text-gray-500 mb-2">
                    Ganti Foto Profil
                </label>

                <input type="file" name="foto" 
                    class="w-full text-sm border rounded-lg p-2 mb-3">

                <button 
                    class="w-full bg-blue-500 text-white py-2 rounded-lg text-sm font-medium hover:bg-blue-600 transition">
                    Upload Foto
                </button>
            </form>

        </div>

        <!-- DATA -->
        <div class="bg-gray-50 rounded-xl p-4 space-y-3 text-sm">

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Nama</span>
                <span class="font-semibold text-gray-700">{{ $siswa->nama ?? '-' }}</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">NIS</span>
                <span class="font-semibold text-gray-700">{{ $siswa->nis ?? '-' }}</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">NISN</span>
                <span class="font-semibold text-gray-700">{{ $siswa->nisn ?? '-' }}</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-gray-500">Jenis Kelamin</span>
                <span class="font-semibold text-gray-700">
                    {{ $siswa->jenis_kelamin ?? '-' }}
                </span>
            </div>

        </div>

    </div>
</div>
    </div>



    <!-- 🔥 FOOTER -->
    <div class="bg-[#6fb9df] text-center py-3 text-white text-sm">
        © {{ date('Y') }} E-Learning SMK
    </div>

</div>

<script>
    feather.replace()
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/sweetalert-global.js') }}"></script>

@include('layouts.sweetalert')
@stack('scripts')

<script>
    const menuBtn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');

    menuBtn.addEventListener('click', function () {
        menu.classList.toggle('hidden');
    });




    function openModalProfil() {
    document.getElementById('modalProfil').classList.remove('hidden');
    document.getElementById('modalProfil').classList.add('flex');
}

function closeModalProfil() {
    document.getElementById('modalProfil').classList.add('hidden');
}

</script>
</body>
</html>