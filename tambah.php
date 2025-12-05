<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>Tambah Barang</h3>
<form method="POST" action="simpan.php" enctype="multipart/form-data">

    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control" required>

    <label>Nama Barang</label>
    <input type="text" name="nama_barang" class="form-control" required>

    <label>Kategori</label>
    <input type="text" name="kategori" class="form-control" required>

    <label>Harga Jual</label>
    <input type="number" name="harga_jual" class="form-control" required>

    <label>Harga Beli</label>
    <input type="number" name="harga_beli" class="form-control" required>

    <label>Stok</label>
    <input type="number" name="stok" class="form-control" required>

    <button class="btn btn-success mt-3" type="submit">Simpan</button>
</form>

</body>
</html>
