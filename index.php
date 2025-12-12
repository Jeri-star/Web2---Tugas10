<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 10-11</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <div class="container mt-5"> 

        <header class="text-center mb-4">
            <h1 class="display-6 fw-bold">Tugas 10 dan 11</h1>
            <p class="lead text-muted">Data Tabel</p>
            <hr>
        </header>

        <div>
            <h3>Pilih View Data:</h3>
            
            <div class="list-group">
                
                <a href="mahasiswa/mahasiswa.php" class="list-group-item list-group-item-action list-group-item-primary">
                    Lihat Data Mahasiswa
                </a>
                
                <a href="dosen/dosen.php" class="list-group-item list-group-item-action list-group-item-success">
                    Lihat Data Dosen
                </a>
                
                <a href="matkul/matkul.php" class="list-group-item list-group-item-action list-group-item-info">
                    Lihat Data Mata Kuliah
                </a>
                
                <a href="nilai/nilai.php" class="list-group-item list-group-item-action list-group-item-danger">
                    Lihat Data Nilai Mahasiswa
            </div>
        </div>
    </div>
</body>
</html>