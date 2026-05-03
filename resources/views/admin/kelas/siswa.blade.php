@extends('layouts.app')

@section('page_title','Data Siswa')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <span class="badge bg-primary-subtle text-primary mb-2">Kelas {{ $kelas->nama_kelas }}</span>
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
            <table class="table table-hover align-middle mb-0" id="siswaTable">
                <thead class="table-light">
                    <tr>
                        <th class="text-muted fw-medium small text-uppercase ps-3" style="width: 50px;">No</th>
                        <th class="text-muted fw-medium small text-uppercase">NIS</th>
                        <th class="text-muted fw-medium small text-uppercase">Nama Siswa</th>
                        <th class="text-muted fw-medium small text-uppercase">Jenis Kelamin</th>
                        <th class="text-muted fw-medium small text-uppercase">NISN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td class="ps-3">{{ $loop->iteration }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->nisn ?? '-' }}</td> <!-- ✅ TAMBAHAN -->
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">Belum ada data siswa.</td>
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
    const q = this.value.toLowerCase();
    const rows = document.querySelectorAll('#siswaTable tbody tr');
    let shown = 0;
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const match = text.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) shown++;
    });
    document.getElementById('countShown').textContent = shown;
});
</script>
@endpush