<?php
    include 'koneksi.php';
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
</head>
<body>
    <h1>Halaman Utama</h1>
    <br>
    <a href="tambah.php">+Tambah Data</a>
    <table border="1">
        <tr>
            <th>No.</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Aksi</th>
        </tr>
        <?php
            $no = 1;
            $tb_perpustakaan = mysqli_query($koneksi, "SELECT * FROM tb_perpustakaan ORDER BY id DESC");
            if(mysqli_num_rows($tb_perpustakaan) > 0){
            while($row = mysqli_fetch_array($tb_perpustakaan)){
        ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $row['judul'] ?></td>
            <td><?php echo $row['pengarang'] ?></td>
            <td><?php echo $row['penerbit'] ?></td>
            <td><?php echo $row['tahun_terbit'] ?></td>
            <td>
            <a href="edit.php?id=<?php echo $row['id'] ?>">Edit</a> || <a href="hapus.php?id=<?php echo $row['id'] ?>"
            onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php }}else{ ?>
            <tr>
                <td colspan="5">Tidak ada data</td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>