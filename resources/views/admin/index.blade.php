@extends('layouts.app')

@section('content')

<style>
/* CARD HOVER */
.dashboard-card {
    transition: 0.3s;
  
}
.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* ICON STYLE */
.icon-box {
    font-size: 30px;
    padding: 12px;
    border-radius: 10px;
    color: white;
}
.bg-siswa { background: #4e73df; }
.bg-guru { background: #1cc88a; }
.bg-mapel { background: #f6c23e; }
.bg-kelas { background: #e74a3b; }
</style>

<!-- ================= DASHBOARD CARD ================= -->
<div class="row g-3">

    <!-- SISWA -->
    <div class="col-md-3">
        <div class="card dashboard-card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total Siswa</h6>
                    <h3 class="fw-bold">{{ $totalSiswa }}</h3>
                </div>
                <div class="icon-box bg-siswa">
                    <i class="fa fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- GURU -->
    <div class="col-md-3">
        <div class="card dashboard-card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total Pendidik</h6>
                    <h3 class="fw-bold">{{ $totalPendidik }}</h3>
                </div>
                <div class="icon-box bg-guru">
                    <i class="fa fa-user-tie"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- MAPEL -->
    <div class="col-md-3">
        <div class="card dashboard-card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total Mata Pelajaran</h6>
                    <h3 class="fw-bold">{{ $totalMapel }}</h3>
                </div>
                <div class="icon-box bg-mapel">
                    <i class="fa fa-book"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KELAS -->
    <div class="col-md-3">
        <div class="card dashboard-card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Total Kelas</h6>
                    <h3 class="fw-bold">{{ $totalKelas }}</h3>
                </div>
                <div class="icon-box bg-kelas">
                    <i class="fa fa-school"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row mt-3 g-3">

    <!-- ================= DISTRIBUSI JURUSAN ================= -->
  <div class="col-md-7 mb-3 mb-md-0">

    <div class="card dashboard-card shadow-sm border-0 h-100">
            <div class="card-body">

                <h5 class="mb-4 fw-semibold">
                    <i class="fa fa-chart-bar me-2"></i>
                    Distribusi Jurusan
                </h5>

                <!-- APHPi -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>Agribisnis Pengolahan Hasil Perikanan</span>
                        <span>161 Siswa</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width:161%"></div>
                    </div>
                </div>

                <!-- APAPL -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>Agribisnis Perikanan Air Payau dan Laut</span>
                        <span>170 Siswa</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width:170%"></div>
                    </div>
                </div>

                <!-- TKJ -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span>Teknik Komputer dan Jaringan</span>
                        <span>191 Siswa</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width:191%"></div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- ================= KALENDER ================= -->
    <div class="col-md-5">
        <div class="card dashboard-card shadow-sm border-0 h-100">
            <div class="card-body">
    
                <h5 class="mb-3 fw-semibold">
                    <i class="fa fa-calendar me-2"></i>
                    Kalender
                </h5>
    
                {{-- HEADER BULAN --}}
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

    
<!-- ================= AKTIVITAS ADMIN ================= -->
<div class="row mt-4">
    <div class="col-md-12">

        <div class="card dashboard-card shadow-sm border-0">
            <div class="card-body">

                <h5 class="fw-semibold mb-3">
                    <i class="fa fa-history me-2"></i>
                    Aktivitas Terbaru Admin
                </h5>

                <div class="activity-area">

                    @if(isset($aktivitas) && $aktivitas->count() > 0)

                        @foreach($aktivitas as $a)
                            <div class="border-bottom py-2">
                                <strong class="text-primary">
                                    {{ $a->aksi }}
                                </strong> - 
                                {{ $a->keterangan }} <br>

                                <small class="text-muted">
                                    <i class="fa fa-clock me-1"></i>
                                    {{ $a->created_at->diffForHumans() }}
                                </small>
                            </div>
                        @endforeach

                    @else
                        <p class="text-muted text-center">
                            <i class="fa fa-info-circle me-1"></i>
                            Belum ada aktivitas terbaru
                        </p>
                    @endif

                </div>

            </div>
        </div>

    </div>
</div>


<script>
    let date = new Date();
    
    function renderCalendar() {
        const daysContainer = document.getElementById("calendarDays");
        const monthYear = document.getElementById("monthYear");
    
        const year = date.getFullYear();
        const month = date.getMonth();
    
        const firstDay = new Date(year, month, 1).getDay();
        const lastDate = new Date(year, month + 1, 0).getDate();
    
        const months = ["Januari","Februari","Maret","April","Mei","Juni",
                        "Juli","Agustus","September","Oktober","November","Desember"];
    
        monthYear.innerText = months[month] + " " + year;
    
        daysContainer.innerHTML = "";
    
        // kosong sebelum tanggal 1
        for (let i = 0; i < firstDay; i++) {
            daysContainer.innerHTML += "<div></div>";
        }
    
        const today = new Date();
    
        for (let d = 1; d <= lastDate; d++) {
            let isToday =
                d === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear();
    
            daysContainer.innerHTML += `
                <div class="p-2 rounded ${isToday ? 'bg-primary text-white' : 'bg-light'}"
                     style="cursor:pointer;">
                    ${d}
                </div>
            `;
        }
    }
    
    function prevMonth() {
        date.setMonth(date.getMonth() - 1);
        renderCalendar();
    }
    
    function nextMonth() {
        date.setMonth(date.getMonth() + 1);
        renderCalendar();
    }
    
    renderCalendar();
    </script>

@endsection