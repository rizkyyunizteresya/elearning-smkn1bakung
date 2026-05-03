
@extends('layouts.app')
@section('content')

<h4 class="mt-4 mb-4">Mata Pelajaran</h4>

<!-- SEARCH + BUTTON -->
<div class="card shadow-sm mb-3">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-end">

            <form method="GET" class="d-flex" style="width:300px;">
                <input type="text" name="search" class="form-control me-2"
                    placeholder="Cari kode / nama mapel">
                <button class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>

            <button class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahMapel">
                <i class="fas fa-plus-circle me-1"></i> Tambah Mapel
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
    <th>Kode</th>
    <th>Nama Mata Pelajaran</th>
    <th>Deskripsi</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($mapel as $m)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $m->kode_mapel }}</td>
<td>{{ $m->nama_mapel }}</td>
<td>{{ $m->deskripsi }}</td>

<td class="text-center">
<div class="d-flex justify-content-center flex-wrap gap-1">

<button class="btn btn-warning btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#edit{{ $m->id_mapel }}">
    <i class="fa fa-edit"></i>
</button>

<form id="hapus{{ $m->id_mapel }}" action="{{ route('mapel.destroy',$m->id_mapel) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button type="button"
    class="btn btn-danger btn-sm"
    data-swal="hapus"
    data-form="hapus{{ $m->id_mapel }}"
    data-nama="{{ $m->nama_mapel }}">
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

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambahMapel">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('mapel.store') }}" method="POST" id="form-tambah-mapel">
@csrf

<div class="modal-header">
<h5>Tambah Mata Pelajaran</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <input type="text" name="kode_mapel" class="form-control mb-2" placeholder="Kode Mapel" required>

    <input type="text" name="nama_mapel" class="form-control mb-2" placeholder="Nama Mapel" required>
       
    <select name="deskripsi" class="form-select">
        <option value="">-- Pilih Jenis Mapel --</option>
        <option value="MAPEL PRODUKTIF">MAPEL PRODUKTIF</option>
        <option value="MAPEL UMUM">MAPEL UMUM</option>
    </select>
    
</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">
    <i class="fa fa-times me-1"></i> Batal
</button>

<button type="button"
    class="btn btn-success"
    data-swal="simpan"
    data-form="form-tambah-mapel">
    <i class="fa fa-save me-1"></i> Simpan
</button>
</div>

</form>

</div>
</div>
</div>


<!-- MODAL EDIT -->
@foreach($mapel as $m)
<div class="modal fade" id="edit{{ $m->id_mapel }}" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('mapel.update',$m->id_mapel) }}" 
      method="POST" 
      id="form-edit-{{ $m->id_mapel }}">
@csrf
@method('PUT')

<div class="modal-header">
<h5 class="modal-title">
    <i class="fa fa-edit me-2"></i> Edit Mata Pelajaran
</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <div class="mb-3">
        <label>Kode Mapel</label>
        <input type="text" name="kode_mapel"
            value="{{ $m->kode_mapel }}"
            class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Mapel</label>
        <input type="text" name="nama_mapel"
            value="{{ $m->nama_mapel }}"
            class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <select name="deskripsi" class="form-control">
            <option value="">-- Pilih Jenis Mapel --</option>
            
            <option value="MAPEL PRODUKTIF"
                {{ $m->deskripsi == 'MAPEL PRODUKTIF' ? 'selected' : '' }}>
                MAPEL PRODUKTIF
            </option>
    
            <option value="MAPEL UMUM"
                {{ $m->deskripsi == 'MAPEL UMUM' ? 'selected' : '' }}>
                MAPEL UMUM
            </option>
    
        </select>
    </div>

</div>

<div class="modal-footer">

<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
    <i class="fa fa-times"></i> Batal
</button>

<button type="button"
    class="btn btn-warning"
    data-swal="edit"
    data-form="form-edit-{{ $m->id_mapel }}">
    <i class="fa fa-save"></i> Update
</button>

</div>

</form>

</div>
</div>
</div>
@endforeach


<!-- CSS KHUSUS MOBILE (SAMA DENGAN DATA PENDIDIK) -->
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

