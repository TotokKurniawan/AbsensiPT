@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil 🎉',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-4 shadow'
            }
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#FF3366'
        });
    </script>
@endif

@if (session('warning'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian ⚠️',
            text: "{{ session('warning') }}",
            confirmButtonColor: '#FFB800'
        });
    </script>
@endif

@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal ❌',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#FF3366'
        });
    </script>
@endif
