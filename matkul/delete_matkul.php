<?php
include '../koneksi.php';

if (isset($_GET['kodeMatkul'])) {
    $xkodeMatkul = $_GET['kodeMatkul'];
}
$queryHapus = "DELETE FROM tb_matkul WHERE kodeMatkul = '$xkodeMatkul'";
$hasil = mysqli_query ($conn, $queryHapus);
if ($hasil) {
    // kalau berhasil , diarahkan kembali
    header('Location: matkul.php');
    exit;
} else {
    // kalau gagal, tampilkan error
    die("Hapus Data Gagal: " . mysqli_error($conn));
}
?>