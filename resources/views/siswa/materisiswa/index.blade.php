@extends('layouts.siswa')
@section('title','Materi Siswa')
@section('content')

<div class="min-h-[70vh] flex flex-col">

    <!-- 🔍 HEADER + SEARCH -->
    <div class="mb-6 flex flex-col md:flex-row gap-4 justify-between items-center">

        <!-- 🔥 TITLE -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i data-feather="book-open" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">
                    Materi Pembelajaran
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Akses materi pembelajaran kapan saja</p>
            </div>
        </div>

        <!-- 🔍 SEARCH -->
        <form method="GET" action="{{ route('siswa.materi.index') }}" class="relative w-full md:w-64">
            <div class="relative group">
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari materi / mapel..."
                    class="w-full pl-10 pr-10 py-2 rounded-lg border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-[#6fb9df] focus:border-transparent transition-all duration-300">
                
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 absolute left-3 top-2.5 text-gray-400 group-focus-within:text-[#6fb9df] transition-colors"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>
                
                @if(request('search'))
                <a href="{{ route('siswa.materi.index') }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif
            </div>
        </form>

    </div>

    <!-- 📦 LIST MATERI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @forelse ($materi as $item)

        <!-- 🔥 CARD (DIPERKECIL UKURANNYA) -->
        <div class="group bg-white rounded-xl shadow hover:shadow-lg transition-all duration-300 relative border border-gray-100 overflow-hidden">

            <!-- BADGE KELAS -->
            <div class="absolute top-2 right-2 z-10">
                <div class="flex items-center gap-1 bg-white/95 backdrop-blur-sm text-gray-700 px-2 py-1 rounded-full text-xs font-medium shadow-sm border border-gray-200">
                    <i class="fa fa-users text-[11px] text-[#6fb9df]"></i>
                    <span>{{ $item->kelas->nama_kelas ?? '-' }}</span>
                </div>
            </div>

            <!-- GRADIENT BORDER TOP -->
            <div class="h-1 bg-gradient-to-r from-[#6fb9df] to-blue-500 rounded-t-2xl"></div>
            <!-- CONTENT (PADDING DIKECILKAN) -->
            <div class="p-4">
                
                <!-- ICON (DIKECILKAN) -->
                <div class="w-10 h-10 bg-blue-50 text-[#6fb9df] flex items-center justify-center rounded-lg mb-3 group-hover:scale-110 transition-transform duration-300">
                    <i data-feather="book-open" class="w-5 h-5"></i>
                </div>

                <!-- JUDUL (FONT DIKECILKAN) -->
                <h3 class="text-base font-semibold text-gray-800 group-hover:text-[#6fb9df] transition-colors duration-300 line-clamp-2">
                    {{ $item->judul }}
                </h3>

                <!-- MAPEL BADGE (SPACING DIKECILKAN) -->
                <div class="inline-flex items-center gap-1 mt-2 bg-blue-50  text-blue-600 px-2 py-1 rounded-lg text-xs font-medium">
                    <i class="fa fa-book text-[11px]"></i>
                    <span>{{ $item->mapel->nama_mapel ?? '-' }}</span>
                </div>

                <!-- DESKRIPSI (FONT & SPACING DIKECILKAN) -->
                <p class="text-xs text-gray-500 mt-2 leading-relaxed line-clamp-2">
                    {!! $item->deskripsi !!}
                </p>

                <!-- FOOTER (SPACING DIKECILKAN) -->
                <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">

                    <!-- TANGGAL (UKURAN DIKECILKAN) -->
                    <div class="flex items-center gap-1 text-xs text-gray-400">
                        <i data-feather="calendar" class="w-3 h-3 text-[#6fb9df]"></i>
                        <span>{{ \Carbon\Carbon::parse($item->tanggal_upload)->format('d M Y') }}</span>
                    </div>

                    <!-- AKSI (TOMOL DIKECILKAN) -->
                    <div class="flex gap-1.5">

                        <!-- 👁️ PREVIEW -->
                        <a href="{{ route('siswa.materi.preview', $item->id_materi) }}"
                            target="_blank"
                            class="relative group/btn p-1.5 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all duration-300 flex items-center justify-center"
                            title="Preview">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>

                        <!-- ⬇️ DOWNLOAD -->
                        @if($item->file)
                        <a href="{{ route('siswa.materi.download', $item->id_materi) }}"
                            class="relative group/btn p-1.5 bg-green-50 text-green-600 rounded-lg hover:bg-green-600 hover:text-white transition-all duration-300 flex items-center justify-center"
                            title="Download">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                            </svg>
                        </a>
                        @endif

                        <!-- ⭐ SIMPAN -->
                        <button onclick="saveMateri({{ $item->id_materi }}, this)"
                            class="relative group/btn p-1.5 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-600 hover:text-white transition-all duration-300 flex items-center justify-center"
                            title="Simpan materi">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5v14l7-7 7 7V5z"/>
                            </svg>
                        </button>

                    </div>
                </div>
            </div>
        </div>

        @empty
        
        <!-- EMPTY STATE -->
        <div class="col-span-1 md:col-span-3">
            <div class="flex flex-col items-center justify-center py-12 px-4 bg-white rounded-xl shadow-sm">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                    <i data-feather="book-open" class="w-6 h-6 text-gray-400"></i>
                </div>
                <h3 class="text-base font-semibold text-gray-700 mb-1">Belum ada materi</h3>
                <p class="text-sm text-gray-400 text-center">Belum tersedia materi pembelajaran saat ini.</p>
            </div>
        </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    @if(method_exists($materi, 'links') && $materi->hasPages())
    <div class="mt-6">
        {{ $materi->links() }}
    </div>
    @endif

</div>

<script>
    function saveMateri(id, element) {
        // Toggle effect
        if (element.classList.contains('bg-yellow-50')) {
            element.classList.remove('bg-yellow-50', 'text-yellow-600');
            element.classList.add('bg-yellow-600', 'text-white');
            
            element.style.transform = 'scale(1.1)';
            setTimeout(() => {
                element.style.transform = 'scale(1)';
            }, 200);
            
            // Simpan ke backend (AJAX)
            fetch(`/siswa/materi/simpan/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).catch(err => console.log(err));
            
        } else {
            element.classList.remove('bg-yellow-600', 'text-white');
            element.classList.add('bg-yellow-50', 'text-yellow-600');
            
            element.style.transform = 'scale(1.1)';
            setTimeout(() => {
                element.style.transform = 'scale(1)';
            }, 200);
            
            // Hapus dari backend
            fetch(`/siswa/materi/hapus-simpan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).catch(err => console.log(err));
        }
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
    
    .group {
        transition: all 0.3s ease;
    }
    
    .group:hover {
        transform: translateY(-2px);
    }
    
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .pagination .page-link {
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        background: white;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        font-size: 0.875rem;
    }
    
    .pagination .active .page-link {
        background: #6fb9df;
        color: white;
        border-color: #6fb9df;
    }
</style>

@endsection