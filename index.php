<!DOCTYPE html>
<html>
<head>
    <title>Form Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Produk</h2>

    <form action="proses.php" method="POST">

        <label>Nama Produk</label>
        <input type="text" name="nama">

        <label>Harga Produk</label>
        <input type="number" name="harga">

        <label>Deskripsi Produk</label>
        <textarea name="deskripsi"></textarea>

        <button type="submit">Simpan</button>

    </form>
</div>

</body>
</html>