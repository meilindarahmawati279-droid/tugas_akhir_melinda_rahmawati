<?php
include '../config.php';

// Ambil ID penjualan dari URL
$id = $_GET['id'];

// Ambil data penjualan berdasarkan ID
$q = mysqli_query($conn, "SELECT * FROM penjualan WHERE id_penjualan = '$id'");
$data = mysqli_fetch_assoc($q);

// Ambil list produk
$produk = mysqli_query($conn, "SELECT * FROM produk_mebel");

// Ambil list pelanggan
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");

// Proses update
if (isset($_POST['update'])) {

    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    // Hitung total harga
    $h = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT harga FROM produk_mebel WHERE id_produk='$id_produk'
    "));
    $total = $h['harga'] * $jumlah;

    // Update
    mysqli_query($conn, "
        UPDATE penjualan SET 
            id_produk = '$id_produk',
            id_pelanggan = '$id_pelanggan',
            tanggal = '$tanggal',
            jumlah = '$jumlah',
            total_harga = '$total'
        WHERE id_penjualan = '$id'
    ");

    echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Penjualan</title>
    <style>
        body { font-family: Arial; background:  #1f3e2e; }
        .container {
            width: 400px; margin: 40px auto; background: white;
            padding: 20px; border-radius: 10px;
        }
        input, select { width: 100%; padding: 8px; margin: 6px 0; }
        button {
            padding: 10px; width: 100%; background:  #1f3e2e;
            color: white; border: none; border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Edit Data Penjualan</h3>

    <form method="POST">

        <label>Produk</label>
        <select name="id_produk" required>
            <?php while ($p = mysqli_fetch_assoc($produk)) { ?>
                <option value="<?= $p['id_produk']; ?>" 
                    <?= $p['id_produk'] == $data['id_produk'] ? 'selected' : '' ?>>
                    <?= $p['nama_produk']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Pelanggan</label>
        <select name="id_pelanggan" required>
            <?php while ($pl = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= $pl['id_pelanggan']; ?>" 
                    <?= $pl['id_pelanggan'] == $data['id_pelanggan'] ? 'selected' : '' ?>>
                    <?= $pl['nama_pelanggan']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>" required>

        <button type="submit" name="update">Update</button>
    </form>

</div>

</body>
</html>
