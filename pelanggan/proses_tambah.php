<?php
include '../config.php';

// Pastikan semua data ada
if (
    !isset($_POST['id_produk']) ||
    !isset($_POST['id_pelanggan']) ||
    !isset($_POST['jumlah']) ||
    !isset($_POST['tanggal'])
) {
    die("Data tidak lengkap!");
}

$id_produk    = $_POST['id_produk'];
$id_pelanggan = $_POST['id_pelanggan'];
$jumlah       = $_POST['jumlah'];
$tanggal      = $_POST['tanggal'];

// Ambil harga produk
$cek = mysqli_query($conn, "SELECT harga FROM produk_mebel WHERE id_produk='$id_produk'");
$produk = mysqli_fetch_assoc($cek);

// Cek jika produk tidak ditemukan
if (!$produk) {
    die("Produk tidak ditemukan!");
}

$total_harga = $jumlah * $produk['harga'];

// INSERT aman
$query = "
    INSERT INTO penjualan (id_produk, id_pelanggan, tanggal, jumlah, total_harga)
    VALUES ('$id_produk', '$id_pelanggan', '$tanggal', '$jumlah', '$total_harga')
";

if (mysqli_query($conn, $query)) {
    echo "<script>
            alert('Penjualan berhasil ditambahkan!');
            window.location.href='index.php';
          </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
