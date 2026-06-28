<!-- Sweet Alert Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: {!! json_encode(session('success')) !!},
                showConfirmButton: false,
                timer: 3000,
                customClass: {
                    popup: 'rounded-3',
                }
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan!',
                text: {!! json_encode(session('error')) !!},
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-3',
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: {!! json_encode(session('warning')) !!},
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-3',
                    confirmButton: 'btn btn-warning'
                },
                buttonsStyling: false
            });
        @endif

        @if (session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: {!! json_encode(session('info')) !!},
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-3',
                    confirmButton: 'btn btn-info'
                },
                buttonsStyling: false
            });
        @endif
    });

    // Global confirmation function
    window.confirmDelete = function(formId, message) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: message || "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-3',
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
        return false;
    }
</script>
