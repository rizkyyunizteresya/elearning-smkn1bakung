@extends('layouts.guru')

@section('page_title', 'Dashboard Guru')

@section('content')

<style>
   .card-hover,
.dashboard-card {
    transition: all 0.3s ease;
    min-height: 100px; /* 🔥 biar tidak kecil */
  
}

.card-hover:hover,
.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.text-mapel {
    color: #4f6ef7; /* biru elegan */
}

    </style>

<div class="container-fluid">

    <!-- 🔥 CARD ATAS -->
    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 card-hover"
                 style="cursor:pointer"
                 data-bs-toggle="modal"
                 data-bs-target="#modalJadwal">
        
                <div class="card-body d-flex align-items-center justify-content-center gap-3">
        
                    {{-- ICON --}}
                    <i class="fa fa-calendar fa-3x text-info"></i>
        
                    {{-- TEXT --}}
                    <div class="text-center">
                        <h6 class="mb-1">Jadwal Mengajar</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahJadwal ?? 0 }}</h3>
                    </div>
        
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 card-hover"
                 style="cursor:pointer"
                 data-bs-toggle="modal"
                 data-bs-target="#modalSiswa">
        
                <div class="card-body d-flex align-items-center justify-content-center gap-3">
        
                    <i class="fa fa-users fa-3x text-success"></i>
        
                    <div class="text-center">
                        <h6 class="mb-1">Siswa yang Diajar</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahSiswa ?? 0 }}</h3>
                    </div>
        
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 card-hover"
                 style="cursor:pointer"
                 data-bs-toggle="modal"
                 data-bs-target="#modalMapel">
        
                <div class="card-body d-flex align-items-center justify-content-center gap-3">
        
                    <i class="fa fa-book fa-3x text-warning"></i>
        
                    <div class="text-center">
                        <h6 class="mb-1">Mapel yang Diampu</h6>
                        <h3 class="fw-bold mb-0">{{ $jumlahMapel ?? 0 }}</h3>
                    </div>
        
                </div>
            </div>
        </div>

    </div>

    <!-- 🔥 JADWAL HARI INI -->
    <div class="row mt-1 g-3">

        <!-- ================= JADWAL ================= -->
        <div class="col-md-7">
    
            <div class="card shadow-sm border-0 h-100 dashboard-card">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fa fa-calendar-day me-2"></i>
                        Jadwal Mengajar Hari Ini
                    </h6>
                </div>
    
                <div class="card-body p-0">

                    @if($jadwalHariIni->count() > 0)
                
                    <div class="table-responsive">
                
                        <table class="table align-middle mb-0">
                
                            <thead class="bg-light">
                                <tr class="text-muted small">
                                    <th class="ps-4">Mata Pelajaran</th>
                                    <th>Kelas</th>
                                    <th class="pe-4">Jadwal</th>
                                </tr>
                            </thead>
                
                            <tbody>
                
                                @foreach($jadwalHariIni as $jadwal)
                                <tr class="hover-row">
                
                                    <!-- MAPEL -->
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            
                                           
                                            <span class="fw-semibold text-mapel">
                                                {{ $jadwal->mapel->nama_mapel ?? '-' }}
                                            </span>
                                        </div>
                                    </td>
                
                                    <!-- KELAS -->
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <i class="fa fa-users me-1 text-primary"></i>
                                            {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                        </span>
                                    </td>
                
                                    <!-- JADWAL -->
                                    <td class="pe-4">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                
                                            <span class="text-muted">
                                                <i class="fa fa-clock me-1"></i>
                                                {{ $jadwal->jadwal }}
                                            </span>
                
                                            @if($jadwal->status == 'berlangsung')
                                                <span class="badge rounded-pill bg-danger">
                                                    Berlangsung
                                                </span>
                                            @elseif($jadwal->status == 'akan datang')
                                                <span class="badge rounded-pill bg-warning text-dark">
                                                    Akan Datang
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary">
                                                    Selesai
                                                </span>
                                            @endif
                
                                        </div>
                                    </td>
                
                                </tr>
                                @endforeach
                
                            </tbody>
                
                        </table>
                
                    </div>
                
                    @else
                
                    <!-- EMPTY STATE -->
                    <div class="text-center py-5">
                        <i class="fa fa-calendar-times fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Tidak ada jadwal hari ini</p>
                    </div>
                
                    @endif
                
                </div>
            </div>
    
        </div>

            <!-- ================= KALENDER ================= -->
    <div class="col-md-5">

        <div class="card shadow-sm border-0 h-100 dashboard-card">
            <div class="card-body">

                <h6 class="mb-3 fw-semibold">
                    <i class="fa fa-calendar me-2"></i>
                    Kalender
                </h6>

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <button class="btn btn-sm btn-light" onclick="prevMonth()">‹</button>
                    <strong id="monthYear"></strong>
                    <button class="btn btn-sm btn-light" onclick="nextMonth()">›</button>
                </div>

                {{-- HARI --}}
                <div class="d-grid text-center small text-muted mb-2"
                     style="grid-template-columns: repeat(7,1fr);">
                    <div>Min</div><div>Sen</div><div>Sel</div>
                    <div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                </div>

                {{-- TANGGAL --}}
                <div id="calendarDays"
                     class="d-grid text-center"
                     style="grid-template-columns: repeat(7,1fr); gap:4px;">
                </div>

            </div>
        </div>

    </div>

</div>


 {{-- SISWA YANG MENGUMPULKAN TUGAS --}}
 <div class="card shadow-sm border-0 mt-4 dashboard-card">

        {{-- HEADER --}}
        <div class="card-header bg-white d-flex align-items-center justify-content-between">
            <h6 class="mb-0">
                <i class="fa fa-upload me-2 text-primary"></i>
                Siswa Mengumpulkan Tugas
            </h6>
    
            <span class="badge bg-primary">
                Terbaru
            </span>
        </div>
    
        {{-- BODY --}}
        <div class="card shadow-sm border-0 mt-3"
     style="border-radius:16px; overflow:hidden;">
    
            @if($latestSubmit->count() > 0)
    
                <ul class="list-group list-group-flush">
    
                    @foreach($latestSubmit as $item)
    
                    <li class="list-group-item">
    
                        <div class="d-flex justify-content-between align-items-start">
    
                            {{-- KIRI --}}
                            <div>
    
                                <div class="fw-semibold">
                                    {{ $item->siswa->nama ?? '-' }}
                                </div>
    
                                <small class="text-muted d-block">
                                    <i class="fa fa-users me-1 text-primary"></i>
                                    {{ $item->tugas->kelas->nama_kelas ?? '-' }}
                                </small>
    
                                <small class="text-muted d-block">
                                    <i class="fa fa-book me-1 text-success"></i>
                                    {{ $item->tugas->mapel->nama_mapel ?? '-' }}
                                </small>
    
                                <small class="text-muted d-block">
                                    <i class="fa fa-file-alt me-1 text-warning"></i>
                                    {{ $item->tugas->judul ?? '-' }}
                                </small>
    
                            </div>
    
                            {{-- KANAN --}}
                            <div class="text-end">
    
                                <span class="badge bg-light text-dark border">
                                    {{ \Carbon\Carbon::parse($item->waktu_submit)->diffForHumans() }}
                                </span>
    
                            </div>
    
                        </div>
    
                    </li>
    
                    @endforeach
    
                </ul>
    
            @else
    
                <div class="p-3 text-muted">
                    Belum ada siswa yang mengumpulkan tugas
                </div>
    
            @endif
    
        </div>
    
    </div>
</div>

<!--MODAL JADWAL GURU SEMUA-->
<div class="modal fade" id="modalJadwal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-sm overflow-hidden">

            {{-- HEADER --}}
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="fa fa-calendar"></i>
                    Jadwal Mengajar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body p-3">

                @if($jadwalGrouped->count() > 0)
            
                    @foreach($jadwalGrouped as $hari => $items)
            
                        {{-- HEADER HARI --}}
                        <div class="mb-2 mt-3">
                            <span class="badge bg-primary-subtle text-primary px-3 py-2 text-uppercase">
                                {{ ucfirst($hari) }}
                            </span>
                        </div>
            
                        {{-- CARD LIST --}}
                        @foreach($items as $jadwal)
            
                            <div class="p-3 mb-2 border rounded-3 bg-light d-flex justify-content-between align-items-center">
            
                                <div>
                                    <div class="fw-semibold">
                                        <i class="fa fa-book text-primary me-1"></i>
                                        {{ $jadwal['mapel'] }}
                                    </div>
            
                                    <small class="text-muted">
                                        <i class="fa fa-users text-success me-1"></i>
                                        {{ $jadwal['kelas'] }}
                                    </small>
                                </div>
            
                                <div class="text-end small text-muted">
                                    <i class="fa fa-clock text-warning me-1"></i>
                                    {{ $jadwal['jam'] }}
                                </div>
            
                            </div>
            
                        @endforeach
            
                    @endforeach
            
                @else
                    <p class="text-muted text-center">Tidak ada jadwal</p>
                @endif
            
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalSiswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-sm overflow-hidden">

            {{-- HEADER --}}
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="fa fa-users"></i>
                    Kelas yang Diajar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body p-3">

                @if($kelasDiampu->count() > 0)

                    @foreach($kelasDiampu as $kelas)

                        <div class="p-3 mb-2 border rounded-3 bg-light d-flex justify-content-between align-items-center">

                            {{-- KIRI --}}
                            <div class="d-flex align-items-center gap-2">

                                <i class="fa fa-school text-primary"></i>

                                <span class="fw-semibold">
                                    {{ $kelas->nama_kelas }}
                                </span>

                            </div>

                            {{-- KANAN --}}
                            <a href="{{ route('guru.siswa.kelas', $kelas->id_kelas) }}"
                               class="btn btn-sm btn-outline-primary rounded-pill d-flex align-items-center gap-1">
                                Detail

                            </a>

                        </div>

                    @endforeach

                @else
                    <p class="text-muted text-center">Tidak ada kelas</p>
                @endif

            </div>

        </div>
    </div>
</div>

<!-- 🔥 MODAL MAPEL -->
<div class="modal fade" id="modalMapel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-sm overflow-hidden">

            {{-- HEADER --}}
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="fa fa-book"></i>
                    Mata Pelajaran yang Diampu
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body p-3">

                @if($mapelDiampu->count() > 0)

                    @foreach($mapelDiampu as $mapel)

                        <div class="p-3 mb-2 border rounded-3 bg-light d-flex align-items-center gap-2">

                            <i class="fa fa-book text-warning"></i>

                            <span class="fw-semibold">
                                {{ $mapel->nama_mapel ?? '-' }}
                            </span>

                        </div>

                    @endforeach

                @else
                    <p class="text-muted text-center">Tidak ada data mapel</p>
                @endif

            </div>

        </div>
    </div>
</div>


<script>
    let currentDate = new Date();
    
    function renderCalendar() {
        const daysContainer = document.getElementById("calendarDays");
        const monthYear = document.getElementById("monthYear");
    
        if (!daysContainer || !monthYear) return;
    
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
    
        const firstDay = new Date(year, month, 1).getDay();
        const lastDate = new Date(year, month + 1, 0).getDate();
    
        const months = [
            "Januari","Februari","Maret","April","Mei","Juni",
            "Juli","Agustus","September","Oktober","November","Desember"
        ];
    
        monthYear.innerText = months[month] + " " + year;
    
        daysContainer.innerHTML = "";
    
        // kosong sebelum tanggal 1
        for (let i = 0; i < firstDay; i++) {
            daysContainer.innerHTML += `<div></div>`;
        }
    
        const today = new Date();
    
        for (let d = 1; d <= lastDate; d++) {
    
            let isToday =
                d === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear();
    
            daysContainer.innerHTML += `
                <div class="p-2 rounded ${isToday ? 'bg-primary text-white' : 'bg-light'}"
                     style="cursor:pointer; font-size:13px;">
                    ${d}
                </div>
            `;
        }
    }
    
    // tombol prev / next
    function prevMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    }
    
    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    }
    
    // render pertama kali
    document.addEventListener("DOMContentLoaded", function() {
        renderCalendar();
    });
    </script>
@endsection