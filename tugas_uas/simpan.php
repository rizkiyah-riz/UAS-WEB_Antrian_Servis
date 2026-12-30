<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] ==="POST"){
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST["nama_pelanggan"]);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST["no_hp"]);

    $query = "INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES ('$nama_pelanggan', '$no_hp')";
    $simpan =mysqli_query($koneksi, $query);

    if ($simpan) {
        header("location: index.php");
        exit;
    }else{
        echo"gagal menyimpan data: " . mysqli_errno($koneksi);
    }
}
?>