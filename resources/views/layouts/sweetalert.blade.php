{{-- resources/views/layouts/sweetalert.blade.php --}}
{{-- Otomatis muncul jika Controller mengirim session flash --}}

<script>
    document.addEventListener('DOMContentLoaded', function () 
    {
    
        @if(session('swal_success'))
        Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (t) => {
                t.onmouseenter = Swal.stopTimer;
                t.onmouseleave = Swal.resumeTimer;
            }
        }).fire({
            icon: 'success',
            title: '{{ session("swal_success") }}'
        });
        @endif
    
        @if(session('swal_error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session("swal_error") }}',
            confirmButtonText: 'Oke',
            confirmButtonColor: '#A32D2D',
        });
        @endif
    
        @if(session('swal_warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian!',
            text: '{{ session("swal_warning") }}',
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#854F0B',
        });
        @endif
    
        @if(session('swal_info'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: '{{ session("swal_info") }}',
            confirmButtonText: 'Oke',
            confirmButtonColor: '#185FA5',
        });
        @endif
    
        {{-- ✅ Tampilkan error validasi Laravel sebagai popup --}}
        @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Form Tidak Valid!',
            html: '<ul style="text-align:left;padding-left:1rem">' +
                @foreach($errors->all() as $error)
                '<li>{{ $error }}</li>' +
                @endforeach
            '</ul>',
            confirmButtonText: 'Oke, Perbaiki',
            confirmButtonColor: '#A32D2D',
        });
        @endif







});
    </script>