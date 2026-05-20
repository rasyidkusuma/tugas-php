<?php

// Mengambil data dari form atau GET (untuk testing)
$nama = isset($_POST['nama']) ? $_POST['nama'] : (isset($_GET['nama']) ? $_GET['nama'] : '');
$harga = isset($_POST['harga']) ? $_POST['harga'] : (isset($_GET['harga']) ? $_GET['harga'] : '');
$deskripsi = isset($_POST['deskripsi']) ? $_POST['deskripsi'] : (isset($_GET['deskripsi']) ? $_GET['deskripsi'] : '');

// Data test untuk F5 run
if(empty($nama) && empty($harga) && empty($deskripsi)){
    $nama = "Laptop";
    $harga = "8000000";
    $deskripsi = "Laptop gaming powerful";
}

// Validasi data
if($nama == "" || $harga == "" || $deskripsi == ""){

    echo "Data tidak boleh kosong!";

}else{

    echo "<!DOCTYPE html>";
    echo "<html>";
    echo "<head><title>Hasil Proses</title></head>";
    echo "<body>";
    echo "<h2>Data Produk</h2>";
    echo "Nama Produk : " . htmlspecialchars($nama) . "<br>";
    echo "Harga Produk : Rp " . htmlspecialchars($harga) . "<br>";
    echo "Deskripsi : " . htmlspecialchars($deskripsi) . "<br>";
    echo "<a href='index.php'>Kembali</a>";
    echo "</body>";
    echo "</html>";

}
?>