<?php
// File test - jalankan dengan: php test.php atau F5

echo "=== TEST PROSES PRODUK ===\n\n";

// Simulasi data POST
$_POST['nama'] = "Laptop Gaming";
$_POST['harga'] = "12000000";
$_POST['deskripsi'] = "Laptop dengan spesifikasi tinggi untuk gaming";

// Include proses.php
include 'proses.php';
?>
