<?php
// Buka jalur koneksi database
include '../koneksi.php';

// Cek dan Ambil ID Nilai dari variabel GET
if (isset($_GET['id_nilai'])) {
    $xid_nilai = $_GET['id_nilai'];
} else {
    // Kalau nggak ada ID Nilai, balikin aja
    header('Location: nilai.php');
    exit;
}

$queryHapus = "DELETE FROM tb_nilai WHERE id_nilai = '$xid_nilai'";

$hasil = mysqli_query($conn, $queryHapus);

if ($hasil) {
    // Kalau berhasil, diarahkan kembali
    header('Location: nilai.php');
    exit;
} else {
    // Kalau gagal, tampilkan error
    die("Hapus Data Nilai Gagal: " . mysqli_error($conn));
}
?>