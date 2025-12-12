<?php
// Tiga baris wajib 
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Buka jalur koneksi database
include '../koneksi.php';

// Pastikan ID Nilai ada, kalau nggak ada, usir
if (!isset($_GET['id_nilai'])) {
    header('Location: nilai.php');
    exit;
}

// Ambil ID Nilai dari URL
$xid_nilai = $_GET['id_nilai']; // Perhatian: Nilai ini tidak disanitasi sebelum dipakai!

$query = mysqli_query($conn, "SELECT * FROM tb_nilai WHERE id_nilai='$xid_nilai'");

// Ambil hasil query 
$nilai = mysqli_fetch_array($query); // Ganti $mhs/$data jadi $nilai

// Cek apakah data ditemukan
if (!$nilai) {
    die("Data Nilai dengan ID $xid_nilai tidak ditemukan.");
}

// Tutup koneksi setelah ambil data (opsional, tapi bagus)
mysqli_free_result($query);
mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Edit Data Nilai</h2>
    <a href="nilai.php" class="btn btn-secondary mb-3">Kembali ke Data Nilai</a>

    <div class="card p-4">
        <form action="proses_edit_nilai.php" method="post"> 
            
            <div class="mb-3">
                <label for="id_nilai" class="form-label">ID Nilai</label>
                <input 
                    type="text" 
                    name="id_nilai" 
                    id="id_nilai" 
                    class="form-control" 
                    value="<?= htmlspecialchars($nilai['id_nilai']); ?>" 
                    readonly>
                </div>

            <div class="mb-3">
                <label for="nilai_angka" class="form-label">Nilai Angka (0-100)</label>
                <input 
                    type="number" 
                    step="0.01" 
                    name="nilai_angka" 
                    id="nilai_angka" 
                    class="form-control" 
                    value="<?= htmlspecialchars($nilai['nilai']); ?>" 
                    required min="0" max="100">
            </div>

            <div class="mb-3">
                <label for="nilaiHuruf" class="form-label">Nilai Huruf</label>
                <select name="nilaiHuruf" id="nilaiHuruf" class="form-select" required>
                    <?php
                    // List opsi nilai huruf yang valid (bisa lu ganti kalau standar kampus beda)
                    $nilai_huruf_list = ["A", "B+", "B", "C+", "C", "D", "E"];
                    $selected_huruf = $nilai['nilaiHuruf'];

                    foreach ($nilai_huruf_list as $nh) {
                        $selected = ($nh == $selected_huruf) ? 'selected' : '';
                        echo "<option value=\"$nh\" $selected>$nh</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="kodeMatkul" class="form-label">Kode Mata Kuliah</label>
                <input 
                    type="text" 
                    name="kodeMatkul" 
                    id="kodeMatkul" 
                    class="form-control" 
                    value="<?= htmlspecialchars($nilai['kodeMatkul']); ?>" 
                    required>
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM Mahasiswa</label>
                <input 
                    type="text" 
                    name="nim" 
                    id="nim" 
                    class="form-control" 
                    value="<?= htmlspecialchars($nilai['nim']); ?>" 
                    required>
            </div>

            <div class="mb-3">
                <label for="nidn" class="form-label">NIDN Dosen Pengampu</label>
                <input 
                    type="text" 
                    name="nidn" 
                    id="nidn" 
                    class="form-control" 
                    value="<?= htmlspecialchars($nilai['nidn']); ?>" 
                    required>
            </div>

            <<button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>