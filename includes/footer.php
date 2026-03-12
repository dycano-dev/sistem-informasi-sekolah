</div> <!-- end main component -->
</div> <!-- end wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Custom JS -->
<script src="<?= asset('js/script.js') ?>"></script>

<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Yakin ingin keluar?',
            text: "Sesi Anda akan diakhiri.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= url("auth/logout.php") ?>';
            }
        })
    }
</script>

<?php
// Show flash messages if exist
if (isset($_SESSION['flash_message'])) {
    $msg = $_SESSION['flash_message'];
    $icon = isset($_SESSION['flash_type']) ? $_SESSION['flash_type'] : 'success';
    echo "<script>
        Swal.fire({
            icon: '{$icon}',
            title: 'Informasi',
            text: '{$msg}',
            timer: 3000,
            showConfirmButton: false
        });
    </script>";
    unset($_SESSION['flash_message']);
    unset($_SESSION['flash_type']);
}
?>

</body>

</html>