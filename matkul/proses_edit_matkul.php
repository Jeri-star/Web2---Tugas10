<?php
include '../koneksi.php';

$vkodeMatkul = $_POST['kodeMatkul'];
$vnamaMatkul = $_POST['namaMatkul'];
$vsks = $_POST['sks'];
$vnidn = $_POST['nidn'];

$queryUpdate = "UPDATE tb_matkul SET
namaMatkul = '$vnamaMatkul',
sks = '$vsks',
nidn = '$vnidn'
WHERE kodeMatkul = '$vkodeMatkul'";

$update = mysqli_query($conn, $queryUpdate);
if ($update) {
    header('Location: matkul.php?status=success');
} else {
    header('Location: matkul.php?status=error');
}