<?php include 'koneksi.php'; ?> // sambungkan ke database

<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title> <!-- judul halaman -->
    <link rel="stylesheet" href="style.css"> <!-- panggil file CSS -->
</head>
<body>
    <div class="container">
        <h1>Data Alumni</h1> <!-- heading utama -->

        <a href="tambah.php" class="btn btn-primary">Tambah Data</a> <!-- tombol tambah data -->

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th> <!-- kolom ID -->
                        <th>Nama</th> <!-- kolom Nama -->
                        <th>NIK</th> <!-- kolom NIK -->
                        <th>NISN</th> <!-- kolom NISN -->
                        <th>Tempat Lahir</th> <!-- kolom Tempat Lahir -->
                        <th>Tanggal Lahir</th> <!-- kolom Tanggal Lahir -->
                        <th>Alamat</th> <!-- kolom Alamat -->
                        <th>Tahun Lulus</th> <!-- kolom Tahun Lulus -->
                        <th>Jurusan</th> <!-- kolom Jurusan -->
                        <th>Aksi</th> <!-- kolom Aksi (edit/hapus) -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM alumni"; // query ambil semua data alumni
                    $result = mysqli_query($conn, $sql); // eksekusi query
                    
                    while ($row = mysqli_fetch_assoc($result)) { // loop tiap baris hasil query
                        echo "<tr>
                            <td>".$row['id']."</td> <!-- tampilkan ID -->
                            <td>".$row['nama']."</td> <!-- tampilkan Nama -->
                            <td>".$row['nik']."</td> <!-- tampilkan NIK -->
                            <td>".$row['nisn']."</td> <!-- tampilkan NISN -->
                            <td>".$row['tempat_lahir']."</td> <!-- tampilkan Tempat Lahir -->
                            <td>".$row['tanggal_lahir']."</td> <!-- tampilkan Tanggal Lahir -->
                            <td>".substr($row['alamat'], 0, 30)."...</td> <!-- tampilkan Alamat (dipotong 30 karakter) -->
                            <td>".$row['tahun_lulus']."</td> <!-- tampilkan Tahun Lulus -->
                            <td>".$row['jurusan']."</td> <!-- tampilkan Jurusan -->
                            <td>
                                <a href='edit.php?id=".$row['id']."' class='btn btn-warning'>Edit</a> <!-- tombol edit -->
                                <a href='hapus.php?id=".$row['id']."' class='btn btn-danger' onclick='return confirm(\"Yakin?\")'>Hapus</a> <!-- tombol hapus dengan konfirmasi -->
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>