<?php
$conn = mysqli_connect("localhost", "root", "", "alumni2"); // membuat koneksi ke database (host=localhost, user=root, tanpa password, database=alumni2)

if (!$conn) { // cek apakah koneksi gagal
    die("Koneksi gagal: " . mysqli_connect_error()); // jika gagal, hentikan program dan tampilkan pesan error
}
?>