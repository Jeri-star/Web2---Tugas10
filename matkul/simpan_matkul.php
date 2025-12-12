<?php
include '../koneksi.php';

$vkodeMatkul = $_POST['kodeMatkul'];
$vnamaMatkul = $_POST['namaMatkul'];
$vsks = $_POST['sks'];
$vnidn = $_POST['nidn'];

$querySimpan = "INSERT INTO tb_matkul (kodeMatkul,namaMatkul,sks,nidn)
VALUES ('$vkodeMatkul', '$vnamaMatkul', '$vsks', '$vnidn')";

mysqli_query($conn, $querySimpan);

if (mysqli_affected_rows($conn) > 0) {
    header("location: matkul.php");
    exit; 
} else {
    // Echo atau log buat debugging
    echo "Data gagal ditambahkan. Cek error: " . mysqli_error($conn);
}
?>