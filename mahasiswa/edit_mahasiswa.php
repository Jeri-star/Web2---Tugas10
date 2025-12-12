<?php
include '../koneksi.php';
// Pastikan NIM ada, kalau nggak ada, usir
if (!isset($_GET['nim'])) {
    header('Location: mahasiswa.php');
    exit;
}
// Ambil NIM dari URL
$xnim = $_GET['nim'];

// Ambil data mahasiswa
$data = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE nim='$xnim'");

// Ambil hasil query
$mhs = mysqli_fetch_array($data);

// Cek apakah data ditemukan
if (!$mhs) {
    die("Data mahasiswa dengan NIM $xnim tidak ditemukan.");
}
// Tutup koneksi setelah ambil data (opsional, tapi bagus)
mysqli_free_result($data);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Edit Data Mahasiswa</h2>
    <a href="mahasiswa.php" class="btn btn-secondary mb-3">Kembali ke Data Mahasiswa</a>

    <div class="card p-4">
            <form action="proses_edit_mahasiswa.php" method="post">

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" name="nim" id="nim" class="form-control" value="<?= htmlspecialchars($mhs['nim']); ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama" id="nama" class="form-control" value="<?= htmlspecialchars($mhs['nama']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="prodi" class="form-label">Program Studi</label>
                <select name="prodi" id="prodi" class="form-select" required>
                    <?php
                    $prodi_list = [
                        "Teknik Informatika", "Sistem Informasi", "DKV", 
                        "Akutansi", "Hukum", "Psikologi", "Teknik Sipil"
                    ];
                    $selected_prodi = $mhs['prodi'];

                    foreach ($prodi_list as $p) {
                        // Tentukan apakah option ini adalah yang terpilih
                        $selected = ($p == $selected_prodi) ? 'selected' : '';
                        echo "<option value=\"$p\" $selected>$p</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="angkatan" class="form-label">Angkatan</label>
                <input type="text" name="angkatan" id="angkatan" class="form-control" value="<?= htmlspecialchars($mhs['angkatan']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($mhs['email']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>