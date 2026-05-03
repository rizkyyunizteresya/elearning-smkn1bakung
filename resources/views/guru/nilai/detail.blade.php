@extends('layouts.guru')

@section('content')

<div class="container mt-4">

    {{-- ===== HEADER CARD ===== --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-1">Detail Jawaban Siswa</h5>

            <div class="text-muted small d-flex flex-wrap gap-3 mt-2">
                <span>
                    <i class="fa fa-user"></i>
                    {{ $jawaban->siswa->nama }}
                </span>

                <span>
                    <i class="fa fa-book"></i>
                    {{ $jawaban->tugas->mapel->nama_mapel ?? '-' }}
                </span>

                <span>
                    <i class="fa fa-users"></i>
                    {{ $jawaban->tugas->kelas->nama_kelas ?? '-' }}
                </span>

                <span>
                    <i class="fa fa-clock"></i>
                    {{ \Carbon\Carbon::parse($jawaban->waktu_submit)->format('d M Y H:i') }}
                </span>
            </div>

        </div>
    </div>


    {{-- ===== LIST SOAL ===== --}}
    @foreach($jawaban->detail as $d)

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">

            {{-- NOMOR --}}
            <h6 class="fw-bold mb-3 text-primary">
                Soal {{ $loop->iteration }}
            </h6>

            {{-- PERTANYAAN --}}
            <div class="mb-3">
                {!! $d->soal->pertanyaan !!}
            </div>

            {{-- ===================== --}}
            {{-- PILIHAN GANDA --}}
            {{-- ===================== --}}
            @if($d->soal->tipe_soal == 'pg')

            <div class="mt-3">

                @foreach($d->soal->pilihanJawaban as $p)

                @php
                    $isDipilih = $p->id == $d->jawaban_siswa;
                    $isBenar   = $p->is_benar == 1;
                @endphp

                <div class="p-3 mb-2 border rounded d-flex justify-content-between align-items-center
                    @if($isBenar) border-success bg-success-subtle
                    @elseif($isDipilih) border-danger bg-danger-subtle
                    @endif
                ">

                    {{-- TEXT --}}
                    <div>
                        {{ $p->jawaban }}
                    </div>

                    {{-- ICON --}}
                    <div>
                        @if($isBenar)
                            <span class="text-success fw-semibold">
                                <i class="fa fa-check-circle"></i> Benar
                            </span>
                        @elseif($isDipilih)
                            <span class="text-danger fw-semibold">
                                <i class="fa fa-times-circle"></i> Salah
                            </span>
                        @endif
                    </div>

                </div>

                @endforeach

            </div>

            @else

            {{-- ===================== --}}
            {{-- ESSAY --}}
            {{-- ===================== --}}

            <div class="mt-3">

                <div class="mb-2 text-muted small">
                    Jawaban Siswa:
                </div>

                <div class="border rounded p-3 bg-light">
                    {!! $d->jawaban_siswa !!}
                </div>

            </div>

            @endif

        </div>
    </div>

    @endforeach


    {{-- ===== FORM NILAI ===== --}}
    @php
        $adaEssay = $jawaban->detail->contains(function($d){
            return $d->soal->tipe_soal == 'essay';
        });
    @endphp

    @if($adaEssay)

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h6 class="fw-bold mb-3 text-primary">Input Nilai Essay</h6>

            <form id="form-simpan-nilai"
            action="{{ route('guru.nilai.simpan', $jawaban->id_jawaban) }}"
            method="POST">
          @csrf
      
          <div class="mb-3">
              <input type="number"
                  name="nilai"
                  class="form-control"
                  placeholder="Masukkan nilai (0 - 100)"
                  required>
          </div>
      
          <button type="button"
              class="btn btn-success"
              data-swal="simpan"
              data-form="form-simpan-nilai"
              data-nama="Nilai Siswa">
      
              <i class="fa fa-save"></i> Simpan Nilai
          </button>
      </form>

        </div>
    </div>

    @endif


    {{-- BACK --}}
    <div class="mt-3">
        <a href="{{ route('guru.nilai.show', $jawaban->id_tugas) }}"
           class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

</div>

@endsection