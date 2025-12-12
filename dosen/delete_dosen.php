<?php
//buka jalur koneksi database
include '../koneksi.php';

//periska isi data variabel get dan pindahkan ke valiabel xnim
if (isset($_GET['nidn'])) {
    $xnidn = $_GET['nidn'];
}
$queryHapus = "DELETE FROM tb_dosen WHERE nidn = '$xnidn'";
$hasil = mysqli_query ($conn, $queryHapus);
if ($hasil) {
    // kalau berhasil , diarahkan kembali
    header('Location: dosen.php');
    exit;
} else {
    // kalau gagal, tampilkan error
    die("Hapus Data Gagal: " . mysqli_error($conn));
}
?>