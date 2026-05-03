@extends('layouts.guru')

@section('title','Buat Soal')

@section('content')

<div class="container">

<h4 class="mb-4 fw-bold">
    Buat Soal - {{ $tugas->judul }}
</h4>

<form id="form-soal" action="{{ route('guru.tugas.soal.store',$tugas->id_tugas) }}" method="POST">
@csrf

<input type="hidden" name="action" id="action">

@for($i = 0; $i < $tugas->jumlah_soal; $i++)

@php
    $soal = $tugas->soal->where('urutan', $i)->first();
@endphp

<div class="card mb-4 shadow-sm">
<div class="card-body">

<h6 class="fw-bold">Soal {{ $i+1 }}</h6>

<textarea name="soal[{{ $i }}][pertanyaan]"
class="form-control mb-3 editor"
id="editor-{{ $i }}">
{{ $soal->pertanyaan ?? '' }}
</textarea>

{{-- PILIHAN GANDA --}}
@if($tugas->jenis_soal == 'pg')

@php
    // 🔥 pastikan tidak null & index rapi
    $pilihanList = $soal && $soal->pilihanJawaban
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
        {{ ($pilihan && $pilihan->is_benar == 1) ? 'checked' : '' }}>
    </div>

    {{-- TEXT --}}
    <input type="text"
    name="soal[{{ $i }}][pilihan][{{ $j }}]"
    class="form-control"
    value="{{ $pilihan->jawaban ?? '' }}" {{-- 🔥 PAKAI JAWABAN --}}
    placeholder="Pilihan {{ chr(65+$j) }}">

</div>

@endfor
@endif

</div>
</div>

@endfor

<!-- ACTION -->
<div class="d-flex justify-content-between">

    <!-- DRAFT -->
    <button type="button"
        class="btn btn-secondary"
        data-swal="simpan"
        data-swal-scope="soal"
        data-form="form-soal">
        Simpan Draft
    </button>

</form>

<!-- PUBLISH -->
<form id="form-publish" action="{{ route('guru.tugas.publish',$tugas->id_tugas) }}" method="POST">
@csrf

<button type="button"
    class="btn btn-success"
    data-swal="publish"
    data-swal-scope="soal"
    data-form="form-publish">
    Kirim Tugas
</button>

</form>

</div>

</div>

{{-- 🔥 CKEDITOR CDN --}}
{{-- CKEDITOR CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

let editors = []

document.addEventListener('DOMContentLoaded', function () {

    // ================= CKEDITOR =================
    document.querySelectorAll('.editor').forEach((el) => {
        ClassicEditor
            .create(el, {

                toolbar: {
                    items: [
                        'heading','|',
                        'bold','italic','underline','strikethrough','|',
                        'fontSize','fontFamily','fontColor','fontBackgroundColor','|',
                        'alignment','|',
                        'bulletedList','numberedList','|',
                        'outdent','indent','|',
                        'link','imageUpload','insertTable','blockQuote','codeBlock','|',
                        'undo','redo'
                    ]
                },

                extraPlugins: [ MyCustomUploadAdapterPlugin ],

                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2' }
                    ]
                },

                image: {
                    toolbar: [
                        'imageTextAlternative',
                        'imageStyle:inline',
                        'imageStyle:block',
                        'imageStyle:side'
                    ]
                },

                placeholder: 'Tulis soal dengan lengkap...'

            })
            .then(editor => {
                editors.push(editor)
            })
            .catch(error => {
                console.error(error)
            })
    })





    // ================= SWEET ALERT =================
    document.querySelectorAll('[data-swal-scope="soal"]').forEach(btn => {

        btn.addEventListener('click', function (e) {

            e.preventDefault()
            e.stopImmediatePropagation()

            let type = this.dataset.swal
            let form = document.getElementById('form-soal')

            // DRAFT
            if (type === 'simpan') {

                document.getElementById('action').value = 'draft'

                Swal.fire({
                    title: 'Simpan Draft?',
                    text: 'Data akan disimpan sebagai draft',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit()
                    }
                })
            }

            // PUBLISH
            if (type === 'publish') {

                document.getElementById('action').value = 'publish'

                let kosong = false

                // cek CKEDITOR
                editors.forEach(editor => {
                    if(editor.getData().trim() === ''){
                        kosong = true
                    }
                })

                // cek pilihan
                form.querySelectorAll('input[type="text"]').forEach(el => {
                    if (el.value.trim() === '') kosong = true
                })

                let radios = form.querySelectorAll('input[type="radio"]')
                let checked = form.querySelectorAll('input[type="radio"]:checked')

                if (radios.length > 0 && checked.length === 0) {
                    kosong = true
                }

                if (kosong) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Isi semua soal sebelum publish!'
                    })
                    return
                }

                Swal.fire({
                    title: 'Kirim Tugas?',
                    text: 'Tugas akan dikirim ke siswa',
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Kirim'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit()
                    }
                })
            }

        })

    })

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