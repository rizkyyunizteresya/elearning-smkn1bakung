@extends('layouts.siswa')

@section('title','Nilai Siswa')

@section('content')

<div class="min-h-[70vh] flex flex-col">

    <!-- 🔥 HEADER (SESUAIKAN DENGAN MATERI & TUGAS) -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">

        <!-- TITLE -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i data-feather="bar-chart-2" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">
                    Nilai Siswa
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Lihat perkembangan nilai belajarmu dari tugas</p>
            </div>
        </div>

        <!-- 🔍 SEARCH (SESUAI DENGAN MATERI & TUGAS) -->
        <form method="GET" action="{{ route('siswa.nilai.index') }}" 
              class="relative w-full md:w-64">
            <div class="relative group">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari mapel / tugas..."
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300">

                <!-- ICON -->
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 absolute left-3 top-2.5 text-gray-400 group-focus-within:text-[#6fb9df] transition-colors"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>
            </div>
        </form>

    </div>

    <!-- 📦 CARD NILAI (GRID SAMA DENGAN MATERI) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @forelse ($nilai as $item)
        @if($item->status_nilai == 'sudah')
        <a href="{{ route('siswa.tugas.detail', $item->id_tugas) }}" class="block cursor-pointer group">
        @endif

        <!-- 🔥 CARD NILAI (SESUAI DENGAN STYLE MATERI & TUGAS) -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition-all duration-300 relative border border-gray-100 overflow-hidden">
            
            <!-- GRADIENT BORDER TOP (SAMA DENGAN MATERI & TUGAS) -->
            <div class="h-1 bg-gradient-to-r from-[#6fb9df] to-blue-500 rounded-t-2xl"></div>
            
            <div class="p-4 relative">

                <!-- KELAS (KANAN ATAS) - SESUAI DENGAN BADGE MATERI -->
                <div class="absolute top-3 right-3 z-10">
                    <div class="flex items-center gap-1 bg-white/95 backdrop-blur-sm text-gray-700 px-2 py-1 rounded-full text-xs font-medium shadow-sm border border-gray-200">
                        <i class="fa fa-users text-[11px] text-[#6fb9df]"></i>
                        <span>{{ $item->tugas->kelas->nama_kelas ?? '-' }}</span>
                    </div>
                </div>

                <!-- ICON (SESUAI DENGAN MATERI) -->
                <div class="w-10 h-10 bg-blue-50 text-[#6fb9df] flex items-center justify-center rounded-lg mb-3 group-hover:scale-110 transition-transform duration-300">
                    <i data-feather="bar-chart-2" class="w-5 h-5"></i>
                </div>

                <!-- JUDUL -->
                <h3 class="text-base font-semibold text-gray-800 group-hover:text-[#6fb9df] transition-colors duration-300 line-clamp-2">
                    {{ $item->tugas->judul }}
                </h3>

                <!-- MAPEL (STYLE SESUAI TUGAS & MATERI) -->
                <div class="inline-flex items-center gap-1 mt-2 bg-blue-50 text-blue-600 px-2 py-1 rounded-lg text-xs font-medium">
                    <i class="fa fa-book text-[11px]"></i>
                    <span>{{ $item->tugas->mapel->nama_mapel ?? '-' }}</span>
                </div>

                <!-- NAMA SISWA (STYLE SESUAI) -->
                <div class="flex items-center gap-1 mt-2 text-xs text-gray-500">
                    <i class="fa fa-user text-[11px] text-[#6fb9df]"></i>
                    <span>{{ auth()->user()->siswa->nama }}</span>
                </div>

                <!-- NILAI (DIPERBESAR TAMPILANNYA) -->
                <div class="mt-3 text-center">
                    @if($item->status_nilai == 'sudah')
                        <span class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                            {{ $item->nilai ?? '-' }}
                        </span>
                    @else
                        <span class="text-2xl font-bold text-gray-400">
                            {{ $item->nilai ?? '-' }}
                        </span>
                    @endif
                </div>

                <!-- STATUS (STYLE SESUAI TUGAS) -->
                <div class="mt-2 text-center">
                    @if($item->status_nilai == 'sudah')
                        <span class="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full font-medium inline-flex items-center gap-1">
                            <i class="fa fa-check-circle text-[10px]"></i>
                            Sudah Dinilai
                        </span>
                    @else
                        <span class="text-xs bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full font-medium inline-flex items-center gap-1">
                            <i class="fa fa-hourglass-half text-[10px]"></i>
                            Menunggu Dinilai
                        </span>
                    @endif
                </div>

                <!-- WAKTU SUBMIT (STYLE SESUAI) -->
                <div class="mt-3 pt-2 border-t border-gray-100">
                    <div class="flex items-center justify-center gap-1 text-[11px] text-gray-400">
                        <i data-feather="clock" class="w-3 h-3 text-[#6fb9df]"></i>
                        <span>
                            Waktu Submit: {{ \Carbon\Carbon::parse($item->waktu_submit)->format('d M Y H:i') }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        @if($item->status_nilai == 'sudah')
        </a>
        @endif

        @empty
        
        <!-- EMPTY STATE (SESUAI DENGAN MATERI & TUGAS) -->
        <div class="col-span-1 md:col-span-3">
            <div class="flex flex-col items-center justify-center py-12 px-4 bg-white rounded-xl shadow-sm">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                    <i data-feather="bar-chart-2" class="w-6 h-6 text-gray-400"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-700 mb-1">Belum ada nilai</h3>
                <p class="text-sm text-gray-400 text-center">Belum ada nilai yang tersedia saat ini.</p>
            </div>
        </div>

        @endforelse

    </div>

</div>

<script>
    // Re-initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .group {
        transition: all 0.3s ease;
    }
    
    .group:hover {
        transform: translateY(-2px);
    }
</style>

@endsection