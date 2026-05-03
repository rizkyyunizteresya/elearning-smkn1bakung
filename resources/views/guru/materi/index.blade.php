@extends('layouts.guru')

@section('content')
<div class="container-fluid mt-2 pb-4">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-semibold mb-1">Manajemen Materi</h4>
            <small class="text-muted">Kelola dan bagikan materi pembelajaran ke siswa</small>
        </div>

        <button class="btn btn-primary px-4 py-2 shadow-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalPilihKelas">
    <i class="fa fa-plus me-2"></i> Upload Materi
</button>


    </div>

    {{-- ================= FILTER ================= --}}
    <div class="mb-4 d-flex flex-wrap gap-2">

        <a href="{{ route('guru.materi.index') }}"
        class="btn btn-sm px-3 {{ !request('kelas') ? 'btn-primary' : 'btn-outline-primary' }}">
         Semua Kelas
     </a>
     
     @foreach($kelasDiampu as $k)
         <a href="{{ route('guru.materi.index', ['kelas' => $k->id_kelas]) }}"
            class="btn btn-sm px-3 {{ request('kelas') == $k->id_kelas ? 'btn-primary' : 'btn-outline-primary' }}">
             {{ $k->nama_kelas }}
         </a>
     @endforeach

    </div>

    {{-- ================= GRID MATERI ================= --}}
    <div class="row g-4">

        @forelse($materi as $i => $m)

        <div class="col-lg-6 col-md-12">

            <div class="card border-0 shadow-sm h-100 hover-shadow">

                <div class="card-body">

                    {{-- HEADER CARD --}}
                    <div class="d-flex justify-content-between align-items-start mb-3">

                        <div class="d-flex align-items-center gap-2">

                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:42px;height:42px;">
                                <i class="fa fa-book"></i>
                            </div>

                            <div>
                                <h6 class="mb-0 fw-semibold">{{ $m->judul }}</h6>
                                <small class="text-muted">
                                    {{ $m->mapel->nama_mapel ?? '-' }}
                                </small>
                            </div>

                        </div>
                        <span class="badge bg-light text-dark border d-flex align-items-center gap-1">
                            <i class="fa fa-users text-primary"></i>
                            {{ $m->kelas->nama_kelas ?? '-' }}
                        </span>
                    </div>

                    {{-- DESKRIPSI --}}
                    <p class="text-muted small mb-3">
                        {!! Str::limit(strip_tags($m->deskripsi), 120) !!}
                    </p>

                </div>

                {{-- FOOTER --}}
                <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">

                    <small class="text-muted">
                        <i class="fa fa-calendar me-1"></i>
                        {{ \Carbon\Carbon::parse($m->tanggal_upload)->translatedFormat('d F Y') }}
                    </small>

                    <div class="d-flex gap-1">

                        {{-- VIEW --}}
                        <a href="{{ route('guru.materi.show', $m->id_materi) }}"
                           class="btn btn-sm btn-outline-info rounded-circle">
                            <i class="fa fa-eye"></i>
                        </a>

                        {{-- EDIT --}}
                        <a href="{{ route('guru.materi.edit', $m->id_materi) }}"
                           class="btn btn-sm btn-outline-warning rounded-circle">
                            <i class="fa fa-pen"></i>
                        </a>

                        {{-- DELETE --}}
                        <form id="hapus{{ $m->id_materi }}"
                              action="{{ route('guru.materi.destroy', $m->id_materi) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger rounded-circle"
                                    data-swal="hapus"
                                    data-form="hapus{{ $m->id_materi }}"
                                    data-nama="{{ $m->judul }}">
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
            <h6 class="text-muted">Belum ada materi</h6>
        </div>

        @endforelse

    </div>

</div>

{{-- ================= MODAL ================= --}}
<div class="modal fade" id="modalPilihKelas">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            <form action="{{ route('guru.materi.create') }}" method="GET">

                <div class="modal-header">
                    <h6 class="mb-0">Pilih Kelas</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    @foreach($kelasDiampu as $k)
                        <label class="d-flex align-items-center gap-2 border rounded p-2 mb-2">
                            <input type="radio" name="id_kelas" value="{{ $k->id_kelas }}" required>
                            <span>{{ $k->nama_kelas }}</span>
                        </label>
                    @endforeach

                </div>

                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Lanjut</button>
                </div>

            </form>

        </div>

    </div>
</div>

{{-- ================= STYLE TAMBAHAN ================= --}}
<style>
.hover-shadow {
    transition: 0.2s;
}
.hover-shadow:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.hover-shadow.i {
    transition: 0.3s;
}

.hover-shadow:hover i {
    transform: scale(1.1);
}
</style>

@endsection