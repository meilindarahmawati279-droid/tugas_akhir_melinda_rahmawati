<?php
include '../config.php';

$produk    = mysqli_query($conn, "SELECT * FROM produk_mebel ORDER BY nama_produk ASC");
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penjualan</title>

    <style>
        body {
            font-family: Arial;
            background: #b1c9ef;
            padding: 40px;
        }
        .container {
            width: 450px;
            background: white;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #aaa;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #b1c9ef;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #688fcfff; }

        .back {
            display: block;
            text-align: center;
            margin-top: 12px;
            text-decoration: none;
            color: #444;
        }
    </style>
</head>
<body>

<div class="container">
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

        <label>Jumlah</label>
        <input type="number" name="jumlah" min="1" required>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <button type="submit">SIMPAN</button>

        <a class="back" href="index.php">Kembali</a>
    </form>
</div>

</body>
</html>
