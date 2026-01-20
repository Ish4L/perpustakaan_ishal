<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Edit</title>
</head>
<body>
    <h1>Halaman Edit Data</h1>
    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>
    <?php
    include 'koneksi.php';

    $id = $_GET['id'];
    $data = mysqli_query ($koneksi, "SELECT * FROM tb_perpustakaan WHERE id='$id'");
    while($d = mysqli_fetch_array($data)){
    ?>
        <form method="POST" action="edit_proses.php">
        <table>
            <tr>
                <td>Judul</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <input type="text" name="judul" value="<?php echo $d['judul']; ?>">
                </td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td><input type="text" name="pengarang" value="<?php echo $d['pengarang']; ?>"></td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td><input type="text" name="penerbit" value="<?php echo $d['penerbit']; ?>"></td>
            </tr>
            <tr>
                <td>Tahun Terbit</td>
                <td><input type="text" name="tahun_terbit" value="<?php echo $d['tahun_terbit']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="EDIT"></td>
            </tr>
        </table>
        </form>
    <?php
    }
    ?>
</body>
</html>