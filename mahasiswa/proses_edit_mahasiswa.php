<?php
include '../koneksi.php';

$vnim  = $_POST['nim'];
$vnama  = $_POST['nama'];
$vprodi = $_POST['prodi'];
$vangkatan = $_POST['angkatan'];
$vemail = $_POST['email'];
$queryUpdate = "UPDATE tb_mahasiswa SET
nama = '$vnama',
prodi = '$vprodi',
angkatan = '$vangkatan',
email = '$vemail'
WHERE nim = '$vnim'";

$update = mysqli_query($conn, $queryUpdate);
if ($update) {
    header('Location: mahasiswa.php?status=success');
} else {
    header('Location: mahasiswa.php?status=error');
}
mysqli_close($conn);
?>