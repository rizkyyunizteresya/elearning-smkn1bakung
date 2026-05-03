@extends('layouts.siswa')

@section('title','Beranda')

@section('content')

    <div class="w-full space-y-6">

        <!-- 🔥 GREETING SECTION -->
    
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- 🔥 WELCOME CARD -->
            <div class="lg:col-span-2 bg-gradient-to-br from-blue-600 via-blue-500 to-indigo-600 rounded-2xl shadow-lg overflow-hidden relative group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 group-hover:scale-150 transition duration-700"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-12 -mb-12 group-hover:scale-150 transition duration-700"></div>
                
                <div class="relative p-6 text-white">
                    <div class="flex items-start justify-between">
                        <div class="space-y-3">
                            
                            <h2 class="text-2xl font-bold leading-tight">
                                🎓 Education is the passport to the future
                            </h2>
                            <p class="text-blue-50 text-sm leading-relaxed max-w-md">
                                Selamat datang <span class="font-semibold text-white">{{ $siswa->nama ?? '-' }}</span> 
                                di platform e-learning SMK. Anda sebagai siswa kelas 
                                <span class="font-semibold text-white">{{ $siswa->kelas->nama_kelas ?? '-' }}</span>. 
                                Silakan akses materi pembelajaran, kerjakan tugas, dan ikuti meeting online sesuai jadwal.
                                Semangat belajar hari ini!💪🔥
                                
                            </p>
                            <div class="flex gap-3 pt-2">
                                <a href="{{ route('siswa.tugas.index') }}"
                                   class="bg-white text-blue-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:shadow-lg hover:scale-105 transition-all duration-300 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-rocket"></i>
                                    Lanjutkan belajar
                                </a>
                                <button onclick="openJadwalModal()" 
                                        class="bg-blue-700/50 backdrop-blur-sm border border-white/30 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700/70 transition-all duration-300 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-calendar-alt"></i>
                                    Lihat jadwal
                                </button>
                            </div>
                        </div>
                        <div class="hidden md:block text-6xl opacity-20">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🔥 STATS CARD - NILAI RATA-RATA -->
            <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all duration-300 border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <i class="fa-solid fa-chart-line text-blue-600 text-xl"></i>
                    </div>
                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">Terakhir diperbarui</span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium">Rata-rata Nilai</h3>
                <p class="text-4xl font-bold mt-2 
                    @if($rataNilai >= 80) text-green-600
                    @elseif($rataNilai >= 60) text-yellow-500
                    @else text-red-500
                    @endif">
                    {{ number_format($rataNilai ?? 0, 1) }}
                </p>
                <div class="mt-3 flex items-center gap-2">
                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full" style="width: {{ min(100, ($rataNilai ?? 0)) }}%"></div>
                    </div>
                    <span class="text-xs text-gray-500">Dari semua tugas</span>
                </div>
            </div>
        </div>

        <!-- 🔥 JADWAL HARI INI & KALENDER -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- JADWAL CARD -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-clock text-blue-500"></i>
                        Jadwal Hari Ini
                        <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full ml-2">{{ now()->translatedFormat('l, d M Y') }}</span>
                    </h3>
                </div>
                <div class="p-6 space-y-3 max-h-96 overflow-y-auto">
                    @forelse($jadwal as $item)
                    <div class="group bg-gray-50 rounded-xl p-4 hover:bg-white hover:shadow-md transition-all duration-300 border border-transparent hover:border-blue-200">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-book text-blue-600 text-sm"></i>
                                    </div>
                                    <p class="font-semibold text-gray-800">{{ $item->mapel->nama_mapel ?? '-' }}</p>
                                </div>
                                <div class="space-y-1 ml-10">
                                    <p class="text-sm text-gray-600 flex items-center gap-2">
                                        <i class="fa-solid fa-user-tie text-gray-400 text-xs"></i>
                                        {{ $item->pendidik->nama_guru ?? '-' }}
                                    </p>
                                    <p class="text-sm text-gray-600 flex items-center gap-2">
                                        <i class="fa-solid fa-clock text-gray-400 text-xs"></i>
                                        {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div>
                                @if($item->status_waktu == 'Berlangsung')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-play-circle text-xs"></i>
                                        Berlangsung
                                    </span>
                                @elseif($item->status_waktu == 'Akan datang')
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-hourglass-half text-xs"></i>
                                        Akan datang
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-check-circle text-xs"></i>
                                        Selesai
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <i class="fa-solid fa-calendar-xmark text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-400">Tidak ada jadwal hari ini</p>
                        
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- KALENDER CARD -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-alt text-blue-500"></i>
                        Informasi
                    </h3>
                    <i class="fa-solid fa-calendar-days text-gray-400 text-sm"></i>
                </div>
                <div class="space-y-4">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4">
                        <div class="text-center mb-3">
                            <div class="text-3xl font-bold text-gray-800">{{ now()->format('d') }}</div>
                            <div class="text-sm text-gray-600">{{ now()->translatedFormat('F Y') }}</div>
                            <div class="text-xs text-blue-600 mt-1">{{ now()->translatedFormat('l') }}</div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-clock text-blue-400 text-sm"></i>
                                <span class="text-sm text-gray-600">Hari ini</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-800">{{ now()->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-book text-blue-400 text-sm"></i>
                                <span class="text-sm text-gray-600">Jadwal hari ini</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-800">{{ $jadwal->count() }} Mata Pelajaran</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-tasks text-blue-400 text-sm"></i>
                                <span class="text-sm text-gray-600">Tugas tersedia</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-800">{{ count($tugas ?? []) }} Tugas</span>
                        </div>
                    </div>
                    <button onclick="openCalendarModal()" 
                            class="w-full bg-gradient-to-r from-blue-500 to-indigo-500 text-white py-2.5 rounded-xl text-sm font-semibold hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calendar-week"></i>
                        Lihat Kalender Lengkap
                    </button>
                </div>
            </div>
        </div>

        <!-- 🔥 TUGAS SECTION -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-tasks text-blue-500"></i>
                        Tugas & Deadline
                    </h3>
                    <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">{{ count($tugas ?? []) }} Tugas</span>
                </div>
            </div>
            <div class="p-6">
                @php
                    $tugasValid = collect($tugas)->filter(function($item) {
                        $deadline = \Carbon\Carbon::parse($item->deadline);
                        return now()->diffInHours($deadline, false) > -1;
                    });
                @endphp

                @if($tugasValid->count() > 0)
                    <div class="grid md:grid-cols-2 gap-5">
                        @foreach($tugasValid as $item)
                            @php
                                $deadline = \Carbon\Carbon::parse($item->deadline);
                                $selisihJam = now()->diffInHours($deadline, false);
                                $isUrgent = $selisihJam <= 24 && $selisihJam > 0;
                                $isExpired = now()->gt($deadline);
                            @endphp
                            <div class="group relative bg-white border rounded-xl p-5 hover:shadow-xl transition-all duration-300 hover:border-blue-200 {{ $isUrgent ? 'border-yellow-300 bg-yellow-50/30' : '' }}">
                                @if($isUrgent && !$isExpired)
                                    <div class="absolute top-3 right-3">
                                        <span class="relative flex h-3 w-3">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-3 w-3 bg-yellow-500"></span>
                                        </span>
                                    </div>
                                @endif
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-file-alt text-blue-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">{{ $item->judul }}</h4>
                                           <p class="text-xs text-gray-500 flex items-center gap-1">
                                                <i class="fa-solid fa-book text-blue-400 text-[10px]"></i>
                                                {{ $item->mapel->nama_mapel ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $item->deskripsi }}</p>
                                <div class="mt-4 pt-3 border-t border-gray-100">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-2 text-xs">
                                            <i class="fa-solid fa-calendar-day text-red-400"></i>
                                            <span class="text-gray-600">Deadline:</span>
                                            <span class="font-medium {{ $isUrgent && !$isExpired ? 'text-yellow-600' : ($isExpired ? 'text-red-500' : 'text-gray-700') }}">
                                                {{ $deadline->format('d M Y, H:i') }}
                                            </span>
                                        </div>
                                        @if(!$isExpired && $selisihJam <= 24)
                                            <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">
                                                Segera
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex justify-end">
                                        @if($isExpired)
                                            <button class="bg-gray-200 text-gray-500 px-4 py-2 rounded-lg text-sm cursor-not-allowed" disabled>
                                                <i class="fa-solid fa-lock mr-1"></i> Ditutup
                                            </button>
                                        @else
                                            <a href="{{ route('siswa.tugas.kerjakan', $item->id_tugas) }}"
                                               class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:shadow-lg transition-all duration-300 inline-flex items-center gap-2">
                                                <i class="fa-solid fa-pen"></i>
                                                Kerjakan Tugas
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-inbox text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-gray-600 font-medium mb-1">Tidak ada tugas</h4>
                        
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- 🔥 MODAL SEMUA JADWAL -->
<div id="modalJadwal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalJadwalContent">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 rounded-t-2xl border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-calendar-alt text-white"></i>
                    </div>
                    Daftar Jadwal Kelas
                </h3>
                <button onclick="closeJadwalModal()" class="text-gray-400 hover:text-red-500 transition-colors duration-200">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6 max-h-[70vh] overflow-y-auto">
            @forelse($jadwalSemua as $hari => $items)
                <div class="mb-6 last:mb-0">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-calendar-day text-blue-600 text-sm"></i>
                        </div>
                        <h4 class="text-base font-semibold text-gray-700 uppercase tracking-wide">
                            {{ ucfirst($hari) }}
                        </h4>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>
                    <div class="space-y-3 pl-4">
                        @foreach($items as $item)
                        <div class="bg-gray-50 rounded-xl p-4 hover:bg-white hover:shadow-md transition-all duration-300 border border-transparent hover:border-blue-200">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fa-solid fa-book text-blue-500"></i>
                                        <p class="font-semibold text-gray-800">{{ $item->mapel->nama_mapel ?? '-' }}</p>
                                    </div>
                                    <div class="space-y-1 ml-6">
                                        <p class="text-sm text-gray-600 flex items-center gap-2">
                                            <i class="fa-solid fa-user-tie text-gray-400 w-4"></i>
                                            {{ $item->pendidik->nama_guru ?? '-' }}
                                        </p>
                                        <p class="text-sm text-gray-600 flex items-center gap-2">
                                            <i class="fa-solid fa-clock text-gray-400 w-4"></i>
                                            {{ $item->jam_mulai }} - {{ $item->jam_selesai }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-blue-500 text-2xl opacity-30">
                                    <i class="fa-solid fa-school"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fa-solid fa-calendar-xmark text-5xl text-gray-300 mb-3"></i>
                    <p class="text-gray-400">Tidak ada jadwal tersedia</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- 🔥 MODAL KALENDER -->
<div id="modalCalendar" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalCalendarContent">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 rounded-t-2xl border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-alt text-blue-500"></i>
                    Kalender Akademik
                </h3>
                <button onclick="closeCalendarModal()" class="text-gray-400 hover:text-red-500 transition-colors duration-200">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="text-center mb-6">
                <div class="flex items-center justify-between px-4">
                    <button onclick="prevMonth()" class="w-8 h-8 bg-gray-100 rounded-full text-gray-600 hover:bg-blue-100 hover:text-blue-600 transition-all duration-200">
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>
                    <h4 id="calendarTitle" class="text-lg font-semibold text-gray-800"></h4>
                    <button onclick="nextMonth()" class="w-8 h-8 bg-gray-100 rounded-full text-gray-600 hover:bg-blue-100 hover:text-blue-600 transition-all duration-200">
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-7 gap-1 mb-2">
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Min</div>
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Sen</div>
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Sel</div>
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Rab</div>
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Kam</div>
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Jum</div>
                <div class="text-center text-xs font-semibold text-gray-500 py-2">Sab</div>
            </div>
            <div id="calendarDates" class="grid grid-cols-7 gap-1 text-center"></div>
        </div>
    </div>
</div>

<script>
    function openJadwalModal() {
        const modal = document.getElementById('modalJadwal');
        const content = document.getElementById('modalJadwalContent');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
    
    function closeJadwalModal() {
        const modal = document.getElementById('modalJadwal');
        const content = document.getElementById('modalJadwalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    let currentMonth = new Date().getMonth();
    let currentYear = new Date().getFullYear();

    function renderCalendar() {
        const datesContainer = document.getElementById("calendarDates");
        const title = document.getElementById("calendarTitle");

        if (!datesContainer) return;

        datesContainer.innerHTML = "";

        const monthNames = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        title.innerText = monthNames[currentMonth] + " " + currentYear;

        let firstDay = new Date(currentYear, currentMonth, 1).getDay();
        let lastDate = new Date(currentYear, currentMonth + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            datesContainer.innerHTML += `<div class="p-2"></div>`;
        }

        let today = new Date();

        for (let d = 1; d <= lastDate; d++) {
            let isToday = d === today.getDate() &&
                currentMonth === today.getMonth() &&
                currentYear === today.getFullYear();

            datesContainer.innerHTML += `
                <div class="p-2 rounded-lg cursor-pointer transition-all duration-200 
                    ${isToday ? 'bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-semibold shadow-md' : 'hover:bg-gray-100 text-gray-700'}">
                    ${d}
                </div>
            `;
        }
    }

    function nextMonth() {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    }

    function prevMonth() {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar();
    }

    function openCalendarModal() {
        const modal = document.getElementById('modalCalendar');
        const content = document.getElementById('modalCalendarContent');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        renderCalendar();
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeCalendarModal() {
        const modal = document.getElementById('modalCalendar');
        const content = document.getElementById('modalCalendarContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    // Close modal when clicking outside
    document.getElementById('modalJadwal')?.addEventListener('click', function(e) {
        if (e.target === this) closeJadwalModal();
    });
    
    document.getElementById('modalCalendar')?.addEventListener('click', function(e) {
        if (e.target === this) closeCalendarModal();
    });
</script>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .space-y-6 > * {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
    }
    
    .space-y-6 > *:nth-child(1) { animation-delay: 0.1s; }
    .space-y-6 > *:nth-child(2) { animation-delay: 0.2s; }
    .space-y-6 > *:nth-child(3) { animation-delay: 0.3s; }
    .space-y-6 > *:nth-child(4) { animation-delay: 0.4s; }
    
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection

