<?php
include "koneksi.php";

$id = $_GET['id_pelanggan'];
$data = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$tampil = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($koneksi, "UPDATE pelanggan SET nama_pelanggan='$nama', no_hp='$no_hp' WHERE id_pelanggan='$id'");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h3>Edit Data Pelanggan</h3>
    <form method="POST">
        <p>
            <label>Nama Pelanggan</label><br>
            <input type="text" name="nama_pelanggan" value="<?= $tampil['nama_pelanggan']; ?>" required>
        </p>
        <p>
            <label>No. HP</label><br>
            <input type="text" name="no_hp" value="<?= $tampil['no_hp']; ?>" required>
        </p>
        <button type="submit" name="update">Update</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>