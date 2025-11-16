<?php include 'koneksi.php'; ?> // sambungkan ke database

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alumni</title> <!-- judul halaman -->
    <link rel="stylesheet" href="style.css"> <!-- panggil file CSS -->
</head>
<body>
    <div class="container">
        <h1>Tambah Data Alumni</h1> <!-- heading utama -->

        <form method="POST" action=""> <!-- form input data alumni -->
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required> <!-- input nama -->
            </div>
            <div class="form-group">
                <label>NIK</label>
                <input type="text" name="nik" class="form-control" required> <!-- input NIK -->
            </div>
            <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" class="form-control" required> <!-- input NISN -->
            </div>
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" required> <!-- input tempat lahir -->
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required> <!-- input tanggal lahir -->
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea> <!-- input alamat -->
            </div>
            <div class="form-group">
                <label>Tahun Lulus</label>
                <input type="number" name="tahun_lulus" class="form-control" required min="1990" max="2030"> <!-- input tahun lulus -->
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" class="form-control" required> <!-- input jurusan -->
            </div>
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button> <!-- tombol simpan -->
                <a href="index.php" class="btn btn-warning">Kembali</a> <!-- tombol kembali -->
            </div>
        </form>

        <?php
        if (isset($_POST['submit'])) { // cek jika tombol submit ditekan
            $nama = $_POST['nama']; // ambil data nama
            $nik = $_POST['nik']; // ambil data NIK
            $nisn = $_POST['nisn']; // ambil data NISN
            $tempat_lahir = $_POST['tempat_lahir']; // ambil data tempat lahir
            $tanggal_lahir = $_POST['tanggal_lahir']; // ambil data tanggal lahir
            $alamat = $_POST['alamat']; // ambil data alamat
            $tahun_lulus = $_POST['tahun_lulus']; // ambil data tahun lulus
            $jurusan = $_POST['jurusan']; // ambil data jurusan

            $sql = "INSERT INTO alumni (nama, nik, nisn, tempat_lahir, tanggal_lahir, alamat, tahun_lulus, jurusan)  
                    VALUES ('$nama', '$nik', '$nisn', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$tahun_lulus', '$jurusan')"; 
            // query untuk menambahkan data baru ke tabel alumni

            if (mysqli_query($conn, $sql)) { // jika query berhasil
                echo "<script>alert('Data berhasil disimpan!'); window.location='index.php';</script>"; // tampilkan alert sukses dan redirect
            } else {
                echo "<script>alert('Gagal menyimpan data!');</script>"; // tampilkan alert gagal
            }
        }
        ?>
    </div>
</body>
</html>