@extends('layouts.guru')

@section('content')

<div class="container-fluid mt-4">

    <!-- HEADER (DISESUAIKAN DENGAN CARD) -->
    <div class="mx-auto mb-4" style="max-width: 750px;">
        <span class="badge bg-primary-subtle text-primary mb-2">
            Kelas {{ $tugas->kelas->nama_kelas }}
        </span>

        <h4 class="mb-1">{{ $tugas->judul }}</h4>

        <p class="text-muted small mb-0">
            <i class="fa fa-book"></i> {{ $tugas->mapel->nama_mapel ?? '-' }}
        </p>
    </div>

    <!-- CARD (TETAP SEPERTI SEBELUMNYA) -->
    <div class="card shadow-sm border-0 mx-auto w-100" style="max-width: 750px;">

        <!-- TOP BAR -->
        <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom flex-wrap gap-2">

            <!-- INFO -->
            <small class="text-muted">
                Mengumpulkan 
                <strong>{{ $jawaban->count() }}</strong> 
                dari 
                <strong>{{ $siswa->count() }}</strong> siswa
            </small>

            <!-- EXPORT BUTTON -->
            <div class="d-flex align-items-center gap-2">
                <span class="fw-semibold text-muted small">
                    Export Nilai:
                </span>

                <a href="{{ route('guru.nilai.export.excel', $tugas->id_tugas) }}"
                   class="btn btn-sm btn-success">
                    <i class="fa fa-file-excel"></i> Excel
                </a>

                <a href="{{ route('guru.nilai.export.pdf', $tugas->id_tugas) }}"
                   class="btn btn-sm btn-danger">
                    <i class="fa fa-file-pdf"></i> PDF
                </a>
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive d-flex justify-content-center">

            <table class="table table-hover align-middle table-sm mb-0"
                   style="max-width: 700px; width:100%;">

                <thead class="table-light">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th width="400">Nama Siswa</th>
                        <th width="120" class="text-center">Nilai</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($data as $d)
                    <tr>
                        <td class="text-center text-muted">
                            {{ $loop->iteration }}
                        </td>

                        <td class="fw-medium">
                            {{ $d['nama'] }}
                        </td>

                        <td class="text-center">
                            @if($d['nilai'] !== null)
                                <span class="fw-bold text-success">
                                    {{ $d['nilai'] }}
                                </span>
                            @else
                                <span class="text-muted small">
                                    Belum mengerjakan
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection