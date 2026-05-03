@extends('layouts.guru')

@section('content')

<div class="container mt-3">

    <h4 class="fw-bold mb-3">
        Rekap Absensi Meeting- {{ $meeting->judul }}
    </h4>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Status</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Durasi</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($siswa as $i => $s)

                    @php
                        $a = $absensi[$s->id] ?? null;
                    @endphp

                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $s->nama }}</td>

                        {{-- STATUS --}}
                        <td>
                            @if($a)
                                @if($a->status == 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($a->status == 'terlambat')
                                    <span class="badge bg-warning text-dark">Terlambat</span>
                                @endif
                            @else
                                <span class="badge bg-danger">Tidak Hadir</span>
                            @endif
                        </td>

                        {{-- WAKTU --}}
                        <td>{{ $a->waktu_masuk ?? '-' }}</td>
                        <td>{{ $a->waktu_keluar ?? '-' }}</td>

                        {{-- DURASI --}}
                        <td>
                            {{ $a ? $a->durasi.' menit' : '-' }}
                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection