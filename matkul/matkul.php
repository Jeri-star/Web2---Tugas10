<?php
include '../koneksi.php';

$sql = "SELECT * FROM tb_matkul";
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
    <title>Data Matkul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Data Matka Kuliah</h2>
    <a href="../index.php" class="btn btn-secondary mb-3">Kembali ke Menu Utama</a>
    <a href="tambah_matkul.php" class="btn btn-secondary mb-3">Tambah Matkul</a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-primary">
            <tr>
                <th>Kode Matkul</th>
                <th>Nama Matkul</th>
                <th>SKS</th>
                <th>NIDN</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) : 
            ?>
                <tr>
                    <td><?php echo $row['kodeMatkul']; ?></td>
                    <td><?php echo $row['namaMatkul']; ?></td>
                    <td><?php echo $row['sks']; ?></td>
                    <td><?php echo $row['nidn']; ?></td>
                    <td style="text-align: center;">
                        <a href="edit_matkul.php?kodeMatkul=<?php echo $row['kodeMatkul']; ?>" class="btn btn-primary btn-sm me-2">Edit</a>                              
                        <a href="delete_matkul.php?kodeMatkul=<?php echo $row['kodeMatkul']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus mata kuliah ini? Data nilai yang terkait mungkin ikut terhapus!');">Hapus</a>
                    </td> 
                </tr>
            <?php 
                endwhile; 
            } else {
                echo '<tr><td colspan="4" class="text-center">Data Matkul Kosong.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>
<?php
mysqli_free_result($query);
mysqli_close($conn);
?>
</body>
</html>