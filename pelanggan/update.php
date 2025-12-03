<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_penjualan = $_POST['id_penjualan'];
    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];
    $total_harga = $_POST['total_harga'];

    // Query update
    $query = "
        UPDATE penjualan SET
            id_produk = '$id_produk',
            id_pelanggan = '$id_pelanggan',
            tanggal = '$tanggal',
            jumlah = '$jumlah',
            total_harga = '$total_harga'
        WHERE id_penjualan = '$id_penjualan'
    ";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href='index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
