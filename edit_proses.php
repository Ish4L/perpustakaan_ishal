<?php
// Koneksi data ke database agar masuk
include 'koneksi.php';

// Menangkap data yang dikirim dari form tambah data
$id             = $_POST['id'];
$judul          = $_POST['judul'];
$pengarang      = $_POST['pengarang'];
$penerbit       = $_POST['penerbit'];
$tahun_terbit   = $_POST['tahun_terbit'];

$query = "UPDATE tb_perpustakaan SET judul = '$judul', pengarang = '$pengarang', penerbit = '$penerbit', tahun_terbit = '$tahun_terbit'";
$query .= "WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
// Periksa query apakah ada error
if(!$result){
    die ("Query gagal dijalankan: ".mysqli_errno($koneksi)." - ".
    mysqli_error($koneksi));
    } else {
        // Tampil alert dan akan redirect ke halaman index.php
        echo "<script>alert('Data berhasil diubah.');window.
        location='index.php';</script>";
    }
?>