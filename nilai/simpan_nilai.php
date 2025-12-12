<?php
// membuka jalur ke database
include '../koneksi.php';

// menampung nilai inputan POST
$vid_nilai    = $_POST['id_nilai'];
$vnilai       = $_POST['nilai'];
$vnilaiHuruf  = $_POST['nilaiHuruf'];
$vkodeMatkul  = $_POST['kodeMatkul'];
$vnim         = $_POST['nim'];
$vnidn        = $_POST['nidn'];

$querySimpan = "INSERT INTO tb_nilai 
    (id_nilai, nilai, nilaiHuruf, kodeMatkul, nim, nidn)
    VALUES ('$vid_nilai', '$vnilai', '$vnilaiHuruf', '$vkodeMatkul', '$vnim', '$vnidn')";

mysqli_query($conn, $querySimpan);

if (mysqli_affected_rows($conn) > 0) {
    // Kalau berhasil, diarahkan kembali
    header("location: nilai.php");
    exit; 
} else {
    // Kalau gagal, tampilkan error
    echo "Data gagal ditambahkan. Cek error: " . mysqli_error($conn);
}
?>