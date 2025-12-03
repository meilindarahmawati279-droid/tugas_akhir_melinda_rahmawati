<?php
include '../config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan tombol SIMPAN ditekan
if (!isset($_POST['simpan'])) {
    die("Akses tidak valid!");
}

$id_produk    = $_POST['id_produk'];
$id_pelanggan = $_POST['id_pelanggan'];
$jumlah       = $_POST['jumlah'];
$tanggal      = $_POST['tanggal'];

// Cek harga produk
$cek = mysqli_query($conn, "SELECT harga FROM produk_mebel WHERE id_produk='$id_produk'");
if (!$cek) {
    die("Error pada query produk: " . mysqli_error($conn));
}

$p = mysqli_fetch_assoc($cek);
if (!$p) {
    die("Produk tidak ditemukan!");
}

$total_harga = $jumlah * $p['harga'];

// Query insert
$query = "INSERT INTO penjualan 
(id_produk, id_pelanggan, tanggal, jumlah, total_harga)
VALUES (
    '$id_produk',
    '$id_pelanggan',
    '$tanggal',
    '$jumlah',
    '$total_harga'
)";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Data penjualan berhasil disimpan!');
            window.location='index.php';
          </script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>
