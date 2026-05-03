@extends('layouts.siswa')

@section('title','Detail Jawaban')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- 🔥 HEADER -->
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

    <!-- 📦 LIST SOAL -->
    <div class="space-y-6">

        @foreach($jawaban->detail as $d)

        <div class="bg-white shadow rounded-xl p-5 mb-5 border-l-4 border-blue-400">

            <!-- NOMOR SOAL -->
            <h4 class="font-semibold text-gray-800 mb-4">
                Soal {{ $loop->iteration }}
            </h4>

            <!-- PERTANYAAN -->
            <div class="prose max-w-none text-gray-700">
                {!! $d->soal->pertanyaan !!}
            </div>

            <!-- ===================== -->
            <!-- 🔘 PILIHAN GANDA -->
            <!-- ===================== -->
            @if($d->soal->tipe_soal == 'pg')

            <div class="mt-5 space-y-3">

                @foreach($d->soal->pilihanJawaban as $p)

                <div class="flex items-center gap-3 p-3 border rounded-lg
                    {{ $p->id == $d->jawaban_siswa ? 'bg-blue-50 border-blue-400' : '' }}">

                    <!-- RADIO (DISABLED) -->
                    <input type="radio"
                        disabled
                        {{ $p->id == $d->jawaban_siswa ? 'checked' : '' }}
                        class="text-blue-500">

                    <!-- JAWABAN -->
                    <span class="text-gray-700">
                        {{ $p->jawaban }}
                    </span>

                    <!-- LABEL -->
                    @if($p->id == $d->jawaban_siswa)
                        <span class="text-blue-600 text-xs ml-auto">
                            Jawaban Kamu
                        </span>
                    @endif

                </div>

                @endforeach

            </div>

            @else

            <!-- ===================== -->
            <!-- ✍️ ESSAY -->
            <!-- ===================== -->
            <div class="mt-5">

                <div class="text-sm text-gray-500 mb-2">
                    Jawaban Kamu:
                </div>

                <div class="border rounded-lg p-4 bg-gray-50 prose max-w-none">
                    {!! $d->jawaban_siswa !!}
                </div>

            </div>

            @endif

        </div>

        @endforeach

    </div>
    

<!-- 🔙 BUTTON KEMBALI -->
<div class="flex justify-start mt-6">
    <a href="{{ route('siswa.tugas.index') }}"
       class="flex items-center gap-2 bg-gray-200 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">
        
        <i data-feather="arrow-left" class="w-4 h-4"></i>
        Kembali 

    </a>
</div>

</div> {{-- penutup container --}}
@endsection
