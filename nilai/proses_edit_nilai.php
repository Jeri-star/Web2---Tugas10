<?php
include '../koneksi.php';

$vid_nilai   = $_POST['id_nilai'];
$vnilai      = $_POST['nilai'];
$vnilaiHuruf = $_POST['nilaiHuruf'];
$vkodeMatkul = $_POST['kodeMatkul'];
$vnim        = $_POST['nim'];
$vnidn       = $_POST['nidn'];

$queryUpdate = "UPDATE tb_nilai SET
nilai = '$vnilai',
nilaiHuruf = '$vnilaiHuruf',
kodeMatkul = '$vkodeMatkul',
nim = '$vnim',
nidn = '$vnidn'
WHERE id_nilai = '$vid_nilai'";

mysqli_query($conn, $queryUpdate);

header("location:nilai.php");
?>