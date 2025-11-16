<?php 
include 'koneksi.php'; // menghubungkan ke file koneksi database

$id = $_GET['id']; // ambil id dari URL
$sql = "SELECT * FROM alumni WHERE id = $id"; // query ambil data alumni sesuai id
$result = mysqli_query($conn, $sql); // eksekusi query
$row = mysqli_fetch_assoc($result); // ambil hasil query dalam bentuk array asosiatif
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Alumni</title> <!-- judul halaman -->
    <link rel="stylesheet" href="style.css"> <!-- panggil file CSS -->
</head>
<body>
    <div class="container">
        <h1>Edit Data Alumni</h1>
        
        <form method="POST" action=""> <!-- form untuk update data -->
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>"> <!-- simpan id -->
            
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?php echo $row['nama']; ?>" required> <!-- input nama -->
            </div>
            <div class="form-group">
                <label>NIK</label>
                <input type="text" name="nik" class="form-control" value="<?php echo $row['nik']; ?>" required> <!-- input NIK -->
            </div>
            <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" class="form-control" value="<?php echo $row['nisn']; ?>" required> <!-- input NISN -->
            </div>
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo $row['tempat_lahir']; ?>" required> <!-- input tempat lahir -->
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo $row['tanggal_lahir']; ?>" required> <!-- input tanggal lahir -->
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required><?php echo $row['alamat']; ?></textarea> <!-- input alamat -->
            </div>
            <div class="form-group">
                <label>Tahun Lulus</label>
                <input type="number" name="tahun_lulus" class="form-control" value="<?php echo $row['tahun_lulus']; ?>" required min="1990" max="2030"> <!-- input tahun lulus -->
            </div>
            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" class="form-control" value="<?php echo $row['jurusan']; ?>" required> <!-- input jurusan -->
            </div>
            
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-primary">Update</button> <!-- tombol update -->
                <a href="index.php" class="btn btn-warning">Kembali</a> <!-- tombol kembali -->
            </div>
        </form>
        
        <?php
        if (isset($_POST['submit'])) { // cek jika tombol submit ditekan
            $id = $_POST['id']; // ambil id dari form
            $nama = $_POST['nama']; // ambil nama dari form
            $nik = $_POST['nik']; // ambil nik dari form
            $nisn = $_POST['nisn']; // ambil nisn dari form
            $tempat_lahir = $_POST['tempat_lahir']; // ambil tempat lahir
            $tanggal_lahir = $_POST['tanggal_lahir']; // ambil tanggal lahir
            $alamat = $_POST['alamat']; // ambil alamat
            $tahun_lulus = $_POST['tahun_lulus']; // ambil tahun lulus
            $jurusan = $_POST['jurusan']; // ambil jurusan
            
            $sql = "UPDATE alumni SET  
                nama='$nama',  
                nik='$nik',  
                nisn='$nisn',  
                tempat_lahir='$tempat_lahir',  
                tanggal_lahir='$tanggal_lahir',  
                alamat='$alamat',  
                tahun_lulus='$tahun_lulus',  
                jurusan='$jurusan'  
                WHERE id=$id"; // query update data alumni
            
            if (mysqli_query($conn, $sql)) { // jika query berhasil
                echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>"; // tampilkan alert sukses dan redirect
            } else {
                echo "<script>alert('Gagal mengupdate data!');</script>"; // tampilkan alert gagal
            }
        }
        ?>
    </div>
</body>
</html>