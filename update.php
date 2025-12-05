<?php
include 'koneksi.php';

$id = $_POST['id'];

// Jika gambar baru diupload
if ($_FILES['gambar']['name'] != "") {
    $nama_file = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "upload/" . $nama_file);

    $gambar = "gambar='$nama_file',";
} else {
    $gambar = "";
}

mysqli_query($koneksi, "UPDATE barang SET
    $gambar
    nama_barang='$_POST[nama_barang]',
    kategori='$_POST[kategori]',
    harga_jual='$_POST[harga_jual]',
    harga_beli='$_POST[harga_beli]',
    stok='$_POST[stok]'
WHERE id='$id'");

header("location:index.php");
?>
