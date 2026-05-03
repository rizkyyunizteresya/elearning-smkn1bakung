@extends('layouts.guru')

@section('page_title','Data Siswa')

@section('content')

<div class="mb-4">
    <span class="badge bg-primary-subtle text-primary mb-2">
        Kelas {{ $kelas->nama_kelas }}
    </span>
    <h4 class="mb-1">Data Siswa</h4>
    <p class="text-muted small mb-0">Daftar seluruh siswa dalam kelas</p>
</div>



<div class="card shadow-sm border-0">
    <div class="card-body p-0">

        {{-- Toolbar --}}
        <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom flex-wrap gap-2">
            <div class="input-group" style="max-width: 280px;">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="searchInput" class="form-control border-start-0 ps-0"
                       placeholder="Cari nama atau NIS...">
            </div>
            <small class="text-muted">
                Menampilkan <strong id="countShown">{{ $siswa->count() }}</strong>
                dari <strong>{{ $siswa->count() }}</strong> siswa
            </small>
        </div>

    

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="siswaTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa </th>
                        <th>Jenis Kelamin</th>
                        <th>NISN</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->nisn ?? '-' }}</td> <!-- ✅ TAMBAHAN -->
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.getElementById('searchInput').addEventListener('input', function () {
    let q = this.value.toLowerCase();
    let rows = document.querySelectorAll('#siswaTable tbody tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush