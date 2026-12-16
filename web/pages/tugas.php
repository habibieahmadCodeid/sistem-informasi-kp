
<?php
$pageTitle = "Tugas";
$activeMenu = "tugas";

ob_start();
?>

<div class="container-fluid py-3">
    <h4>Halaman Tugas</h4>
    <p>Klik tombol di bawah untuk membuka fitur Tugas.</p>

    <a href="../tugas/index.html" class="btn btn-primary">
        Buka Tugas
    </a>
</div>

<?php
$pageContent = ob_get_clean();
include "../config/page-layout.php";
?>
