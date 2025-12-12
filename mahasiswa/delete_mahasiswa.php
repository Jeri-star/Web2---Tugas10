<?php
//buka jalur koneksi database
include '../koneksi.php';

//periska isi data variabel get dan pindahkan ke valiabel xnim
if (isset($_GET['nim'])) {
    $xnim = $_GET['nim'];
}
$queryHapus = "DELETE FROM tb_mahasiswa WHERE nim = '$xnim'";
$hasil = mysqli_query ($conn, $queryHapus);
if ($hasil) {
    // kalau berhasil , diarahkan kembali
    header('Location: mahasiswa.php');
    exit;
} else {
    // kalau gagal, tampilkan error
    die("Hapus Data Gagal: " . mysqli_error($conn));
}
?>