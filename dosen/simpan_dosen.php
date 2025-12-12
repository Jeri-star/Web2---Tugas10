<?php
// membuka jalur ke database
include '../koneksi.php';

//menampung nilai inputan POST
$vnidn = $_POST['nidn'];
$vnama = $_POST['nama'];
$vprodi = $_POST['prodi'];
$vemail = $_POST['email'];

$querySimpan = "INSERT INTO tb_dosen (nidn,nama,prodi,email)
VALUES ('$vnidn', '$vnama', '$vprodi', '$vemail')";

mysqli_query($conn, $querySimpan);

if (mysqli_affected_rows($conn) > 0) {
    header("location: dosen.php");
    exit; 
} else {
    // Echo atau log buat debugging
    echo "Data gagal ditambahkan. Cek error: " . mysqli_error($conn);
}
?>