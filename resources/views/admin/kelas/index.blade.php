
@extends('layouts.app')

@section('content')

<h4 class="mt-4 mb-4">Data Kelas & Jurusan</h4>

<!-- SEARCH + TAMBAH -->
<div class="card mb-3 shadow-sm">
<div class="card-body">

<div class="d-flex justify-content-between align-items-end">

<form method="GET" class="d-flex">
<input type="text" name="search" class="form-control me-2"
placeholder="Cari kelas / jurusan...">
<button class="btn btn-primary">
<i class="fa fa-search"></i>
</button>
</form>

<button class="btn btn-success"
data-bs-toggle="modal"
data-bs-target="#modalTambah">
<i class="fas fa-plus-circle me-1"></i> Tambah Kelas
</button>

</div>

</div>
</div>

<!-- TABLE -->
<div class="card shadow-sm">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-light">
<tr>
<th>No</th>
<th>Nama Kelas</th>
<th>Jurusan</th>
<th>Tingkat</th>
<th>Jumlah Siswa</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($kelas as $k)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $k->nama_kelas }}</td>
<td>{{ $k->jurusan }}</td>
<td>{{ $k->tingkat }}</td>

<td class="text-center">
    <a href="{{ route('kelas.siswa',$k->id_kelas) }}"
    class="btn btn-info btn-sm">
        <i class="fa fa-users"></i> Selengkapnya
    </a>
</td>

<td class="text-center">
<div class="d-flex justify-content-center flex-wrap gap-1">

<!-- EDIT -->
<button class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit{{ $k->id_kelas }}">
<i class="fa fa-edit"></i>
</button>

<!-- HAPUS -->
<form action="{{ route('kelas.destroy',$k->id_kelas) }}"
method="POST" id="hapus{{ $k->id_kelas }}" style="display:inline;">
@csrf
@method('DELETE')

<button type="button"
class="btn btn-danger btn-sm"
data-swal="hapus"
data-form="hapus{{ $k->id_kelas }}"
data-nama="{{ $k->nama_kelas }}">
<i class="fa fa-trash"></i>
</button>
</form>

</div>
</td>
</tr>
@endforeach
</tbody>

</table>
</div>

</div>
</div>

{{-- ================= MODAL TAMBAH ================= --}}
<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('kelas.store') }}"
method="POST"
enctype="multipart/form-data"
id="form-tambah-kelas">
@csrf

<div class="modal-header">
<h5><i class="fa fa-plus"></i> Tambah Kelas & Jurusan</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="text" name="nama_kelas"
class="form-control mb-3"
placeholder="Nama Kelas" required>

<div class="mb-3">
<label class="form-label">Jurusan</label>
<select name="jurusan" class="form-control" required>
<option value="">-- Pilih Jurusan --</option>
<option value="Agribisnis Pengolahan Hasil Perikanan">Agribisnis Pengolahan Hasil Perikanan</option>
<option value="Agribisnis Pembudidayaan Ikan Air Payau dan Laut">Agribisnis Pembudidayaan Ikan Air Payau dan Laut</option>
<option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Tingkat</label>
<select name="tingkat" class="form-control" required>
<option value="">-- Pilih Tingkat --</option>
<option value="X">X</option>
<option value="XI">XI</option>
<option value="XII">XII</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Upload Data Siswa (Excel)</label>
<input type="file" name="file_siswa"
class="form-control"
accept=".xlsx,.xls,.csv">
<small class="text-muted">Format: nis,nama,jenis kelamin,nisn</small>
</div>

</div>

<div class="modal-footer">

<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
<i class="fa fa-times"></i> Batal
</button>

<button type="button"
class="btn btn-success"
data-swal="simpan"
data-form="form-tambah-kelas">
<i class="fa fa-save"></i> Simpan
</button>

</div>
</form>

</div>
</div>
</div>

{{-- ================= MODAL EDIT ================= --}}
@foreach($kelas as $k)
<div class="modal fade" id="edit{{ $k->id_kelas }}">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('kelas.update',$k->id_kelas) }}"
method="POST"
enctype="multipart/form-data"
id="form-edit-{{ $k->id_kelas }}">
@csrf
@method('PUT')

<div class="modal-header">
<h5><i class="fa fa-edit"></i> Edit Kelas & Jurusan</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="text" name="nama_kelas"
value="{{ $k->nama_kelas }}"
class="form-control mb-2" required>

<select name="jurusan" class="form-control mb-2" required>
<option value="">-- Pilih Jurusan --</option>
<option value="Agribisnis Pengolahan Hasil Perikanan"
{{ $k->jurusan == 'Agribisnis Pengolahan Hasil Perikanan' ? 'selected' : '' }}>
Agribisnis Pengolahan Hasil Perikanan
</option>
<option value="Agribisnis Pembudidayaan Ikan Air Payau dan Laut"
{{ $k->jurusan == 'Agribisnis Pembudidayaan Ikan Air Payau dan Laut' ? 'selected' : '' }}>
Agribisnis Pembudidayaan Ikan Air Payau dan Laut
</option>
<option value="Teknik Komputer dan Jaringan"
{{ $k->jurusan == 'Teknik Komputer dan Jaringan' ? 'selected' : '' }}>
Teknik Komputer dan Jaringan
</option>
</select>

<select name="tingkat" class="form-control mb-2" required>
<option value="">-- Pilih Tingkat --</option>
<option value="X" {{ $k->tingkat == 'X' ? 'selected' : '' }}>X</option>
<option value="XI" {{ $k->tingkat == 'XI' ? 'selected' : '' }}>XI</option>
<option value="XII" {{ $k->tingkat == 'XII' ? 'selected' : '' }}>XII</option>
</select>

<div class="mb-2">
<label>Upload Ulang Data Siswa (Excel)</label>
<input type="file" name="file_siswa"
class="form-control"
accept=".xlsx,.xls,.csv">
<small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
</div>

</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">
<i class="fas fa-times"></i> Batal
</button>

<button type="button"
class="btn btn-warning"
data-swal="edit"
data-form="form-edit-{{ $k->id_kelas }}">
<i class="fa fa-save"></i> Update 
</button>
</div>

</form>

</div>
</div>
</div>
@endforeach

<!-- CSS KHUSUS MOBILE (SAMA SEMUA MENU) -->
<style>
@media (max-width: 768px) {

    .card-body > .d-flex {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px;
    }

    .card-body form.d-flex {
        width: 100%;
    }

    .card-body button.btn-success {
        width: 100%;
    }

    table td, table th {
        font-size: 12px;
        white-space: nowrap;
    }

    .card-body {
        padding: 12px !important;
    }

    h4 {
        font-size: 16px;
    }

}
</style>

@endsection

