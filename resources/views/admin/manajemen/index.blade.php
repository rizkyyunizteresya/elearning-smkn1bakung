@extends('layouts.app')
@section('content')

<h4 class="mt-4 mb-4">Manajemen Akademik</h4>

<!-- SEARCH + BUTTON -->
<div class="card shadow-sm mb-3">
<div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">

<form method="GET" class="d-flex" style="width:300px;">
<input type="text" name="search" class="form-control me-2"
placeholder="Cari guru / mapel / kelas...">
<button class="btn btn-primary">
<i class="fa fa-search"></i>
</button>
</form>

<button class="btn btn-success"
data-bs-toggle="modal"
data-bs-target="#modalTambah">
<i class="fas fa-plus-circle me-1"></i> Tambah Data Akademik
</button>

</div>
</div>

<!-- TABLE -->
<div class="card shadow-sm">
<div class="card-body">

    <div class="table-responsive"> <!-- TAMBAHKAN INI -->

       
<table class="table table-bordered table-striped">
<thead class="table-light">
<tr>
<th>No</th>
<th>Guru</th>
<th>Mapel</th>
<th>Kelas & Jurusan</th>
<th>Jadwal</th>
<th>Tahun</th>
<th>Semester</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $d)

@php
$parts = explode(' - ', $d->jadwal);
$hari = $parts[0] ?? '';
$start = $parts[1] ?? '';
$end = $parts[2] ?? '';
@endphp

<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->pendidik->nama_guru }}</td>
<td>{{ $d->mapel->nama_mapel }}</td>
<td>{{ $d->kelas->nama_kelas }}</td>
<td>{{ $d->jadwal }}</td>
<td>{{ $d->tahun_ajaran }}</td>
<td>{{ $d->semester }}</td>

<td class="text-center">

    {{-- -tombol edit & hapus --}}
<button class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit{{ $d->id_manajemen }}">
<i class="fa fa-edit"></i>
</button>

<form id="hapus{{ $d->id_manajemen }}"
action="{{ route('manajemen.destroy',$d->id_manajemen) }}"
method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button type="button"
class="btn btn-danger btn-sm"
data-swal="hapus"
data-form="hapus{{ $d->id_manajemen }}"
data-nama="{{ $d->mapel->nama_mapel }}">
<i class="fa fa-trash"></i>
</button>
</form>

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

<form action="{{ route('manajemen.store') }}"
method="POST"
id="form-tambah">
@csrf

<div class="modal-header">
<h5>Tambah Manajemen Akademik</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-2">
<label>Guru</label>
<select name="id_pendidik" class="form-control" required>
<option value="">-- Pilih Guru --</option>
@foreach($pendidik as $p)
<option value="{{ $p->id }}">{{ $p->nama_guru }}</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label>Mata Pelajaran</label>
<select name="id_mapel" class="form-control" required>
<option value="">-- Pilih Mapel --</option>
@foreach($mapel as $m)
<option value="{{ $m->id_mapel }}">{{ $m->nama_mapel }}</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label>Kelas & Jurusan</label>
<select name="id_kelas" class="form-control" required>
<option value="">-- Pilih Kelas --</option>
@foreach($kelas as $k)
<option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
@endforeach
</select>
</div>

{{-- JADWAL HARI DAN JAM --}}
<div class="mb-2">
<label>Hari</label>
<select id="hari" class="form-control">
<option value="">-- Pilih Hari --</option>
<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
</select>
</div>

<div class="mb-2">
    <label>Jam Mulai Pelajaran</label>
    <select id="jam_mulai" class="form-control">
        <option value="">-- Pilih Jam Mulai --</option>
    </select>
</div>

<div class="mb-2">
    <label>Jam Selesai Pelajaran</label>
    <select id="jam_selesai" class="form-control">
        <option value="">-- Pilih Jam Selesai --</option>
    </select>
</div>

<input type="hidden" name="jadwal" id="jadwal">


<div class="mb-2">
<label>Tahun Ajaran</label>
<input type="text" name="tahun_ajaran"
class="form-control"
placeholder="2025/2026">
</div>

<div class="mb-2">
<label>Semester</label>
<select name="semester" class="form-control">
<option value="Ganjil">Ganjil</option>
<option value="Genap">Genap</option>
</select>
</div>

</div>

<div class="modal-footer">

<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
    <i class="fas fa-times"></i> Batal
</button>

<button type="button"
class="btn btn-success"
data-swal="simpan"
data-form="form-tambah"
onclick="
let hari = document.getElementById('hari').value;
let mulai = document.getElementById('jam_mulai').value;
let selesai = document.getElementById('jam_selesai').value;

if(!mulai || !selesai){
    alert('Pilih jam mulai dan selesai');
    return;
}

let start = mulai.split(' - ')[0];
let end = selesai.split(' - ')[1];

if(start >= end){
    alert('Jam selesai harus setelah jam mulai');
    return;
}

document.getElementById('jadwal').value =
hari + ' - ' + start + ' - ' + end;
">
<i class="fa fa-save"></i> Simpan
</button>

</div>

</form>

</div>
</div>
</div>

{{-- ================= MODAL EDIT ================= --}}
@foreach($data as $d)
@php
$jadwal = explode(' - ', $d->jadwal);
$hari = $jadwal[0] ?? '';
$jam = $jadwal[1] ?? '';
@endphp

<div class="modal fade" id="edit{{ $d->id_manajemen }}">
<div class="modal-dialog">
<div class="modal-content">

<form action="{{ route('manajemen.update',$d->id_manajemen) }}"
method="POST"
id="form-edit-{{ $d->id_manajemen }}">
@csrf
@method('PUT')

<div class="modal-header">
<h5>Edit Manajemen Akademik</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div class="mb-2">
<label>Guru</label>
<select name="id_pendidik" class="form-control">
@foreach($pendidik as $p)
<option value="{{ $p->id }}"
{{ $d->id_pendidik == $p->id ? 'selected' : '' }}>
{{ $p->nama_guru }}
</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label>Mata Pelajaran</label>
<select name="id_mapel" class="form-control">
@foreach($mapel as $m)
<option value="{{ $m->id_mapel }}"
{{ $d->id_mapel == $m->id_mapel ? 'selected' : '' }}>
{{ $m->nama_mapel }}
</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label>Kelas & Jurusan</label>
<select name="id_kelas" class="form-control">
@foreach($kelas as $k)
<option value="{{ $k->id_kelas }}"
{{ $d->id_kelas == $k->id_kelas ? 'selected' : '' }}>
{{ $k->nama_kelas }}
</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label>Hari</label>
<select id="hari-edit-{{ $d->id_manajemen }}" class="form-control">
<option {{ $hari == 'Senin' ? 'selected' : '' }}>Senin</option>
<option {{ $hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
<option {{ $hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
<option {{ $hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
<option {{ $hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
</select>
</div>

<div class="mb-2">
    <label>Jam Mulai Pelajaran</label>
    <select id="jam_mulai_edit_{{ $d->id_manajemen }}" class="form-control">
        <option value="">-- Pilih Jam Mulai --</option>
    </select>
</div>

<div class="mb-2">
    <label>Jam Selesai pelajaran</label>
    <select id="jam_selesai_edit_{{ $d->id_manajemen }}" class="form-control">
        <option value="">-- Pilih Jam Selesai --</option>
    </select>
</div>

<input type="hidden" name="jadwal" id="jadwal-edit-{{ $d->id_manajemen }}">

<div class="mb-2">
<label>Tahun Ajaran</label>
<input type="text" name="tahun_ajaran"
value="{{ $d->tahun_ajaran }}"
class="form-control">
</div>

<div class="mb-2">
<label>Semester</label>
<select name="semester" class="form-control">
<option {{ $d->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
<option {{ $d->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
</select>
</div>

</div>

<div class="modal-footer">

<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
    <i class="fas fa-times"></i> Batal
</button>

<button type="button"
class="btn btn-warning"
data-swal="edit"
data-form="form-edit-{{ $d->id_manajemen }}"
onclick="
let hari = document.getElementById('hari-edit-{{ $d->id_manajemen }}').value;
let mulai = document.getElementById('jam_mulai_edit_{{ $d->id_manajemen }}').value;
let selesai = document.getElementById('jam_selesai_edit_{{ $d->id_manajemen }}').value;

if(!mulai || !selesai){
    alert('Pilih jam mulai dan selesai');
    return;
}

let start = mulai.split(' - ')[0];
let end = selesai.split(' - ')[1];

if(start >= end){
    alert('Jam selesai harus setelah jam mulai');
    return;
}

document.getElementById('jadwal-edit-{{ $d->id_manajemen }}').value =
hari + ' - ' + start + ' - ' + end;
">

<i class="fa fa-save"></i> Update
</button>

</div>

</form>

</div>
</div>
</div>
@endforeach

<script>
    const jamNormal = [
    { label: "Jam 2", waktu: "07:15 - 08:00" },
    { label: "Jam 3", waktu: "08:00 - 08:45" },
    { label: "Jam 4", waktu: "08:45 - 09:30" },
    { label: "Jam 5", waktu: "09:30 - 10:15" },

    // ISTIRAHAT (tidak usah dimasukkan kalau tidak ingin dipilih)
    { label: "Jam 7", waktu: "10:30 - 11:10" },
    { label: "Jam 8", waktu: "11:10 - 11:50" },
    { label: "Jam 9", waktu: "11:50 - 12:30" },

    { label: "Jam 11", waktu: "13:00 - 13:40" },
    { label: "Jam 12", waktu: "13:40 - 14:20" },
    { label: "Jam 13", waktu: "14:20 - 15:00" }
];
    
const jamJumat = [
    { label: "Jam 2", waktu: "08:30 - 09:00" },
    { label: "Jam 3", waktu: "09:00 - 09:30" },
    { label: "Jam 4", waktu: "09:30 - 10:00" },
    { label: "Jam 5", waktu: "10:00 - 10:30" },

    { label: "Jam 7", waktu: "10:30 - 11:00" },
    { label: "Jam 8", waktu: "11:00 - 11:30" },
    { label: "Jam 9", waktu: "11:30 - 12:30" },

    // ISTIRAHAT / JEDA (tetap dimasukkan tapi tidak dipakai kalau mau)
    { label: "Jam 10", waktu: "12:30 - 13:05" },
    { label: "Jam 11", waktu: "13:05 - 13:40" },
    { label: "Jam 12", waktu: "13:40 - 14:15" },
    { label: "Jam 13", waktu: "14:15 - 14:50" },
    { label: "Jam 14", waktu: "14:50 - 17:00" }
];
    
function loadJam2(selectHari, jamMulai, jamSelesai, selectedStart = null, selectedEnd = null) {

let hari = selectHari.value;
let dataJam = (hari === 'Jumat') ? jamJumat : jamNormal;

jamMulai.innerHTML = '<option value="">-- Pilih Jam Mulai --</option>';
jamSelesai.innerHTML = '<option value="">-- Pilih Jam Selesai --</option>';

dataJam.forEach(item => {

    let label = `${item.label} (${item.waktu})`;
    let start = item.waktu.split(' - ')[0];
    let end = item.waktu.split(' - ')[1];

    jamMulai.innerHTML += `
        <option value="${item.waktu}">
            ${label}
        </option>
    `;

    jamSelesai.innerHTML += `
        <option value="${item.waktu}">
            ${label}
        </option>
    `;
});
}

    
    // ================= TAMBAH =================
    const hariTambah = document.getElementById('hari');
const jamMulai = document.getElementById('jam_mulai');
const jamSelesai = document.getElementById('jam_selesai');

if (hariTambah) {
    hariTambah.addEventListener('change', function(){
        loadJam2(hariTambah, jamMulai, jamSelesai);
    });
}
    // ================= EDIT =================
    document.querySelectorAll('[id^="hari-edit-"]').forEach(function(hariSelect){

const id = hariSelect.id.replace('hari-edit-', '');

const jamMulai = document.getElementById('jam_mulai_edit_' + id);
const jamSelesai = document.getElementById('jam_selesai_edit_' + id);

const start = "{{ $start }}";
const end = "{{ $end }}";

loadJam2(hariSelect, jamMulai, jamSelesai, start, end);

hariSelect.addEventListener('change', function(){
    loadJam2(hariSelect, jamMulai, jamSelesai);
});

});
    </script>

@endsection