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
            <div>
                <h4 class="fw-semibold mb-1">Forum Diskusi (Guru)</h4>
                <small class="text-muted">Diskusi dan tanya jawab bersama siswa</small>
            </div>

            {{-- FILTER KELAS --}}
            <div class="d-flex gap-2 mt-2 flex-wrap">

                <a href="{{ route('guru.forum.index') }}"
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
                    data-bs-target="#modalCreateForum">
                <i class="fa fa-comments me-2"></i> Buat Forum
            </button>
        </div>

    </div>

    {{-- LIST --}}
    <div class="row g-4">

        @forelse($forums as $f)

        <div class="col-md-6">

            <div class="card shadow-sm border-0 h-100 card-hover">

                {{-- ================= CARD BODY ================= --}}
                <div class="card-body">

                    {{-- HEADER --}}
                    <div class="d-flex justify-content-between align-items-center">
    
                        {{-- KIRI: ICON + LABEL --}}
                        <div class="d-flex align-items-center gap-2">
                    
                            {{-- ICON --}}
                            <i class="fa fa-comments 
                                {{ $f->type == 'siswa' ? 'text-success' : 'text-primary' }} fs-5">
                            </i>
                    
                            {{-- LABEL --}}
                            @if($f->type == 'siswa')
                                <span class="badge bg-success">Pertanyaan Siswa</span>
                            @else
                                <span class="badge bg-primary">Forum Materi</span>
                            @endif
                    
                        </div>
                    
                        {{-- KANAN: KELAS --}}
                        <div class="d-flex align-items-center gap-2 small text-muted">
                            <i class="fa fa-users text-primary"></i>
                            <span class="fw-semibold">
                                {{ $f->kelas->nama_kelas ?? '-' }}
                            </span>
                        </div>
                    
                    </div>



                    {{-- PROFIL --}}
                    <div class="d-flex align-items-center gap-2 mt-3">

                        <img 
                        src="
                        @if($f->type == 'guru')
                            {{ optional($f->pendidik)->foto 
                                ? asset('storage/'.optional($f->pendidik)->foto) 
                                : 'https://ui-avatars.com/api/?name='.urlencode(optional($f->pendidik)->nama_guru ?? 'Guru') }}
                        @else
                            {{ optional($f->siswa)->foto 
                                ? asset('storage/'.optional($f->siswa)->foto) 
                                : 'https://ui-avatars.com/api/?name='.urlencode(optional($f->siswa)->nama ?? 'Siswa') }}
                        @endif
                        "
                        class="rounded-circle"
                        width="38" height="38">

                        <div>
                            <div class="fw-semibold small">
                                @if($f->type == 'guru')
                                    {{ $f->pendidik->nama_guru ?? 'Guru' }}
                                @else
                                    {{ $f->siswa->nama ?? 'Siswa' }}
                                @endif
                            </div>

                            <div class="text-muted small">
                                <i class="fa fa-book text-primary"></i>
                                {{ $f->mapel->nama_mapel ?? '-' }}
                            </div>
                        </div>

                    </div>

                    {{-- JUDUL --}}
                    <h5 class="mt-3 fw-bold mb-1">{{ $f->judul }}</h5>

                    {{-- DESKRIPSI --}}
                    <p class="text-muted small mb-2">
                        {{ $f->deskripsi ?? '-' }}
                    </p>

                    {{-- WAKTU --}}
                    <div class="small text-muted">
                        <i class="fa fa-clock"></i>
                        {{ $f->created_at->format('d M Y H:i') }}
                    </div>

                </div>

                {{-- ================= FOOTER ================= --}}
                <div class="card-footer bg-white d-flex justify-content-end align-items-center">

                    <div class="d-flex align-items-center gap-3">
                
                        {{-- 💬 KOMENTAR (JADI LINK) --}}
                        <a href="{{ route('guru.forum.show', $f->id) }}"
                           class="small text-muted text-decoration-none d-flex align-items-center gap-1">
                            <i class="fa fa-comments text-primary"></i>
                            {{ $f->komentar_count ?? 0 }}
                        </a>
                
                        {{-- 👍 LIKE --}}
                        <button 
                            onclick="toggleLike({{ $f->id }}, this)"
                            class="border-0 bg-transparent small d-flex align-items-center gap-1
                            {{ $f->is_liked ?? false ? 'text-primary' : 'text-muted' }}">
                
                            <i class="fa fa-thumbs-up"></i>
                
                            <span id="like-count-{{ $f->id }}">
                                {{ $f->likes_count ?? 0 }}
                            </span>
                        </button>
                
                        {{-- 🗑️ DELETE --}}
                        @if($f->type == 'guru')
                        <form id="hapus{{ $f->id }}"
                              action="{{ route('guru.forum.destroy', $f->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                
                            <button type="button"
                                    class="btn btn-sm btn-outline-danger rounded"
                                    data-swal="hapus"
                                    data-form="hapus{{ $f->id }}"
                                    data-nama="{{ $f->judul }}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                        @endif
                
                    </div>   
                </div>

            </div>

        </div>

        @empty
        <div class="col-12 text-center py-5">
            <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
            <h6 class="text-muted">Belum ada forum diskusi</h6>
        </div>
        @endforelse

    </div>
</div>

{{-- ================= MODAL ================= --}}
<div class="modal fade" id="modalCreateForum" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form id="formForum"
              action="{{ route('guru.forum.store') }}"
              method="POST"
              class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fa fa-comments text-primary me-2"></i>
                    Buat Forum Diskusi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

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

                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="id_mapel" id="mapelSelect" class="form-select" required>
                        <option value="">-- Pilih Mapel --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Forum</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="button"
                        class="btn btn-primary"
                        data-swal="simpan"
                        data-form="formForum">
                    <i class="fa fa-save me-1"></i> Simpan Forum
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

    fetch('/forum/mapel/' + kelasId)
    .then(res => res.json())
    .then(data => {
        mapelSelect.innerHTML = '<option value="">-- Pilih Mapel --</option>';
        data.forEach(m => {
            mapelSelect.innerHTML += `<option value="${m.id_mapel}">${m.nama_mapel}</option>`;
        });
    });
});


function toggleLike(id, el){

fetch(`/forum/like/${id}`, {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
})
.then(res => res.json())
.then(data => {

    document.getElementById('like-count-'+id).innerText = data.count;

    el.classList.toggle('text-primary');
    el.classList.toggle('text-gray-500');

});

}
</script>

@endsection