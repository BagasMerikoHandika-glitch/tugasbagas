<?php 
include 'koneksi.php';

$nama_file = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];
move_uploaded_file($tmp, "upload/" . $nama_file);

mysqli_query($koneksi, "INSERT INTO barang VALUES(NULL,
    '$nama_file',
    '$_POST[nama_barang]',
    '$_POST[kategori]',
    '$_POST[harga_jual]',
    '$_POST[harga_beli]',
    '$_POST[stok]'
)");

header("location:index.php");
?>
