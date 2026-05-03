@extends('layouts.siswa')

@section('title','Tugas Siswa')

@section('content')

<div class="min-h-[70vh] flex flex-col">

    <!-- 🔍 HEADER + SEARCH -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">

        <!-- 🔥 TITLE (SESUAIKAN DENGAN MATERI) -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i data-feather="file-text" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">
                    Tugas & Kuis
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Kerjakan tugas tepat waktu</p>
            </div>
        </div>

        <!-- 🔍 SEARCH (SESUAIKAN DENGAN MATERI) -->
        <form method="GET" action="{{ route('siswa.tugas.index') }}" class="relative w-full md:w-64">
            <div class="relative group">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari tugas / mapel..."
                    class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300">
                
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 absolute left-3 top-2.5 text-gray-400 group-focus-within:text-[#6fb9df] transition-colors"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>
            </div>
        </form>

    </div>

    <!-- 📦 LIST TUGAS -->
    <div class="space-y-5">

        @forelse ($tugas as $item)

        <!-- 🔥 CARD TUGAS (SESUAI DENGAN STYLE MATERI) -->
        <div class="group bg-white rounded-xl shadow hover:shadow-lg transition-all duration-300 relative border border-gray-100 overflow-hidden">
            
            <!-- GRADIENT BORDER TOP (SAMA DENGAN MATERI) -->
            @php
    $gradients = [
        'from-blue-400 to-blue-600',
        'from-green-400 to-green-600',
        'from-purple-400 to-purple-600',
        'from-orange-400 to-orange-600',
        'from-pink-400 to-pink-600',
        'from-indigo-400 to-indigo-600',
        'from-teal-400 to-teal-600',
    ];

    $key = $item->id_tugas;
$index = $key % count($gradients);
$gradient = $gradients[$index];
@endphp
<div class="h-1 bg-gradient-to-r {{ $gradient }}"></div>
            
            <div class="p-3">

                <!-- HEADER FLEX ROW -->
                <div class="flex justify-between items-start">

                    <!-- LEFT SIDE -->
                    <div class="flex-1">
                        <!-- 🔥 ICON (SESUAI DENGAN MATERI) -->
                        <div class="w-10 h-10 bg-blue-50 text-[#6fb9df] flex items-center justify-center rounded-lg mb-3 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa fa-file-alt text-blue-500 text-base"></i>
                        </div>

                        <!-- JUDUL -->
                        <h3 class="text-base font-semibold text-gray-800 group-hover:text-[#6fb9df] transition-colors duration-300">
                            {{ $item->judul }}
                        </h3>

                        <!-- MAPEL + KELAS BADGE (SESUAI DENGAN MATERI) -->
                        <div class="flex flex-wrap items-center gap-2 mt-2">

                            <!-- MAPEL -->
                            <div class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-2 py-1 rounded-lg text-xs font-medium">
                                <i class="fa fa-book text-[11px]"></i>
                                <span>{{ $item->mapel->nama_mapel ?? '-' }}</span>
                            </div>

                            <!-- KELAS -->
                            <div class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-2 py-1 rounded-lg text-xs font-medium">
                                <i class="fa fa-users text-[11px] text-[#6fb9df]"></i>
                                <span>{{ $item->kelas->nama_kelas ?? '-' }}</span>
                            </div>

                        </div>
                    </div>

                    <!-- STATUS BADGE (RIGHT SIDE) -->
                    <div>
                        @if($item->status_siswa == 'selesai')
                            <span class="text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full font-medium">
                                <i class="fa fa-check-circle text-[10px] mr-1"></i>
                                Sudah Dikerjakan
                            </span>
                        @elseif($item->status_siswa == 'lewat')
                            <span class="text-xs bg-red-100 text-red-600 px-3 py-1 rounded-full font-medium">
                                <i class="fa fa-exclamation-circle text-[10px] mr-1"></i>
                                Deadline Lewat
                            </span>
                        @else
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full font-medium">
                                <i class="fa fa-hourglass-half text-[10px] mr-1"></i>
                                Belum Dikerjakan
                            </span>
                        @endif
                    </div>

                </div>

                <!-- DESKRIPSI -->
                <p class="text-xs text-gray-500 mt-3 leading-relaxed line-clamp-2">
                    {{ $item->deskripsi }}
                </p>

                <!-- INFO (DEADLINE & SOAL) -->
                <div class="flex flex-wrap gap-4 mt-4 text-xs text-gray-400">

                    <!-- DEADLINE (PAKAI FEATHER) -->
                    <span class="flex items-center gap-1">
                        <i data-feather="clock" class="w-3 h-3 text-[#6fb9df]"></i>
                        Deadline: {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y H:i') }}
                    </span>

                    <!-- JUMLAH SOAL (PAKAI FONT AWESOME) -->
                    <span class="flex items-center gap-1">
                        <i class="fa fa-list text-[11px] text-[#6fb9df]"></i>
                        {{ $item->jumlah_soal }} Soal
                    </span>

                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex justify-end items-center gap-2 mt-5 pt-3 border-t border-gray-100">

                    @if($item->status_siswa == 'belum')
                        
                        <a href="{{ route('siswa.tugas.kerjakan', $item->id_tugas) }}"
                           class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-5 py-2 rounded-lg text-sm font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center gap-2">
                            <i class="fa fa-pen-alt text-xs"></i>
                            Kerjakan
                        </a>
                
                    @elseif($item->status_siswa == 'selesai')
                
                        <a href="{{ route('siswa.tugas.detail', $item->id_tugas) }}"
                           class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-600 transition-all duration-300 inline-flex items-center gap-2">
                            <i class="fa fa-info-circle text-xs"></i>
                            Detail
                        </a>
                
                    @else
                
                        <span class="bg-red-400 text-white px-5 py-2 rounded-lg text-sm font-medium cursor-not-allowed">
                            <i class="fa fa-lock text-xs mr-1"></i>
                            Deadline Lewat
                        </span>
                
                    @endif
                
                </div>

            </div>
        </div>

        @empty
        
        <!-- EMPTY STATE (SESUAI DENGAN MATERI) -->
        <div class="bg-white rounded-xl shadow-sm p-8 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i data-feather="file-text" class="w-6 h-6 text-gray-400"></i>
            </div>
            <h3 class="text-base font-semibold text-gray-700 mb-1">Belum ada tugas</h3>
            <p class="text-sm text-gray-400">Belum tersedia tugas saat ini. Santai dulu ya! 🎉</p>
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