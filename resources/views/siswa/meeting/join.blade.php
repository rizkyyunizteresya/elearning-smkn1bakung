@extends('layouts.siswa')

@section('title','Join Meeting')

@section('content')

<div class="h-[85vh] flex flex-col">

    <!-- 🔝 HEADER -->
    <div class="flex justify-between items-center mb-3">

        <div>
            <h2 class="text-lg font-semibold text-gray-800">
                {{ $meeting->judul }}
            </h2>
            <p class="text-xs text-gray-500">
                {{ $meeting->mapel->nama_mapel ?? '-' }} • {{ $meeting->kelas->nama_kelas ?? '-' }}
            </p>
        </div>

        <a href="{{ route('siswa.meeting.index') }}"
           class="text-sm bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded-lg">
            ⬅ Kembali
        </a>

    </div>

    <!-- 🎥 JITSI CONTAINER -->
    <div id="jitsi-container" class="flex-1 rounded-xl overflow-hidden shadow"></div>

</div>

@endsection


@push('scripts')

<script src="https://meet.jit.si/external_api.js"></script>

<script>
    const domain = "meet.jit.si";

    const options = {
        roomName: "{{ $meeting->room_name }}",

        width: "100%",
        height: "100%",

        parentNode: document.querySelector('#jitsi-container'),

        userInfo: {
            displayName: "{{ $displayName }}" // 🔥 nama siswa
        },

        configOverwrite: {
            startWithAudioMuted: false,
            startWithVideoMuted: false,
            prejoinPageEnabled: false // langsung masuk
        },

        interfaceConfigOverwrite: {
            SHOW_JITSI_WATERMARK: false,
            SHOW_BRAND_WATERMARK: false,
        }
    };

    const api = new JitsiMeetExternalAPI(domain, options);


    api.addEventListener('videoConferenceJoined', function() {

    fetch("{{ route('absensi.join') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            meeting_id: "{{ $meeting->id }}"
        })
    });

});


api.addEventListener('videoConferenceLeft', function() {

fetch("{{ route('absensi.leave') }}", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    body: JSON.stringify({
        meeting_id: "{{ $meeting->id }}"
    })
});

});


</script>

@endpush