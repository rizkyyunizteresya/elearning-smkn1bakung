@extends('layouts.guru')

@section('page_title','Detail Materi')

@section('content')

<div class="container-fluid mt-4 pb-5">

    <div class="row">
        <div class="col-md-8 col-lg-7">

            {{-- CARD UTAMA --}}
            <div class="card shadow-sm border-0 rounded- position-relative">

                {{-- strip kiri (pengganti CSS before) --}}
                <div class="position-absolute top-0 inset-s-0 h-100"
                     style="width:6px;background:linear-gradient(180deg,#2389e0,#3fa8f5);border-radius:20px 0 0 8px;">
                </div>

                <div class="card-body p-4 ps-5">

                    {{-- INFO --}}
                    <div class="d-flex flex-wrap gap-2 mb-3">

                        <span class="badge bg-primary d-flex align-items-center gap-1">
                            <i class="fa fa-users"></i>
                            {{ $materi->kelas->nama_kelas ?? '-' }}
                        </span>

                        <span class="badge bg-success d-flex align-items-center gap-1">
                            <i class="fa fa-book"></i>
                            {{ $materi->mapel->nama_mapel ?? '-' }}
                        </span>

                        <span class="badge bg-secondary d-flex align-items-center gap-1">
                            <i class="fa fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($materi->tanggal_upload)->translatedFormat('d F Y') }}
                        </span>

                    </div>

                    {{-- JUDUL --}}
                    <h4 class="fw-bold mb-4">
                        {{ $materi->judul }}
                    </h4>

                    {{-- DESKRIPSI --}}
                    <div class="bg-light border rounded-3 p-4 mb-4" style="line-height:1.8;">
                        {!! $materi->deskripsi !!}
                    </div>

                    {{-- FILE --}}
                    @if($materi->file)
                    <div class="d-flex flex-wrap gap-2 pt-3 border-top">

                        <a href="{{ asset('storage/'.$materi->file) }}"
                           target="_blank"
                           class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">

                            <i class="fa fa-eye"></i> Lihat File
                        </a>

                        <a href="{{ url('storage/'.$materi->file) }}"
                           download="{{ $materi->nama_file }}"
                           class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">

                            <i class="fa fa-download"></i> Download
                        </a>

                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

<div class="position-relative">

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ route('guru.materi.index') }}"
       class="btn btn-light border shadow-sm rounded-pill d-flex align-items-center gap-2 px-3 py-2 position-absolute"
       style="bottom: -10px; left: 10px; z-index:10;">

        <i class="fa fa-arrow-left"></i>
        Kembali
    </a>

</div>

@endsection