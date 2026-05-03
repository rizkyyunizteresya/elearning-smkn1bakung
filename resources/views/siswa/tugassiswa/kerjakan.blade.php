@extends('layouts.siswa')

@section('title','Kerjakan Tugas')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="bg-white shadow rounded-xl p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            {{ $tugas->judul }}
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            {{ $tugas->deskripsi }}
        </p>

        <div class="flex flex-wrap gap-3 mt-3 text-xs text-gray-400">
            <span>📘 {{ $tugas->mapel->nama_mapel ?? '-' }}</span>
            <span>🏫 {{ $tugas->kelas->nama_kelas ?? '-' }}</span>
            <span>⏰ Deadline: {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') }}</span>
        </div>
    </div>

    <!-- FORM -->
    <form id="formTugas" action="{{ route('siswa.tugas.submit', $tugas->id_tugas) }}" method="POST">
        @csrf

        @foreach($tugas->soal as $i => $soal)

        <div class="bg-white shadow rounded-xl p-5 mb-5 border-l-4 border-blue-400">

            <!-- NOMOR -->
            <h4 class="font-semibold text-gray-800 mb-3">
                Soal {{ $i + 1 }}
            </h4>

            <!-- PERTANYAAN -->
            <div class="text-gray-700 mb-4">
                {!! $soal->pertanyaan !!}
            </div>

            <!-- PILIHAN GANDA -->
            @if($soal->tipe_soal == 'pg')

            <div class="space-y-2" data-soal="pg" data-id="{{ $soal->id_soal }}">
            
                @foreach($soal->pilihanJawaban as $p)
            
                <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition">
            
                    <input type="radio"
                           name="jawaban[{{ $soal->id_soal }}]"
                           value="{{ $p->id }}"
                           class="text-blue-500">
            
                    <span>{{ $p->jawaban }}</span>
            
                </label>
            
                @endforeach
            
            </div>
            @else

            <!-- ESSAY -->
            <textarea name="essay[{{ $soal->id_soal }}]"
                rows="4"
                class="editor w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-400"
                placeholder="Tulis jawaban kamu..."></textarea>

            @endif

        </div>

        @endforeach

        <!-- SUBMIT -->
        <div class="text-right mt-6">
            <button type="button" id="btnSubmit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Kumpulkan Jawaban
            </button>
        </div>

    </form>

</div>

<!-- CK EDITOR TEXT AREA-->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let editors = [];

// 🔥 OPTIONAL: CUSTOM UPLOAD (kalau nanti pakai upload gambar)
function MyCustomUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        return {
            upload: () => {
                return loader.file
                    .then(file => new Promise((resolve, reject) => {

                        // ⚠️ sementara dummy (belum upload ke server)
                        const reader = new FileReader();

                        reader.onload = () => {
                            resolve({
                                default: reader.result
                            });
                        };

                        reader.onerror = error => reject(error);

                        reader.readAsDataURL(file);

                    }));
            }
        };
    };
}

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

                placeholder: 'Tulis jawaban essay dengan lengkap...'

            })
            .then(editor => {
                editors.push(editor);
            })
            .catch(error => {
                console.error(error);
            });
    });

});


//DATA SWAL BUTTON

document.getElementById('btnSubmit').addEventListener('click', function () {

let belumDiisi = false;

// =========================
// 🔥 SYNC CKEDITOR
// =========================
if (typeof editors !== 'undefined') {
    editors.forEach(editor => {
        editor.updateSourceElement();
    });
}

// =========================
// VALIDASI PG
// =========================
document.querySelectorAll('[data-soal="pg"]').forEach(group => {

    let radio = group.querySelector('input[type="radio"]');
    if (!radio) return;

    let name = radio.name;
    let checked = document.querySelector('input[name="'+name+'"]:checked');

    if (!checked) {
        belumDiisi = true;
    }
});

// =========================
// VALIDASI ESSAY
// =========================
document.querySelectorAll('textarea[name^="essay"]').forEach(el => {
    if (el.value.trim() === '') {
        belumDiisi = true;
    }
});

// =========================
// ALERT JIKA KOSONG
// =========================
if (belumDiisi) {
    Swal.fire({
        icon: 'warning',
        title: 'Jawaban belum lengkap!',
        text: 'Masih ada soal yang belum diisi!'
    });
    return;
}

// =========================
// KONFIRMASI
// =========================
Swal.fire({
    title: 'Yakin kumpulkan jawaban?',
    text: "Jawaban tidak bisa diubah lagi!",
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#2563eb',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, kumpulkan!',
    cancelButtonText: 'Batal'
}).then((result) => {
    if (result.isConfirmed) {
        document.getElementById('formTugas').submit(); // 🔥 submit manual
    }
});

});
</script>

@endsection