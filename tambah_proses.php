<?php
// Koneksi data ke database agar masuk
include 'koneksi.php';

// Menangkap data yang dikirim dari form tambah data
$judul          = $_POST['judul'];
$pengarang      = $_POST['pengarang'];
$penerbit       = $_POST['penerbit'];
$tahun_terbit   = $_POST['tahun_terbit'];

$query = "INSERT INTO tb_perpustakaan (judul, pengarang, penerbit, tahun_terbit) VALUES ('$judul', '$pengarang', '$penerbit', '$tahun_terbit')";
$result = mysqli_query($koneksi, $query);
// Periksa query apakah ada error
if(!$result){
    die ("Query gagal dijalankan: ".mysqli_errno($koneksi)." - ".
    mysqli_error($koneksi));
    } else {
        // Tampil alert dan akan redirect ke halaman index.php
        echo "<script>alert('Data berhasil ditambah.');window.
        location='index.php';</script>";
    }
?>