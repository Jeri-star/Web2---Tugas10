<?php
include '../koneksi.php';
$sql = "SELECT * FROM tb_dosen";
$query = mysqli_query($conn, $sql);
if (!$query) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Data Dosen</h2>
    <a href="../index.php" class="btn btn-secondary mb-3">Kembali ke Menu Utama</a>
    <a href="tambah_dosen.php" class="btn btn-secondary mb-3">Tambah Dosen</a>
    
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-primary">
            <tr>
                <th>NIDN</th>
                <th>Nama Dosen</th>
                <th>Program Studi</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_array($query)) : ?>
                <tr>
                    <td><?php echo $row['nidn']; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['prodi']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td style="text-align: center;">
                        <a href="edit_dosen.php?nidn=<?= $row['nidn']; ?>" class="btn btn-primary btn-sm me-2">Ubah</a>
                        <a href="delete_dosen.php?nidn=<?= $row['nidn']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data dosen <?php echo $row['nama']; ?>? Penghapusan ini dapat merusak relasi Mata Kuliah atau Nilai.');">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>        
        </tbody>
    </table>
<?php
mysqli_free_result($query);
mysqli_close($conn);
?>  
</body>
</html>