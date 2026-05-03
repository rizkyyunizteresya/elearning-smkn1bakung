@extends('layouts.guru')

@section('page_title','Upload Materi')

@section('content')

<div class="container mt-3">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h5 class="mb-4 fw-semibold">Upload Materi</h5>

            <form id="form-simpan-materi"
                  action="{{ route('guru.materi.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- HIDDEN --}}
                <input type="hidden" name="id_kelas" value="{{ $kelasDipilih }}">

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul" class="form-control"
                           placeholder="Masukkan judul materi" required>
                </div>

                {{-- MAPEL --}}
                <div class="mb-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="id_mapel" class="form-select" required>
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapelDiampu as $mapel)
                            <option value="{{ $mapel->id_mapel }}">
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- FILE --}}
                <div class="mb-3">
                    <label class="form-label">Upload File Materi</label>
                    <input type="file" name="file" class="form-control">
                </div>

                {{-- TANGGAL --}}
                <div class="mb-3">
                    <label class="form-label">Tanggal Upload</label>
                    <input type="date" name="tanggal_upload" class="form-control" required>
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi Materi</label>
                    <textarea id="summernote" name="deskripsi"></textarea>
                </div>

                {{-- BUTTON --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('guru.materi.index') }}" class="btn btn-secondary">Kembali</a>

                    <button type="button"
                        class="btn btn-primary"
                        data-swal="simpan"
                        data-form="form-simpan-materi"
                        data-nama="Materi">
                        Simpan Materi
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection

{{-- SUMMERNOTE --}}
@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function() {
    $('#summernote').summernote({
        height: 200
    });
});
</script>

@endpush