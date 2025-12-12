<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Tambah Data Dosen</h2>
    
    <a href="dosen.php" class="btn btn-secondary mb-3">Kembali ke Data Dosen</a>

    <div class="card p-4">
        <form action="simpan_dosen.php" method="post"> 
            
            <div class="mb-3">
                <label for="nidn" class="form-label">NIDN</label>
                <input type="text" name="nidn" id="nidn" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Dosen</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="prodi" class="form-label">Program Studi</label>
                <select name="prodi" id="prodi" class="form-select" required> 
                    <option value="" disabled selected>Pilih Program Studi</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="DKV">DKV</option>
                    <option value="Akuntansi">Akuntansi</option>
                    <option value="Hukum">Hukum</option>
                    <option value="Psikologi">Psikologi</option>
                    <option value="Teknik Sipil">Teknik Sipil</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Data Dosen</button>
            
        </form> 
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>