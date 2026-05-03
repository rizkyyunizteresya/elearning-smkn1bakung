@extends('layouts.guru')

@section('content')

<div class="container-fluid p-0">

    {{-- HEADER --}}
    <div class="p-3 bg-white shadow-sm d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">
            {{ $meeting->judul }}
        </h5>

        <a href="{{ route('guru.meeting.index') }}" class="btn btn-sm btn-secondary">
            Kembali
        </a>
    </div>

    {{-- JITSI CONTAINER --}}
    <div id="jitsi-container" style="height: 90vh;"></div>

</div>

{{-- SCRIPT JITSI --}}
<script src="https://meet.jit.si/external_api.js"></script>

<script>
    const domain = "meet.jit.si";

    const options = {
        roomName: "{{ $meeting->room_name }}",

        width: "100%",
        height: "100%",

        parentNode: document.querySelector('#jitsi-container'),

        userInfo: {
            displayName: "{{ $displayName }}"
        },

        configOverwrite: {
            startWithAudioMuted: false,
            startWithVideoMuted: false,

            // 🔥 langsung masuk tanpa halaman awal
            prejoinPageEnabled: false
        },

        interfaceConfigOverwrite: {
            SHOW_JITSI_WATERMARK: false,
        }
    };

    const api = new JitsiMeetExternalAPI(domain, options);
</script>

@endsection