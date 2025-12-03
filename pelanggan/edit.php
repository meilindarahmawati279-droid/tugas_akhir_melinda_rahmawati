<?php
include '../config.php';

// Pastikan ID ada
if (!isset($_GET['id'])) {
    die("ID penjualan tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data penjualan
$q_penjualan = mysqli_query($conn, "SELECT * FROM penjualan WHERE id_penjualan = '$id'");
$penjualan = mysqli_fetch_assoc($q_penjualan);

// Cek jika data tidak ditemukan
if (!$penjualan) {
    die("Data penjualan tidak ditemukan.");
}

// Ambil list produk dan pelanggan
$produk = mysqli_query($conn, "SELECT * FROM produk_mebel ORDER BY nama_produk ASC");
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Penjualan</title>
    <style>
        body { font-family: Arial; background: #638ecb; padding: 30px; }
        .container { 
            width: 450px; 
            background: white; 
            margin: auto; 
            padding: 25px; 
            border-radius: 10px; 
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; margin-bottom: 20px; }
        label { font-weight: bold; margin-top: 10px; display: block; }
        input, select { 
            width: 100%; 
            padding: 10px; 
            margin-top: 5px; 
            border: 1px solid #aaa; 
            border-radius: 6px; 
        }
        button {
            width: 100%; 
            padding: 12px; 
            margin-top: 15px;
            background: #638ecb; 
            border: none; 
            border-radius: 6px; 
            color: white; 
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #638ecb; }
        .back {
            text-align: center; 
            display: block; 
            margin-top: 15px; 
            text-decoration: none; 
            color: #444;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Penjualan</h2>

    <form method="post" action="update.php">

        <input type="hidden" name="id_penjualan" value="<?= $penjualan['id_penjualan']; ?>">

        <label>Produk</label>
        <select name="id_produk">
        <?php while ($pr = mysqli_fetch_assoc($produk)) { ?>
            <option 
                value="<?= $pr['id_produk']; ?>" 
                <?= $pr['id_produk'] == $penjualan['id_produk'] ? 'selected' : '' ?>>
                <?= $pr['nama_produk']; ?>
            </option>
        <?php } ?>
        </select>

        <label>Pelanggan</label>
        <select name="id_pelanggan">
        <?php while ($pl = mysqli_fetch_assoc($pelanggan)) { ?>
            <option 
                value="<?= $pl['id_pelanggan']; ?>" 
                <?= $pl['id_pelanggan'] == $penjualan['id_pelanggan'] ? 'selected' : '' ?>>
                <?= $pl['nama_pelanggan']; ?>
            </option>
        <?php } ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $penjualan['tanggal']; ?>">

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= $penjualan['jumlah']; ?>">

        <label>Total Harga</label>
        <input type="number" name="total_harga" value="<?= $penjualan['total_harga']; ?>">

        <button type="submit">Simpan Perubahan</button>
        <a class="back" href="index.php">Kembali</a>
    </form>

</div>

</body>
</html>
