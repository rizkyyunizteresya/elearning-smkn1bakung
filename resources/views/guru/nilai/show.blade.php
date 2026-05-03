@extends('layouts.guru')

@section('content')

<div class="container-fluid mt-2 pb-4">

    {{-- ===== HEADER ===== --}}
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2">
            {{ $tugas->kelas->nama_kelas ?? '-' }}
        </span>

        <h4 class="mb-1">{{ $tugas->judul }}</h4>

        <div class="text-muted small d-flex flex-wrap gap-3">
            <span><i class="fa fa-book"></i> {{ $tugas->mapel->nama_mapel ?? '-' }}</span>
            <span><i class="fa fa-clock"></i> Deadline: {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') }}</span>
        </div>
    </div>

    {{-- ===== CARD TABLE ===== --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-15">

            {{-- TOOLBAR --}}
            <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom flex-wrap gap-2">

                {{-- SEARCH --}}
                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput"
                           class="form-control border-start-0 ps-0"
                           placeholder="Cari nama siswa...">
                </div>

                {{-- INFO --}}
                <small class="text-muted">
                    Mengumpulkan 
                    <strong id="countSubmit">{{ $jawaban->count() }}</strong>
                    dari 
                    <strong>{{ $totalSiswa }}</strong> siswa
                </small>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="siswaTable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Waktu Submit</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($jawaban as $j)
                    <tr>

                        {{-- NO --}}
                        <td>{{ $loop->iteration }}</td>

                        {{-- NAMA --}}
                        <td class="fw-semibold">
                            {{ $j->siswa->nama }}
                        </td>

                        {{-- WAKTU --}}
                        <td>
                            <i class="fa fa-clock text-muted me-1"></i>
                            {{ \Carbon\Carbon::parse($j->waktu_submit)->format('d M Y H:i') }}
                        </td>

                        {{-- STATUS --}}
                        <td>
                            @if($j->nilai !== null)
                                <span class="badge bg-success">
                                    Nilai: {{ $j->nilai }}
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Belum dinilai
                                </span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            @if($j->nilai !== null)
                            <a href="{{ route('guru.nilai.detail',$j->id_jawaban) }}"
                                class="btn btn-sm btn-outline-info">
                                 Detail
                             </a>
                            @else
                                <a href="{{ route('guru.nilai.form',$j->id_jawaban) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="fa fa-pen"></i>
                                </a>
                            @endif
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada siswa yang mengerjakan
                        </td>
                    </tr>
                    @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection


@push('scripts')
<script>
document.getElementById('searchInput').addEventListener('input', function () {
    let q = this.value.toLowerCase();
    let rows = document.querySelectorAll('#siswaTable tbody tr');
    let count = 0;

    rows.forEach(row => {
        let show = row.innerText.toLowerCase().includes(q);
        row.style.display = show ? '' : 'none';
        if(show) count++;
    });

    document.getElementById('countSubmit').innerText = count;
});
</script>
@endpush