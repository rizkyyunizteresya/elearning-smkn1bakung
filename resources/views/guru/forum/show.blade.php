@extends('layouts.guru')

@section('content')

<div class="container-fluid mt-3">

    {{-- HEADER --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">

            <div>
                <h5 class="fw-bold mb-1">{{ $forum->judul }}</h5>
                <small class="text-muted">
                    <i class="fa fa-users"></i> {{ $forum->kelas->nama_kelas ?? '-' }} 
                    | 
                    <i class="fa fa-book"></i> {{ $forum->mapel->nama_mapel ?? '-' }}
                </small>
            </div>

            <a href="{{ route('guru.forum.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-arrow-left"></i>
            </a>

        </div>
    </div>

    {{-- CHAT BOX --}}
    <div class="card shadow-sm border-0">

        {{-- BODY CHAT --}}
        <div class="card-body" id="chatBox" style="height: 400px; overflow-y:auto; background:#f5f7fb;">

            @forelse($forum->messages as $msg)

                @php
                    $isGuru = $msg->id_pendidik != null;

                    // 🔥 TAMBAHAN FOTO (TIDAK MENGUBAH LOGIC LAIN)
                    $foto = $msg->pendidik
                        ? ($msg->pendidik->foto
                            ? asset('storage/'.$msg->pendidik->foto)
                            : 'https://ui-avatars.com/api/?name='.urlencode($msg->pendidik->nama_guru ?? 'Guru'))
                        : ($msg->siswa->foto
                            ? asset('storage/'.$msg->siswa->foto)
                            : 'https://ui-avatars.com/api/?name='.urlencode($msg->siswa->nama ?? 'Siswa'));
                @endphp

<div class="mb-3 d-flex {{ $isGuru ? 'justify-content-end' : 'justify-content-start' }}"
data-message-id="{{ $msg->id }}">

    {{-- AVATAR (DI LUAR BUBBLE) --}}
    <img src="{{ $foto }}"
     class="rounded-circle me-2"
     width="38" height="38">

    <div style="max-width: 70%;">

        {{-- REPLY --}}
        @if($msg->reply)
            <div class="small text-muted mb-1 border-start ps-2">
                <i class="fa fa-reply"></i>
                {{ $msg->reply->message }}
            </div>
        @endif

        {{-- BUBBLE --}}
        @php
            $warnaSiswa = ['bg-warning-subtle', 'bg-light', 'bg-success-subtle'];
            $randomWarna = $warnaSiswa[$msg->id % 3];
        @endphp

        <div class="p-2 rounded shadow-sm
            {{ $isGuru ? 'bg-primary text-white' : $randomWarna }}">

            {{-- NAMA (TANPA FOTO LAGI) --}}
            <div class="fw-semibold small mb-1">

                @if($msg->pendidik)
                    <span class="text-warning fw-bold">GURU</span>
                    <span class="mx-1">|</span>
                    {{ $msg->pendidik->nama_guru ?? 'Guru' }}
                @else
                    {{ $msg->siswa->nama ?? 'Siswa' }}
                @endif

            </div>

            {{-- ISI --}}
            <div>
                {{ $msg->message }}
            </div>

            {{-- FILE --}}
            @if($msg->file)
                <div class="mt-1">
                    <a href="{{ asset('storage/'.$msg->file) }}" target="_blank"
                       class="text-decoration-underline small {{ $isGuru ? 'text-white' : '' }}">
                        📎 Lihat File
                    </a>
                </div>
            @endif

            {{-- WAKTU --}}
            <div class="text-end small mt-1 opacity-75">
                {{ $msg->created_at->format('H:i') }}
            </div>

        </div>

        {{-- BUTTON REPLY --}}
        <div class="mt-1 text-end">
            <button class="btn btn-sm btn-light border"
                onclick="setReply({{ $msg->id }}, `{!! addslashes($msg->message) !!}`)">
                <i class="fa fa-reply"></i>
            </button>
        </div>

    </div>
</div>

            @empty

                <div class="text-center text-muted">
                    Belum ada pesan
                </div>

            @endforelse

        </div>

        {{-- INPUT CHAT --}}
        <div class="card-footer bg-white">

            <div id="replyBox" class="mb-2 d-none">
                <div class="alert alert-light border small d-flex justify-content-between align-items-center">
                    <span id="replyText"></span>
                    <button type="button" class="btn-close" onclick="clearReply()"></button>
                </div>
            </div>

            <form action="{{ route('guru.forum.send') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="forum_id" value="{{ $forum->id }}">
                <input type="hidden" name="reply_to" id="reply_to">

                <div class="input-group">

                    <input type="text" name="message"
                           class="form-control"
                           placeholder="Tulis pesan..."
                           required>

                    <button class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i>
                    </button>

                </div>

                <input type="file" name="file" class="form-control mt-2">

            </form>

        </div>

    </div>

</div>

<script>

document.querySelector('input[name="message"]').addEventListener('keypress', function(e){
    if(e.key === 'Enter'){
        e.preventDefault();
        this.closest('form').submit();
    }
});

function setReply(id, text) {
    document.getElementById('reply_to').value = id;
    document.getElementById('replyText').innerText = text;
    document.getElementById('replyBox').classList.remove('d-none');
}

function clearReply() {
    document.getElementById('reply_to').value = '';
    document.getElementById('replyBox').classList.add('d-none');
}

let lastMessageId = {{ $forum->messages->last()->id ?? 0 }};

setInterval(() => {

    fetch("{{ route('guru.forum.show', $forum->id) }}")
        .then(res => res.text())
        .then(html => {

            let parser = new DOMParser();
            let doc = parser.parseFromString(html, 'text/html');

            let newMessages = doc.querySelectorAll('[data-message-id]');

            newMessages.forEach(el => {
                let id = parseInt(el.dataset.messageId);

                if (id > lastMessageId) {
                    document.getElementById('chatBox').appendChild(el);
                    lastMessageId = id;
                }
            });

        });

}, 3000);

</script>

@endsection