<?php
include '../koneksi.php';
$vnim = $_POST['nim'];
$vnama = $_POST['nama'];
$vprodi = $_POST['prodi'];
$vangkatan = $_POST['angkatan'];
$vemail = $_POST['email'];

$sql = "INSERT INTO tb_mahasiswa (nim, nama, prodi, angkatan, email) VALUES ('$vnim', '$vnama', '$vprodi', '$vangkatan', '$vemail')";
if (mysqli_affected_rows($conn) > 0) {
    header("location: mahasiswa.php");
    exit; 
} else {
    // Echo atau log buat debugging
    echo "Data gagal ditambahkan. Cek error: " . mysqli_error($conn);
}
?>
