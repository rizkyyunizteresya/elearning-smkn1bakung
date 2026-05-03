@extends('layouts.siswa')

@section('title','Forum Diskusi')

@section('content')

<div class="min-h-[70vh] flex flex-col">
    <!-- 🔥 HEADER + SEARCH (SESUAIKAN DENGAN MENU SEBELUMNYA) -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">
        <!-- 🔥 TITLE -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i data-feather="message-circle" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">
                    Forum Diskusi
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Diskusikan materi bersama teman dan guru</p>
            </div>
        </div>



        <!-- SEARCH & BUTTON TAMBAH -->
        <div class="flex gap-2 w-full md:w-auto">

            <!-- 🔍 SEARCH (SESUAI DENGAN MENU SEBELUMNYA) -->
            <form method="GET" action="{{ route('siswa.forum.index') }}" class="relative w-full md:w-64">
                <div class="relative group">
                    <input type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari forum..."
                        class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 absolute left-3 top-2.5 text-gray-400 group-focus-within:text-[#6fb9df] transition-colors"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                    </svg>
                </div>
            </form>

            <!-- BUTTON TAMBAH (STYLE SESUAI) -->
            <button onclick="openModal()"
                class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:shadow-lg text-white px-4 rounded-lg transition-all duration-300">
                <i class="fa fa-plus"></i>
            </button>
        </div>
    </div>


    <!-- 📦 CARD GRID (SAMA DENGAN MENU SEBELUMNYA) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($forums as $f)

        <!-- 🔥 CARD FORUM (SESUAI DENGAN STYLE MATERI) -->
        <div class="group bg-white rounded-xl shadow hover:shadow-lg transition-all duration-300 relative border border-gray-100 overflow-hidden h-full flex flex-col">
            
            <!-- GRADIENT BORDER TOP (SAMA DENGAN MENU SEBELUMNYA) -->
            <div class="h-1 bg-gradient-to-r from-[#6fb9df] to-blue-500 rounded-t-2xl"></div>
            
            <div class="p-4 flex flex-col h-full">

                <!-- 🔥 ATAS (LABEL + KELAS) -->
                <div class="flex justify-between items-center mb-3">

                    <!-- LABEL (STYLE SESUAI) -->
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                    {{ $f->type == 'guru' 
                        ? 'bg-blue-100 text-blue-600' 
                        : 'bg-green-100 text-green-600' }}">
                        <i class="fa {{ $f->type == 'guru' ? 'fa-chalkboard-teacher' : 'fa-user-graduate' }} text-[10px] mr-1"></i>
                        {{ $f->type == 'guru' ? 'Forum Materi' : 'Pertanyaan Siswa' }}
                    </span>

                    <!-- KELAS BADGE (STYLE SESUAI MATERI) -->
                    <div class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-2 py-1 rounded-lg text-xs font-medium">
                        <i class="fa fa-users text-[11px] text-[#6fb9df]"></i>
                        <span>{{ $f->kelas->nama_kelas ?? '-' }}</span>
                    </div>

                </div>

                <!-- 🔝 HEADER (FOTO + NAMA) -->
                <div class="flex justify-between items-start mb-3">

                    <div class="flex items-start gap-3">

                        <!-- FOTO (DENGAN EFEK HOVER) -->
                        <img 
                            src="
                            @if($f->type == 'guru')
                                {{ optional($f->pendidik)->foto 
                                    ? asset('storage/'.optional($f->pendidik)->foto) 
                                    : 'https://ui-avatars.com/api/?name='.urlencode(optional($f->pendidik)->nama_guru ?? 'Guru') }}
                            @else
                                {{ optional($f->siswa)->foto 
                                    ? asset('storage/'.optional($f->siswa)->foto) 
                                    : 'https://ui-avatars.com/api/?name='.urlencode(optional($f->siswa)->nama ?? 'Siswa') }}
                            @endif
                            "
                            class="w-10 h-10 rounded-full object-cover border-2 border-blue-100 group-hover:border-[#6fb9df] transition-all duration-300">

                        <div class="flex flex-col leading-tight">
                            <!-- NAMA -->
                            <span class="font-semibold text-sm text-gray-800 group-hover:text-[#6fb9df] transition-colors duration-300">
                                @if($f->type == 'guru')
                                    {{ $f->pendidik->nama_guru ?? 'Guru' }}
                                @else
                                    {{ $f->siswa->nama ?? 'Siswa' }}
                                @endif
                            </span>

                            <!-- MAPEL BADGE -->
                            <div class="inline-flex items-center gap-1 mt-1 bg-blue-50 text-blue-600 px-2 py-0.5 rounded-lg text-xs font-medium w-fit">
                                <i class="fa fa-book text-[10px]"></i>
                                <span>{{ $f->mapel->nama_mapel ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- JUDUL -->
                <h3 class="font-semibold text-gray-800 mb-1 text-sm group-hover:text-[#6fb9df] transition-colors duration-300 line-clamp-2">
                    {{ $f->judul }}
                </h3>

                <!-- DESKRIPSI -->
                <p class="text-xs text-gray-500 line-clamp-3 mb-4 leading-relaxed">
                    {{ $f->deskripsi ?? '-' }}
                </p>

                <!-- FOOTER (MT-AUTO AGAR RATA BAWAH) -->
                <div class="mt-auto flex justify-between items-center pt-3 border-t border-gray-100">

                    <!-- TANGGAL -->
                    <div class="text-xs text-gray-400 flex items-center gap-1.5">
                        <i data-feather="calendar" class="w-3 h-3 text-[#6fb9df]"></i>
                        <span>{{ $f->created_at->format('d M Y') }}</span>
                    </div>

                    <!-- AKSI (KOMENTAR + LIKE + DELETE) -->
                    <div class="flex items-center gap-3">

                        <!-- 💬 KOMENTAR -->
                        <a href="{{ route('siswa.forum.show',$f->id) }}"
                           class="flex items-center gap-1 text-gray-500 text-xs hover:text-[#6fb9df] transition-colors duration-200">
                            <i class="fa fa-comments text-[#6fb9df] text-sm"></i>
                            <span>{{ $f->komentar_count ?? 0 }}</span>
                        </a>

                        <!-- 👍 LIKE -->
                        <button 
                            onclick="event.stopPropagation(); toggleLike({{ $f->id }}, this)"
                            class="flex items-center gap-1 text-xs transition-all duration-200
                            {{ $f->is_liked ?? false ? 'text-blue-500' : 'text-gray-500' }}
                            hover:text-blue-500">

                            <i class="fa fa-thumbs-up text-sm"></i>

                            <span id="like-count-{{ $f->id }}">
                                {{ $f->likes_count ?? 0 }}
                            </span>
                        </button>

                        <!-- 🗑️ DELETE (HANYA UNTUK PEMILIK) -->
                        @if(isset($f->id_siswa) && $f->id_siswa == auth()->user()->siswa->id)
                        <form id="hapusForum{{ $f->id }}"
                              action="{{ route('siswa.forum.destroy', $f->id) }}"
                              method="POST"
                              onclick="event.stopPropagation();"
                              class="inline">
                            @csrf
                            @method('DELETE')

                            <button type="button"
                                class="text-red-400 hover:text-red-600 transition-colors duration-200 text-sm"
                                data-swal="hapus"
                                data-form="hapusForum{{ $f->id }}"
                                data-nama="{{ $f->judul }}">
                                <i class="fa fa-trash text-sm"></i>
                            </button>
                        </form>
                        @endif

                    </div>

                </div>

            </div>
        </div>

        @empty
        
        <!-- EMPTY STATE (SESUAI DENGAN MENU SEBELUMNYA) -->
        <div class="col-span-1 md:col-span-2 lg:col-span-3">
            <div class="flex flex-col items-center justify-center py-12 px-4 bg-white rounded-xl shadow-sm">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                    <i data-feather="message-circle" class="w-6 h-6 text-gray-400"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-700 mb-1">Belum ada diskusi</h3>
                <p class="text-sm text-gray-400 text-center">Jadilah yang pertama bertanya atau berdiskusi! 💬</p>
            </div>
        </div>
        @endforelse
    </div>
</div>


<!-- ================= MODAL (TAILWIND) DIPERBAIKI ================= -->
<div id="modalForum" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">

    <div class="bg-white rounded-xl w-full max-w-md p-5 shadow-2xl transform transition-all duration-300 scale-95 opacity-0" id="modalForumContent">

        <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fa fa-comment-dots text-blue-500 text-sm"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800">Tanya ke Guru</h3>
            </div>
            <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 transition-colors">
                ✕
            </button>
        </div>

        <form action="{{ route('siswa.forum.store') }}" method="POST">
            @csrf

            <!-- MAPEL -->
            <div class="mb-4">
                <label class="text-sm font-medium text-gray-700 block mb-1">Mata Pelajaran</label>
                <select name="id_mapel" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300" required>
                    <option value="">-- Pilih --</option>
                    @foreach($mapel as $m)
                        <option value="{{ $m->id_mapel }}">
                            {{ $m->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JUDUL -->
            <div class="mb-4">
                <label class="text-sm font-medium text-gray-700 block mb-1">Topik</label>
                <input type="text" name="judul"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300" required>
            </div>

            <!-- DESKRIPSI -->
            <div class="mb-5">
                <label class="text-sm font-medium text-gray-700 block mb-1">Detail</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300"></textarea>
            </div>

            <button class="w-full bg-gradient-to-r from-blue-500 to-indigo-500 hover:shadow-lg text-white py-2.5 rounded-lg transition-all duration-300 font-medium">
                <i class="fa fa-paper-plane text-sm mr-2"></i>
                Kirim Pertanyaan
            </button>

        </form>

    </div>

</div>

<!-- SCRIPT -->
<script>
function openModal(){
    const modal = document.getElementById('modalForum');
    const content = document.getElementById('modalForumContent');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal(){
    const modal = document.getElementById('modalForum');
    const content = document.getElementById('modalForumContent');
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

// klik luar modal = close
document.getElementById('modalForum').addEventListener('click', function(e){
    if(e.target === this){
        closeModal();
    }
});

function toggleLike(id, el){
    fetch(`/siswa/forum/${id}/like`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        // update jumlah like
        document.getElementById('like-count-'+id).innerText = data.total;
        // toggle warna
        el.classList.toggle('text-blue-500');
        el.classList.toggle('text-gray-500');
        // animasi kecil 🔥
        el.classList.add('scale-110');
        setTimeout(() => {
            el.classList.remove('scale-110');
        }, 150);
    });
}

// Re-initialize feather icons
if (typeof feather !== 'undefined') {
    feather.replace();
}
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .group {
        transition: all 0.3s ease;
    }
    
    .group:hover {
        transform: translateY(-2px);
    }
</style>

@endsection