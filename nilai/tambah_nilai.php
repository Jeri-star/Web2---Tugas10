<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Tambah Data Nilai Baru</h2>
    
    <a href="nilai.php" class="btn btn-secondary mb-3">Kembali ke Data Nilai</a>

    <div class="card p-4">
        <form action="simpan_nilai.php" method="post"> 
            
            <div class="mb-3">
                <label for="id_nilai" class="form-label">ID Nilai</label>
                <input type="text" name="id_nilai" id="id_nilai" class="form-control" placeholder="ID Nilai (jika manual)">
            </div> 
            
            <div class="mb-3">
                <label for="nilai" class="form-label">Nilai Angka (0-100)</label>
                <input type="number" name="nilai" id="nilai" class="form-control" min="0" max="100" required>
            </div>

            <div class="mb-3">
                <label for="nilaiHuruf" class="form-label">Nilai Huruf</label>
                <select name="nilaiHuruf" id="nilaiHuruf" class="form-select" required>
                    <option value="" disabled selected>Pilih Nilai Huruf</option>
                    <option value="A">A</option>
                    <option value="B+">B+</option>
                    <option value="B">B</option>
                    <option value="C+">C+</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                </select>
            </div>           
            
            <hr>
            <h5 class="mb-3">Data Relasi (Foreign Key)</h5>
            
            <div class="mb-3">
                <label for="kodeMatkul" class="form-label">Kode Mata Kuliah</label>
                <input type="text" name="kodeMatkul" id="kodeMatkul" class="form-control" placeholder="Cth: MAT101" required>
            </div>
            
            <div class="mb-3">
                <label for="nim" class="form-label">NIM Mahasiswa</label>
                <input type="text" name="nim" id="nim" class="form-control" placeholder="NIM" required>
            </div>
            
            <div class="mb-3">
                <label for="nidn" class="form-label">NIDN Dosen</label>
                <input type="text" name="nidn" id="nidn" class="form-control" placeholder="NIDN" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Data Nilai</button>
            
        </form> 
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>