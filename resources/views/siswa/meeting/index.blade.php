@extends('layouts.siswa')

@section('title','Meeting Siswa')

@section('content')

<div class="min-h-[70vh] flex flex-col">

    <!-- 🔍 HEADER + SEARCH (SESUAIKAN DENGAN MENU SEBELUMNYA) -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">

        <!-- 🔥 TITLE -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i data-feather="video" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">
                    Meeting Kelas
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Ikuti meeting online sesuai jadwal</p>
            </div>
        </div>

        <!-- 🔍 SEARCH (SESUAI DENGAN MENU SEBELUMNYA) -->
        <form method="GET" action="{{ route('siswa.meeting.index') }}" class="relative w-full md:w-64">
            <div class="relative group">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari meeting / mapel..."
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

    <!-- 📦 LIST MEETING -->
    <div class="space-y-6">

        @forelse ($meetings as $m)
        
        @php
            $now = now();
            $start = \Carbon\Carbon::parse($m->start_time);
            $end = \Carbon\Carbon::parse($m->end_time);
        
            $isLive = $now->between($start, $end);
        
            $colors = [
                'bg-blue-50 text-blue-600',
                'bg-green-50 text-green-600',
                'bg-purple-50 text-purple-600',
                'bg-orange-50 text-orange-600',
            ];
        
            $ci = $loop->index % count($colors);
            $color = $colors[$ci];


            $gradients = [
            'from-blue-400 to-blue-600',
            'from-green-400 to-green-600',
            'from-purple-400 to-purple-600',
            'from-orange-400 to-orange-600',
            'from-pink-400 to-pink-600',
            'from-indigo-400 to-indigo-600',
            'from-teal-400 to-teal-600',
        ];

$key = ($m->mapel->nama_mapel ?? '') . $m->id;
$gIndex = abs(crc32($key)) % count($gradients);
$gradient = $gradients[$gIndex];
@endphp

        
        
        <!-- 🔥 CARD MEETING (SESUAI DENGAN STYLE MATERI & TUGAS) -->
        <div class="group bg-white rounded-xl shadow hover:shadow-lg transition-all duration-300 relative border border-gray-100 overflow-hidden">
            
            <!-- GRADIENT BORDER TOP (SAMA DENGAN MENU SEBELUMNYA) -->
            <div class="h-1 bg-gradient-to-r {{ $gradient }}"></div>
            
            <div class="p-6">

                <!-- HEADER ROW -->
                <div class="flex justify-between items-start">

                    <!-- LEFT SIDE -->
                    <div class="flex items-start gap-3 flex-1">

                        <!-- ICON (SESUAI DENGAN MATERI - UKURAN SAMA) -->
                        <div class="w-10 h-10 {{ $color }} flex items-center justify-center rounded-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fa fa-video text-base"></i>
                        </div>

                        <div class="flex-1">
                            <!-- JUDUL -->
                            <h3 class="text-base font-semibold text-gray-800 group-hover:text-[#6fb9df] transition-colors duration-300">
                                {{ $m->judul }}
                            </h3>

                            <!-- DESKRIPSI -->
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($m->deskripsi, 90) }}
                            </p>
                        </div>

                    </div>

                    <!-- STATUS BADGE (STYLE SESUAI TUGAS) -->
                    <div>
                        @if($isLive)
                            <span class="flex items-center gap-1 text-xs bg-green-100 text-green-600 px-3 py-1 rounded-full font-medium">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                Live
                            </span>
                        @elseif($now->lt($start))
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full font-medium">
                                <i class="fa fa-hourglass-half text-[10px] mr-1"></i>
                                Akan Datang
                            </span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-3 py-1 rounded-full font-medium">
                                <i class="fa fa-check-circle text-[10px] mr-1"></i>
                                Selesai
                            </span>
                        @endif
                    </div>

                </div>

                <!-- MAPEL + KELAS BADGE (STYLE SESUAI MATERI) -->
                <div class="flex flex-wrap items-center gap-2 mt-4">

                    <!-- MAPEL -->
                    <div class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-2 py-1 rounded-lg text-xs font-medium">
                        <i class="fa fa-book text-[11px]"></i>
                        <span>{{ $m->mapel->nama_mapel ?? '-' }}</span>
                    </div>

                    <!-- KELAS -->
                    <div class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-2 py-1 rounded-lg text-xs font-medium">
                        <i class="fa fa-users text-[11px] text-[#6fb9df]"></i>
                        <span>{{ $m->kelas->nama_kelas ?? '-' }}</span>
                    </div>

                </div>

                <!-- INFO (WAKTU, GURU, ROOM) -->
                <div class="flex flex-wrap justify-between items-center mt-4 pt-3 border-t border-gray-100">

                    <div class="flex flex-col text-xs text-gray-400 gap-1.5">

                        <!-- WAKTU + GURU -->
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="flex items-center gap-1.5">
                                <i data-feather="clock" class="w-3 h-3 text-[#6fb9df]"></i>
                                <span>{{ $start->format('d M Y • H:i') }} - {{ $end->format('H:i') }}</span>
                            </span>

                            <span class="flex items-center gap-1.5">
                                <i class="fa fa-user-tie text-[11px] text-[#6fb9df]"></i>
                                <span class="text-gray-500">{{ $m->pendidik->nama_guru ?? 'Guru' }}</span>
                            </span>
                        </div>

                        <!-- ROOM NAME -->
                        <span class="flex items-center gap-1.5">
                            <i class="fa fa-video text-[11px] text-[#6fb9df]"></i>
                            <span class="text-gray-500">Room: {{ $m->room_name }}</span>
                        </span>

                    </div>

                    <!-- ACTION BUTTON (STYLE SESUAI TUGAS) -->
                    <div class="mt-3 md:mt-0">
                        @if($now->lt($start))

                            <button class="bg-gray-300 text-gray-500 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed flex items-center gap-2">
                                <i class="fa fa-clock text-xs"></i>
                                Belum Mulai
                            </button>

                        @elseif($isLive)

                            <a href="{{ route('siswa.meeting.join', $m->id) }}"
                               class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-5 py-2 rounded-lg text-sm font-medium hover:shadow-lg transition-all duration-300 flex items-center gap-2">
                                <i class="fa fa-video text-xs"></i>
                                Join Meeting
                            </a>

                        @else

                            <button class="bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed flex items-center gap-2">
                                <i class="fa fa-check-circle text-xs"></i>
                                Selesai
                            </button>

                        @endif
                    </div>

                </div>

            </div>
        </div>

        @empty
        
        <!-- EMPTY STATE (SESUAI DENGAN MENU SEBELUMNYA) -->
        <div class="bg-white rounded-xl shadow-sm p-8 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i data-feather="video" class="w-6 h-6 text-gray-400"></i>
            </div>
            <h3 class="text-base font-semibold text-gray-700 mb-1">Belum ada meeting</h3>
            <p class="text-sm text-gray-400 text-center">Belum tersedia meeting saat ini. Santai dulu ya! 🎉</p>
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
    
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.2); }
    }
    
    .animate-pulse {
        animation: pulse 1.5s ease-in-out infinite;
    }
</style>

@endsection