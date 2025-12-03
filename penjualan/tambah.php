<?php
include '../config.php';

// data produk
$produk = mysqli_query($conn, "SELECT * FROM produk_mebel");

// data pelanggan
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0fff0; /* hijau muda lembut */
        }
        h2 {
            text-align: center;
            color: #006400; /* hijau tua */
            margin-bottom: 15px;
        }
        form {
            width: 400px; /* lebih kecil */
            margin: auto;
            background-color: #e6ffe6; /* hijau muda */
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            font-size: 14px;
            color: #004d00;
        }
        select, input {
            width: 100%;
            padding: 6px;
            margin-top: 3px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            margin-top: 12px;
            padding: 8px 16px;
            background-color: #006400;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background-color: #004d00;
        }
    </style>
</head>
<body>

<h2>Tambah Penjualan</h2>

<form action="proses_tambah.php" method="POST">

    <label>Produk</label>
    <select name="id_produk" required>
        <option value="">-- Pilih Produk --</option>
        <?php while($p = mysqli_fetch_assoc($produk)) { ?>
            <option value="<?= $p['id_produk']; ?>">
                <?= $p['nama_produk']; ?> - Rp <?= number_format($p['harga']); ?>
            </option>
        <?php } ?>
    </select>

    <label>Pelanggan</label>
    <select name="id_pelanggan" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php while($c = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $c['id_pelanggan']; ?>">
                <?= $c['nama_pelanggan']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Jumlah Beli</label>
    <input type="number" name="jumlah" required>

    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <button type="submit" name="simpan">SIMPAN</button>


</form>

</body>
</html>
