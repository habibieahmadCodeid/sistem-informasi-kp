
<?php
$pageTitle = "Bimbingan";
$activeMenu = "bimbingan";

ob_start();
?>

<div class="container-fluid py-3">
    <h4>Halaman Bimbingan</h4>
    <p>Klik tombol di bawah untuk membuka fitur Bimbingan.</p>

    <a href="../bimbingan/index.html" class="btn btn-primary">
        Buka Bimbingan
    </a>
</div>

<?php
$pageContent = ob_get_clean();
include "../config/page-layout.php";
?>
