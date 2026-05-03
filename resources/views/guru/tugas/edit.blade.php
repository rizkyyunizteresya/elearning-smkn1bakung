@extends('layouts.guru')

@section('title','Edit Tugas')

@section('content')

<div class="container">

<h4 class="mb-4 fw-bold">Edit Tugas</h4>

<form id="formUpdateTugas"
action="{{ route('guru.tugas.update',$tugas->id_tugas) }}"
method="POST">
@csrf

@php
$isDraft = $tugas->status == 'draft';
@endphp

{{-- ================= STEP 1-3 ================= --}}
<div class="card mb-4">
<div class="card-body">

<label>Kelas</label>
<select name="id_kelas" class="form-control mb-2"
{{ !$isDraft ? 'disabled' : '' }} id="kelasSelect">
<option value="">-- pilih kelas --</option>
@foreach($kelasDiampu as $kelas)
<option value="{{ $kelas->id_kelas }}"
{{ $tugas->id_kelas == $kelas->id_kelas ? 'selected' : '' }}>
{{ $kelas->nama_kelas }}
</option>
@endforeach
</select>

<label>Mapel</label>
<select name="id_mapel" class="form-control mb-2"
{{ !$isDraft ? 'disabled' : '' }} id="mapelSelect">
<option value="">-- pilih mapel --</option>
@foreach($manajemen as $m)
@if($m->id_kelas == $tugas->id_kelas)
<option value="{{ $m->mapel->id_mapel }}"
{{ $tugas->id_mapel == $m->mapel->id_mapel ? 'selected' : '' }}>
{{ $m->mapel->nama_mapel }}
</option>
@endif
@endforeach
</select>

<label>Judul</label>
<input type="text" name="judul" class="form-control mb-2"
value="{{ $tugas->judul }}">

<label>Deskripsi</label>
<textarea name="deskripsi" class="form-control mb-2">{{ $tugas->deskripsi }}</textarea>

<label>Jenis Soal</label>
<select id="jenisSoal" name="jenis_soal" class="form-control mb-2"
{{ !$isDraft ? 'disabled' : '' }}>
<option value="pg" {{ $tugas->jenis_soal == 'pg' ? 'selected' : '' }}>PG</option>
<option value="essay" {{ $tugas->jenis_soal == 'essay' ? 'selected' : '' }}>Essay</option>
</select>

<label>Jumlah Soal</label>
<input type="number" id="jumlahSoal" name="jumlah_soal"
value="{{ $tugas->jumlah_soal }}"
class="form-control mb-2"
{{ !$isDraft ? 'disabled' : '' }}>

<label>Jumlah Pilihan</label>
<input type="number" id="jumlahPilihan" name="jumlah_pilihan"
value="{{ $tugas->jumlah_pilihan }}"
class="form-control mb-2"
{{ !$isDraft ? 'disabled' : '' }}>

<label>Nilai per Soal</label>
<input type="number" name="nilai_per_soal"
value="{{ $tugas->nilai_per_soal }}"
class="form-control mb-2"
{{ !$isDraft ? 'disabled' : '' }}>

<label>Deadline</label>
<input type="date" name="deadline_tanggal"
value="{{ \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d') }}"
class="form-control mb-2">

<input type="time" name="deadline_jam"
value="{{ \Carbon\Carbon::parse($tugas->deadline)->format('H:i') }}"
class="form-control mb-2">

</div>
</div>

{{-- ================= SOAL ================= --}}
<div id="container-soal">



@for($i = 0; $i < $tugas->jumlah_soal; $i++)

@php
$soal = $tugas->soal->where('urutan',$i)->first();
@endphp

<div class="card mb-3 shadow-sm">
<div class="card-body">

<h6>Soal {{ $i+1 }}</h6>

<textarea name="soal[{{ $i }}][pertanyaan]"
class="form-control mb-3 editor"
id="editor-{{ $i }}"
{{ !$isDraft ? 'readonly' : '' }}>
{{ $soal->pertanyaan ?? '' }}
</textarea>

@if($tugas->jenis_soal == 'pg')

@php
    $pilihanList = ($soal && $soal->pilihanJawaban)
        ? $soal->pilihanJawaban->values()
        : collect();
@endphp

@for($j = 0; $j < $tugas->jumlah_pilihan; $j++)

@php
    $pilihan = $pilihanList->get($j);
@endphp

<div class="input-group mb-2">

    {{-- RADIO --}}
    <div class="input-group-text">
        <input type="radio"
name="soal[{{ $i }}][jawaban]"
value="{{ $j }}"
{{ ($pilihan && $pilihan->is_benar == 1) ? 'checked' : '' }}
{{ !$isDraft ? 'disabled' : '' }}>
    </div>

    {{-- TEXT --}}
    <input type="text"
name="soal[{{ $i }}][pilihan][{{ $j }}]"
class="form-control"
value="{{ $pilihan->jawaban ?? '' }}"
placeholder="Pilihan {{ chr(65+$j) }}"
{{ !$isDraft ? 'readonly' : '' }}>

</div>

@endfor
@endif

</div>
</div>

@endfor



</div>

{{-- ACTION --}}
<div class="d-flex justify-content-end gap-2 mt-4">

<a href="{{ route('guru.tugas.index') }}" class="btn btn-secondary">
Kembali
</a>

<button type="button"
class="btn btn-success"
data-swal="edit"
data-form="formUpdateTugas"
data-nama="Tugas">
Update Tugas
</button>

</div>

</form>

</div>

{{-- ================= CKEDITOR ================= --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

let editors = []
let firstLoad = true

document.addEventListener('DOMContentLoaded', function(){

    // ================= CKEDITOR =================
    function initEditor(){
        document.querySelectorAll('.editor').forEach((el) => {

            // cegah double init
            if(el.classList.contains('ck-editor__editable')) return

            ClassicEditor.create(el, {
                toolbar: {
                    items: [
                        'heading','|',
                        'bold','italic','underline','strikethrough','|',
                        'fontSize','fontFamily','fontColor','fontBackgroundColor','|',
                        'alignment','|',
                        'bulletedList','numberedList','|',
                        'outdent','indent','|',
                        'link','uploadImage','insertTable','blockQuote','codeBlock','|',
                        'undo','redo'
                    ]
                },

                extraPlugins: [ MyCustomUploadAdapterPlugin ],

                image: {
                    toolbar: [
                        'imageTextAlternative',
                        'imageStyle:inline',
                        'imageStyle:block',
                        'imageStyle:side'
                    ]
                },

                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells'
                    ]
                },

                placeholder: 'Tulis soal dengan lengkap...'

            }).then(editor => {
                editors.push(editor)
            })
            .catch(err => console.error(err))

        })
    }

    initEditor()

    // ================= MAPEL DINAMIS =================
    document.getElementById('kelasSelect')?.addEventListener('change', function(){

        let kelasId = this.value

        fetch('/guru/mapel-by-kelas/' + kelasId)
        .then(res => res.json())
        .then(data => {

            let mapelSelect = document.getElementById('mapelSelect')
            mapelSelect.innerHTML = '<option value="">-- pilih mapel --</option>'

            data.forEach(item => {
                mapelSelect.innerHTML += `
                    <option value="${item.id_mapel}">
                        ${item.nama_mapel}
                    </option>
                `
            })

        })

    })

    // ================= AUTO GENERATE SOAL =================
    const jumlahSoalInput = document.getElementById('jumlahSoal')
    const jumlahPilihanInput = document.getElementById('jumlahPilihan')
    const jenisSoalInput = document.getElementById('jenisSoal')
    const container = document.getElementById('container-soal')

    function renderSoal(){

        if(firstLoad){
            firstLoad = false
            return
        }

        let jumlahSoal = parseInt(jumlahSoalInput.value) || 0
        let jumlahPilihan = parseInt(jumlahPilihanInput.value) || 0
        let jenis = jenisSoalInput.value

        let html = ''

        for(let i=0; i<jumlahSoal; i++){

            html += `
            <div class="card mb-3 shadow-sm">
            <div class="card-body">

            <h6>Soal ${i+1}</h6>

            <textarea name="soal[${i}][pertanyaan]"
            class="form-control mb-3 editor"
            id="editor-${i}"></textarea>
            `

            if(jenis === 'pg'){
                for(let j=0; j<jumlahPilihan; j++){
                    html += `
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input type="radio" name="soal[${i}][jawaban]" value="${j}">
                        </div>
                        <input type="text"
                        name="soal[${i}][pilihan][${j}]"
                        class="form-control"
                        placeholder="Pilihan ${String.fromCharCode(65+j)}">
                    </div>
                    `
                }
            }

            html += `</div></div>`
        }

        container.innerHTML = html

        // 🔥 INIT ULANG CKEDITOR SETELAH GENERATE
        setTimeout(() => {
            initEditor()
        }, 100)
    }

    jumlahSoalInput?.addEventListener('input', renderSoal)
    jumlahPilihanInput?.addEventListener('input', renderSoal)
    jenisSoalInput?.addEventListener('change', renderSoal)

})


// ================= UPLOAD IMAGE =================
function MyCustomUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        return new MyUploadAdapter(loader);
    };
}

class MyUploadAdapter {
    constructor(loader) {
        this.loader = loader;
    }

    upload() {
        return this.loader.file.then(file => new Promise((resolve, reject) => {

            let data = new FormData();
            data.append('upload', file);

            fetch("/upload-image", {
                method: 'POST',
                body: data,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(result => {
                resolve({
                    default: result.url
                });
            })
            .catch(err => reject(err));

        }));
    }

    abort() {}
}

</script>

@endsection