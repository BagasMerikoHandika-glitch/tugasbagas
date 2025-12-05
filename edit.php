<?php include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>Edit Barang</h3>

<form method="POST" action="update.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

    <img src="upload/<?php echo $d['gambar']; ?>" width="80"><br>
    <label>Ganti Gambar</label>
    <input type="file" name="gambar" class="form-control">

    <label>Nama Barang</label>
    <input type="text" name="nama_barang" class="form-control" value="<?php echo $d['nama_barang']; ?>">

    <label>Kategori</label>
    <input type="text" name="kategori" class="form-control" value="<?php echo $d['kategori']; ?>">

    <label>Harga Jual</label>
    <input type="number" name="harga_jual" class="form-control" value="<?php echo $d['harga_jual']; ?>">

    <label>Harga Beli</label>
    <input type="number" name="harga_beli" class="form-control" value="<?php echo $d['harga_beli']; ?>">

    <label>Stok</label>
    <input type="number" name="stok" class="form-control" value="<?php echo $d['stok']; ?>">

    <button class="btn btn-primary mt-3" type="submit">Update</button>
</form>

</body>
</html>
