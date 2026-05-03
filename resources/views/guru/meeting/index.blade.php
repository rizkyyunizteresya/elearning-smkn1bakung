@extends('layouts.guru')

@section('content')


<style>
    .card-hover {
    transition: all 0.3s ease;
    min-height: 100px;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-hover i {
    transition: 0.3s;
}

.card-hover:hover i {
    transform: scale(1.1);
}
</style>

<div class="container-fluid mt-2 pb-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>

            <h4 class="fw-bold mb-1">Meeting Class (Guru)</h4>
            <small class="text-muted">Lakukan pembelajaran online secara langsung</small>

            {{-- FILTER KELAS --}}
            <div class="d-flex gap-2 mt-2 flex-wrap">

                <a href="{{ route('guru.meeting.index') }}"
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

        {{-- BUTTON CREATE --}}
        <div>
             <button class="btn btn-primary px-4 py-2 shadow-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalCreateMeeting">
    <i class="fa fa-video me-2"></i> Buat Meeting
</button>
        </div>

    </div>

    {{-- CARD LIST --}}
    <div class="row g-4">

        @forelse($meetings as $m)

        <div class="col-md-6">

            <div class="card shadow-sm border-0 h-100 card-hover">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">
                
                        <i class="fa fa-video text-primary fs-5"></i>
                
                        <span class="badge
                            @if($m->status == 'ongoing') bg-success
                            @elseif($m->status == 'scheduled') bg-warning text-dark
                            @else bg-secondary
                            @endif">
                
                            @if($m->status == 'ongoing')
                                Sedang Berlangsung
                            @elseif($m->status == 'scheduled')
                                Belum Dimulai
                            @else
                                Selesai
                            @endif
                        </span>
                
                    </div>
                
                    {{-- 🔥 JUDUL --}}
                    <h5 class="mt-3 fw-bold mb-1">{{ $m->judul }}</h5>
                
                    {{-- 🔥 DESKRIPSI --}}
                    <p class="text-muted small mb-2">
                        {{ $m->deskripsi ?? '-' }}
                    </p>
                
                    {{-- 🔥 KELAS & MAPEL (SEJAJAR) --}}
                    <div class="d-flex flex-wrap gap-3 small text-muted mb-2">
                
                        <div class="d-flex align-items-center gap-1">
                            <i class="fa fa-users text-primary"></i>
                            {{ $m->kelas->nama_kelas ?? '-' }}
                        </div>
                
                        <div class="d-flex align-items-center gap-1">
                            <i class="fa fa-book text-primary"></i>
                            {{ $m->mapel->nama_mapel ?? '-' }}
                        </div>
                
                    </div>
                
                    {{-- 🔥 WAKTU --}}
                    <div class="small text-muted">
                        <i class="fa fa-clock"></i>
                        {{ \Carbon\Carbon::parse($m->start_time)->format('d M Y H:i') }}
                        -
                        {{ \Carbon\Carbon::parse($m->end_time)->format('H:i') }}
                    </div>
                
                    {{-- 🔥 ROOM --}}
                    <div class="mt-2">
                        <span class="badge bg-light text-dark border">
                            Room: {{ $m->room_name }}
                        </span>
                    </div>
                
                </div>

                <div class="card-footer bg-white d-flex justify-content-between align-items-center">

                    @php
                        $now = now();
                        $start = \Carbon\Carbon::parse($m->start_time);
                        $end = \Carbon\Carbon::parse($m->end_time);
                    @endphp
                
                    {{-- 🔵 LEFT: JOIN + STATUS --}}
                    <div class="d-flex gap-2 flex-wrap">
                
                        {{-- 🔥 JOIN BUTTON SESUAI WAKTU --}}
                        @if($now->lt($start))
                            <button class="btn btn-sm btn-warning text-dark" disabled>
                                <i class="fa fa-clock me-1"></i> Belum Mulai
                            </button>
                
                        @elseif($now->between($start, $end))
                            <a href="{{ route('guru.meeting.join', $m->id) }}"
                               class="btn btn-sm btn-success">
                                <i class="fa fa-video me-1"></i> Join
                            </a>
                
                        @else
                            <button class="btn btn-sm btn-secondary" disabled>
                                <i class="fa fa-check me-1"></i> Selesai
                            </button>
                        @endif
                
                        {{-- 🔵 STATUS BUTTON (TETAP ADA) --}}
                        <a href="{{ route('guru.meeting.status', $m->id) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="fa fa-sync me-1"></i> Status
                        </a>
                
                    </div>
                

{{-- 🔴 RIGHT: ABSENSI + DELETE --}}
<div class="d-flex align-items-center gap-2">

    {{-- 🔥 KEHADIRAN (ICON ONLY) --}}
    <a href="{{ route('guru.meeting.absensi', $m->id) }}"
       class="btn btn-sm btn-outline-info rounded"
       title="Lihat Kehadiran">
        <i class="fa fa-users"></i>
    </a>

    {{-- 🔴 DELETE --}}
    <form id="hapus{{ $m->id }}"
          action="{{ route('guru.meeting.destroy', $m->id) }}"
          method="POST">

        @csrf
        @method('DELETE')

        <button type="button"
                class="btn btn-sm btn-outline-danger rounded"
                data-swal="hapus"
                data-form="hapus{{ $m->id }}"
                data-nama="{{ $m->judul }}"
                title="Hapus Meeting">
            <i class="fa fa-trash"></i>
        </button>

    </form>

</div>


                </div>
            </div>

        </div>

        @empty

        <div class="col-12 text-center py-5">
            <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
            <h6 class="text-muted">Belum Ada Meeting</h6>
        </div>

        @endforelse

    </div>
</div>


<!-- ================= MODAL CREATE MEETING ================= -->
<div class="modal fade" id="modalCreateMeeting" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form id="formMeeting"
      action="{{ route('guru.meeting.store') }}"
      method="POST"
      class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fa fa-video text-primary me-2"></i>
                    Buat Meeting Class
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                {{-- KELAS --}}
                <div class="mb-3">
                    <label class="form-label">Pilih Kelas</label>
                    <select name="id_kelas" id="kelasSelect" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasDiampu as $k)
                            <option value="{{ $k->id_kelas }}">
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- MAPEL --}}
<div class="mb-3">
    <label class="form-label">Mata Pelajaran</label>
    <select name="id_mapel" id="mapelSelect" class="form-select" required>
        <option value="">-- Pilih Mapel --</option>
    </select>
</div>

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label">Judul Meeting</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>

                {{-- START TIME --}}
                <div class="mb-3">
                    <label class="form-label">Waktu Mulai</label>
                    <input type="datetime-local" name="start_time" class="form-control" required>
                </div>

                {{-- END TIME --}}
                <div class="mb-3">
                    <label class="form-label">Waktu Selesai</label>
                    <input type="datetime-local" name="end_time" class="form-control" required>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>

        <button type="button"
        class="btn btn-primary"
        data-swal="simpan"
        data-form="formMeeting">
        <i class="fa fa-save me-1"></i> Simpan Meeting
        </button>

            </div>

        </form>

    </div>
</div>



<script>
    document.getElementById('kelasSelect').addEventListener('change', function() {
    
        let kelasId = this.value;
        let mapelSelect = document.getElementById('mapelSelect');
    
        if (!kelasId) {
            mapelSelect.innerHTML = '<option value="">-- Pilih Mapel --</option>';
            return;
        }
    
        fetch('/guru/meeting/mapel/' + kelasId)
            .then(res => res.json())
            .then(data => {
    
                console.log(data); // 🔥 DEBUG WAJIB
    
                mapelSelect.innerHTML = '<option value="">-- Pilih Mapel --</option>';
    
                data.forEach(m => {
                    mapelSelect.innerHTML += `
                        <option value="${m.id_mapel}">
                            ${m.nama_mapel}
                        </option>
                    `;
                });
    
            })
            .catch(err => {
                console.log('ERROR:', err);
            });
    });
    </script>
@endsection