
@extends('layouts.app')
@section('content')

<h4 class="mt-4 mb-4">Data Pendidik SMKN 1 Bakung</h4>


<!-- CARD PENCARIAN -->
<div class="card shadow-sm mb-3">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-end">

            <!-- FORM PENCARIAN -->
            <form method="GET" action="{{ route('datapendidik.index') }}" class="d-flex">

                <input type="text"
                    name="search"
                    class="form-control me-2"
                    placeholder="Cari NIP Guru..."
                    value="{{ request('search') }}">

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-magnifying-glass me-1"></i>
                </button>
            </form>

            <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahPendidik">
                <i class="fas fa-plus-circle me-1"></i> Tambah Pendidik
            </a>

        </div>
    </div>
</div>


<!-- CARD TABEL -->
<div class="card shadow-sm">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-light">
<tr>
<th width="50">No</th>
<th>NIP</th>
<th>Nama Guru</th>
<th>Jenis Kelamin</th>
<th>Email</th>
<th>No Telp</th>
<th width="120">Aksi</th>
</tr>
</thead>

<tbody>
@forelse($pendidik as $p)

<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $p->nip }}</td>
<td>{{ $p->nama_guru }}</td>
<td>
    @if($p->jenis_kelamin == 'Laki-laki')
        <span class="badge bg-primary"><i class="fas fa-mars me-1"></i>Laki-laki</span>
    @else
        <span class="badge bg-danger"><i class="fas fa-venus me-1"></i>Perempuan</span>
    @endif
</td>
<td>{{ $p->email }}</td>
<td>{{ $p->no_telp }}</td>

<td class="text-center">
<div class="d-flex justify-content-center flex-wrap gap-1">

    <!--TOMBOL EDIT -->
    <a href="javascript:void(0);"
       class="btn btn-warning btn-sm px-2"
       data-bs-toggle="modal"
       data-bs-target="#modalEdit{{ $p->id }}">
        <i class="fas fa-pen-to-square"></i>
    </a>

    <!-- TOMBOL HAPUS -->
    <form id="form-hapus-{{ $p->id }}" 
        action="{{ route('datapendidik.destroy', $p->id) }}" 
        method="POST" style="display:inline;">
      @csrf
      @method('DELETE')
  
      <button type="button"
          class="btn btn-danger btn-sm"
          data-swal="hapus"
          data-form="form-hapus-{{ $p->id }}"
          data-nama="{{ $p->nama_guru }}">
          <i class="fas fa-trash"></i>
      </button>
  </form>

</div>
</td>
</tr>

@empty
<tr>
<td colspan="7" class="text-center">Data tidak ditemukan</td>
</tr>
@endforelse

</tbody>
</table>
</div>

</div>
</div>



<!-- MODAL TAMBAH PENDIDIK -->
<div class="modal fade" id="modalTambahPendidik" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-user-plus me-2"></i>Tambah Data Pendidik
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="form-tambah-pendidik"
                  action="{{ route('datapendidik.store') }}"
                  method="POST">
                @csrf

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="nip" class="form-label">
                                NIP <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                name="nip"
                                id="nip"
                                class="form-control @error('nip') is-invalid @enderror"
                                value="{{ old('nip') }}"
                                placeholder="Masukkan NIP"
                                required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nama_guru" class="form-label">
                                Nama Guru <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                name="nama_guru"
                                id="nama_guru"
                                class="form-control @error('nama_guru') is-invalid @enderror"
                                value="{{ old('nama_guru') }}"
                                placeholder="Masukkan nama lengkap"
                                required>
                            @error('nama_guru')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Telepon</label>
                            <input type="text"
                                name="no_telp"
                                class="form-control"
                                value="{{ old('no_telp') }}"
                                placeholder="08xxxxxxxxxx">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times me-1"></i> Batal
                    </button>

                    <button type="button"
                        class="btn btn-success"
                        data-swal="simpan"
                        data-form="form-tambah-pendidik">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


@foreach($pendidik as $p)

<div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Data Pendidik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('datapendidik.update', $p->id) }}" 
                method="POST"
                id="form-edit-{{ $p->id }}">
              @csrf
              @method('PUT')

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>NIP</label>
                            <input type="text" name="nip" class="form-control" value="{{ $p->nip }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama Guru</label>
                            <input type="text" name="nama_guru" class="form-control" value="{{ $p->nama_guru }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="Laki-laki" {{ $p->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $p->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $p->email }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>No Telepon</label>
                            <input type="text" name="no_telp" class="form-control" value="{{ $p->no_telp }}">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>

                    <button type="button"
                    class="btn btn-warning"
                    data-swal="edit"
                    data-form="form-edit-{{ $p->id }}">
                    <i class="fas fa-save"></i> Update
                    </button>       

                </div>
            </form>
        </div>
    </div>
</div>

@endforeach


<!-- CSS KHUSUS MOBILE (TANPA MERUSAK DESKTOP) -->
<style>
@media (max-width: 768px) {

    /* header jadi turun */
    .card-body > .d-flex {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px;
    }

    /* form full */
    .card-body form.d-flex {
        width: 100%;
    }

    /* tombol tambah full */
    .card-body a.btn {
        width: 100%;
    }

    /* tabel */
    table td, table th {
        font-size: 12px;
        white-space: nowrap;
    }

    /* padding */
    .card-body {
        padding: 12px !important;
    }

    /* judul */
    h4 {
        font-size: 16px;
    }

}
</style>

@endsection

