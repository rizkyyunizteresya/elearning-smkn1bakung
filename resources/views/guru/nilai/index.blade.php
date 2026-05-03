@extends('layouts.guru')

@section('content')
<style>
    .card-hover {
    transition: all 0.25s ease-in-out;
   
}

.card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}

.card-hover i {
    transition: 0.3s;
}

.card-hover:hover i {
    transform: scale(1.1);
}
</style>

<div class="container-fluid mt-2 pb-4">

    {{-- ===== HEADER ===== --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <div>
                <h4 class="fw-semibold mb-1">Penilaian</h4>
                <small class="text-muted">Lihat dan kelola nilai hasil belajar siswa</small>
            </div>

            <!-- FILTER -->
            <div class="d-flex gap-2 mt-2 flex-wrap">
                <a href="{{ route('guru.nilai.index') }}"
                   class="btn btn-sm {{ request('kelas') ? 'btn-outline-primary' : 'btn-primary' }}">
                   Semua Kelas
                </a>

                @foreach($kelasDiampu as $k)
                    <a href="?kelas={{ $k->id_kelas }}"
                       class="btn btn-sm {{ request('kelas') == $k->id_kelas ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $k->nama_kelas }}
                    </a>
                @endforeach
            </div>
        </div>

    </div>

    {{-- ===== CARD LIST ===== --}}
    <div class="row g-4">

        @forelse($tugas as $i => $t)
        @php
            $colors = [
                'linear-gradient(180deg,#2389e0,#3fa8f5)',
                'linear-gradient(180deg,#3B6D11,#97C459)',
                'linear-gradient(180deg,#BA7517,#EF9F27)',
                'linear-gradient(180deg,#534AB7,#AFA9EC)',
            ];
            $ci = $i % 4;
        @endphp

        <div class="col-md-6">
            <div class="card shadow-sm materi-card h-100 card-hover"
     style="--line-color: {{ $colors[$ci] }}; cursor:pointer;">

                <div class="card-body">

                    {{-- HEADER --}}
                    <div class="d-flex justify-content-between mb-3">

                        <!-- ICON -->
                        <div class="icon-book" >
                            <i class="fa fa-clipboard-list text-primary"></i>
                        </div>

                        <!-- KELAS -->
                        <span class="badge-kelas bg-light text-dark">
                            <i class="fa fa-users text-primary me-1"></i>
                            {{ $t->kelas->nama_kelas ?? '-' }}
                        </span>

                    </div>

                    {{-- JUDUL --}}
                    <h5 class="materi-title mb-1">
                        {{ $t->judul }}
                    </h5>

                    {{-- MAPEL --}}
                    <div class="mapel-pill">
                        <i class="fa fa-book text-primary"></i>
                        {{ $t->mapel->nama_mapel ?? '-' }}
                    </div>

                    {{-- INFO TAMBAHAN --}}
                    <div class="mt-2 small text-muted">

                        <div class="d-flex align-items-center gap-2">
                            <i class="fa fa-clock"></i>
                            Deadline: {{ \Carbon\Carbon::parse($t->deadline)->format('d M Y H:i') }}
                        </div>

                        @php
                     $jenis = $t->soal->pluck('tipe_soal')->unique()->implode(', ');
                    @endphp
                <div class="d-flex align-items-center gap-2 mt-1">
                    <i class="fa fa-list"></i>
                    Jenis: {{ $jenis ? strtoupper($jenis) : '-' }}
                    </div>

                    
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <i class="fa fa-question-circle"></i>
                            Jumlah Soal: {{ $t->soal->count() }}
                        </div>

                    </div>

                </div>
                
               {{-- FOOTER --}}
<div class="card-footer">

   <!-- DETAIL NILAI REKAPAN SATU KELAS  -->
<a href="{{ route('guru.nilai.rekap', $t->id_tugas) }}"
    class="btn btn-sm btn-info text-white">
     <i class="fa fa-eye"></i> Detail Nilai
 </a>
 
 <!-- INPUT NILAI SISWA YANG SUDAH MENGUMPULKAN-->
 <a href="{{ route('guru.nilai.show', $t->id_tugas) }}"
    class="btn btn-sm btn-primary">
     <i class="fa fa-pen"></i> Input Nilai
 </a>

</div>

            </div>
        </div>

        @empty
        <div class="col-12">
            <div class="text-center text-muted py-5">
                <i class="fa fa-folder-open fa-2x mb-2"></i>
                <p>Belum ada data tugas untuk dinilai</p>
            </div>
        </div>
        @endforelse

    </div>

</div>

@endsection