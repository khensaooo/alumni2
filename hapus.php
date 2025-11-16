<?php
include 'koneksi.php'; // menghubungkan ke file koneksi database

$id = $_GET['id']; // ambil id dari URL
$sql = "DELETE FROM alumni WHERE id = $id"; // query hapus data alumni sesuai id

if (mysqli_query($conn, $sql)) { // eksekusi query, cek apakah berhasil
    header("Location: index.php"); // kalau berhasil, redirect ke halaman index
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn); // kalau gagal, tampilkan pesan error
}
?>