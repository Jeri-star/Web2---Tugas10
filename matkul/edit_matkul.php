<?php
// buka jalur koneksi database
include '../koneksi.php';

//Pastikan kodeMatkul ada
if (!isset($_GET['kodeMatkul'])) {
header('Location: matkul.php');
exit;
}

$kodeMatkul = $_GET['kodeMatkul'];
$query = "SELECT * FROM tb_matkul WHERE kodeMatkul = '$kodeMatkul'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header('Location: matkul.php');
    exit;
}
$matkul = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Edit Data Mata Kuliah</h2>
    <a href="matkul.php" class="btn btn-secondary mb-3">Kembali ke Data Matkul</a>

    <div class="card p-4">
        <form action="proses_edit_matkul.php" method="post">
        
        <div class="mb-3">
            <label for="kodeMatkul" class="form-label">Kode Matkul</label>
            <input type="text" name="kodeMatkul" id="kodeMatkul" class="form-control" value="<?= htmlspecialchars($matkul['kodeMatkul']); ?>" readonly>
        </div>
            <div class="mb-3">
                <label for="namaMatkul" class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="namaMatkul" id="namaMatkul" class="form-control" value="<?= htmlspecialchars($matkul['namaMatkul']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="sks" class="form-label">SKS</label>
                <input type="number" name="sks" id="sks" class="form-control" value="<?= htmlspecialchars($matkul['sks']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="nidn" class="form-label">NIDN Dosen Pengampu</label>
                <input type="text" name="nidn" id="nidn" class="form-control" value="<?= htmlspecialchars($matkul['nidn']); ?>" required>
            </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

<?php
mysqli_close($conn);
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>