<?php
$koneksi = mysqli_connect("localhost","root","","toko");

if (!$koneksi) {
    echo "Koneksi gagal: " . mysqli_connect_error();
}
?>
