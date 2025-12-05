<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h1><center>Data Barang</center></h1>
<a href="tambah.php" class="btn btn-success mb-3">Tambah Baru</a>

<table class="table table-bordered">
    <tr class="table-primary">
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM barang");
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><img src="upload/<?php echo $d['gambar']; ?>" width="60"></td>
        <td><?php echo $d['nama_barang']; ?></td>
        <td><?php echo $d['kategori']; ?></td>
        <td><?php echo $d['harga_jual']; ?></td>
        <td><?php echo $d['harga_beli']; ?></td>
        <td><?php echo $d['stok']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-primary">Edit</a>
            <a href="hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
