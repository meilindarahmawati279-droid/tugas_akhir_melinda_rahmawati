<?php
include '../config.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM produk_mebel WHERE id_produk='$id'");

echo "<script>alert('Produk berhasil dihapus');
      window.location='index.php';</script>";
?>
