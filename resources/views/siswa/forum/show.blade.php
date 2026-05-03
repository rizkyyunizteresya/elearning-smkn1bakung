@extends('layouts.siswa')

@section('content')

<div class="container-fluid mt-3">

    {{-- HEADER --}}
    <div class="bg-white shadow rounded-xl p-4 mb-3 flex justify-between items-center">
        <div>
            <h5 class="font-bold text-lg">{{ $forum->judul }}</h5>
            <small class="text-gray-500 text-sm">
                <i class="fa fa-users"></i> {{ $forum->kelas->nama_kelas ?? '-' }} 
                |
                <i class="fa fa-book"></i> {{ $forum->mapel->nama_mapel ?? '-' }}
            </small>
        </div>

        <a href="{{ route('siswa.forum.index') }}"
           class="text-gray-500 hover:text-gray-700">
            <i class="fa fa-arrow-left"></i>
        </a>
    </div>

    {{-- CHAT --}}
    <div class="bg-white shadow rounded-xl flex flex-col h-[75vh]">

        {{-- CHAT BOX --}}
        <div id="chatBox" class="p-3 flex-1 overflow-y-auto bg-gray-50 flex flex-col">

            <!-- 🔥 DEFAULT EMPTY STATE -->
            <div class="h-full flex flex-col items-center justify-center text-center text-gray-400">
                <i class="fa fa-comments text-3xl mb-2"></i>
                <p class="text-sm">Belum ada pesan</p>
                <span class="text-xs text-gray-300">Mulai diskusi sekarang 🚀</span>
            </div>

        </div>

        {{-- REPLY BOX --}}
        <div id="replyBox" class="px-3 hidden">
            <div class="bg-gray-100 text-sm p-2 rounded flex justify-between items-center">
                <span id="replyText"></span>
                <button onclick="clearReply()">✕</button>
            </div>
        </div>

        {{-- INPUT --}}
        <div class="p-3 border-t bg-white">

            {{-- PREVIEW FILE --}}
            <div id="filePreview" class="px-3 mb-2 hidden">
                <div class="bg-gray-100 text-sm p-2 rounded flex justify-between items-center">
                    <div class="flex items-center gap-2 truncate">
                        📎 <span id="fileName" class="truncate"></span>
                    </div>
                    <button type="button" onclick="clearFile()" class="text-red-500">✕</button>
                </div>
            </div>

            <form action="{{ route('siswa.forum.send') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="forum_id" value="{{ $forum->id }}">
                <input type="hidden" name="reply_to" id="reply_to">

                <div class="flex gap-2 items-center">
                    <input type="text" name="message"
                           class="flex-1 border rounded-lg px-3 py-2"
                           placeholder="Tulis pesan...">

                    <label class="cursor-pointer bg-gray-100 px-3 py-2 rounded-lg">
                        📎
                        <input type="file" name="file" id="fileInput" class="hidden" onchange="previewFile()">
                    </label>

                    <button class="bg-blue-500 text-white px-4 rounded-lg">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>

let forumId = {{ $forum->id }};
let isSending = false;

document.querySelector("form").addEventListener("submit", function(){
    isSending = true;
});

// 🔁 LOAD MESSAGE
function loadMessages() {

    if(isSending) return;

    fetch(`/siswa/forum/messages/${forumId}`)
    .then(res => res.json())
    .then(data => {

        let chatBox = document.getElementById('chatBox');
        chatBox.innerHTML = '';


        data.reverse().forEach(msg => {

            let isMe = msg.id_siswa == {{ auth()->user()->siswa->id ?? 0 }};
            let isGuru = msg.pendidik != null;

            let foto = msg.pendidik
                ? (msg.pendidik.foto 
                    ? `/storage/${msg.pendidik.foto}` 
                    : `https://ui-avatars.com/api/?name=${encodeURIComponent(msg.pendidik.nama_guru ?? 'Guru')}`)
                : (msg.siswa && msg.siswa.foto
                    ? `/storage/${msg.siswa.foto}`
                    : `https://ui-avatars.com/api/?name=${encodeURIComponent(msg.siswa?.nama ?? 'Siswa')}`);

            let name = msg.pendidik
                ? `<span class="text-yellow-500 font-bold">GURU</span> | ${msg.pendidik.nama_guru}`
                : msg.siswa.nama;

            let fileHtml = msg.file 
                ? `<div class="mt-2">
                    <a href="/storage/${msg.file}" target="_blank" class="text-xs underline text-blue-300">
                    📎 Lihat File
                    </a>
                   </div>` 
                : '';

            let replyHtml = '';
            if (msg.reply) {

                let replyName = msg.reply.pendidik
                    ? 'GURU | ' + msg.reply.pendidik.nama_guru
                    : (msg.reply.siswa ? msg.reply.siswa.nama : 'Siswa');

                let replyMessage = msg.reply.message ?? '';

                replyHtml = `
                <div class="text-xs text-gray-500 border-l-2 pl-2 mb-1">
                    <b>${replyName}</b><br>
                    ${replyMessage}
                </div>`;
            }

            chatBox.innerHTML += `
            <div class="mb-3 flex ${isMe ? 'justify-end' : 'justify-start'}">
                <div class="max-w-[70%] flex gap-2 items-start">
                    
                    <img src="${foto}" class="w-8 h-8 rounded-full object-cover mt-1">
                
                    <div class="flex-1 flex flex-col">
                
                        ${replyHtml}
                
                        <div class="p-2 rounded-lg shadow ${
                            isMe 
                                ? 'bg-blue-500 text-white' 
                                : isGuru 
                                    ? 'bg-yellow-100 text-gray-800 border border-yellow-300'
                                    : 'bg-gray-200 text-gray-800'
                        }">
                            <div class="text-xs font-semibold mb-1">${name}</div>
                            ${msg.message ?? ''}
                            ${fileHtml}
                            <div class="text-right text-[10px] mt-1 opacity-70">
                                ${new Date(msg.created_at).toLocaleTimeString()}
                            </div>
                        </div>
                
                        <div class="mt-1 text-end">
                            <button onclick='setReply(${msg.id}, ${JSON.stringify({
                                message: msg.message ?? "",
                                name: msg.pendidik 
                                    ? "GURU | " + msg.pendidik.nama_guru 
                                    : msg.siswa.nama
                            })})'
                            class="text-xs bg-white border px-2 py-1 rounded">
                                ↩
                            </button>
                        </div>
                
                    </div>
                </div>
            </div>`;
        });

        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

setInterval(loadMessages, 2000);
loadMessages();

function setReply(id, data){
    document.getElementById('reply_to').value = id;
    document.getElementById('replyText').innerText = data.name + " : " + data.message;
    document.getElementById('replyBox').classList.remove('hidden');
}

function clearReply(){
    document.getElementById('reply_to').value = '';
    document.getElementById('replyBox').classList.add('hidden');
}

function previewFile() {
    let input = document.getElementById('fileInput');
    let preview = document.getElementById('filePreview');
    let fileName = document.getElementById('fileName');

    if (input.files.length > 0) {
        fileName.innerText = input.files[0].name;
        preview.classList.remove('hidden');
    }
}

function clearFile() {
    document.getElementById('fileInput').value = '';
    document.getElementById('filePreview').classList.add('hidden');
}

</script>

@endsection