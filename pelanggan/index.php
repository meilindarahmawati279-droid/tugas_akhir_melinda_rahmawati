<?php
include '../config.php';

// QUERY PENJUALAN
$query = "
    SELECT 
        p.id_penjualan,
        pr.nama_produk,
        pl.nama_pelanggan,
        p.tanggal,
        p.jumlah,
        p.total_harga
    FROM penjualan p
    JOIN produk_mebel pr ON p.id_produk = pr.id_produk
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    ORDER BY p.id_penjualan DESC
";

$data = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Penjualan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #b1c9ef;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 25px;
            color: white;
        }

        .btn-add {
            display: inline-block;
            background: #638ecb;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 15px;
            transition: 0.2s;
        }
        .btn-add:hover {
            background: #4a6fae;
        }

        table { 
            border-collapse: collapse; 
            width: 90%; 
            margin: 10px auto 40px auto; 
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.15);
        }

        th {
            background: #638ecb;
            color: white;
            padding: 12px;
            font-size: 15px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            color: #333;
        }

        tr:hover {
            background: #f7f7f7;
            transition: 0.2s;
        }

        a.edit, a.delete {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        a.edit { background: #638ecb; }
        a.edit:hover { background: #4a6fae; }

        a.delete { background: #b1c9ef; }
        a.delete:hover { background: #638ecb; }

        .top-control {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>DATA PELANGGAN MEBEL RAHAYU JAYA</h2>

<div class="top-control">
    <a class="btn-add" href="tambah.php">+ Tambah Penjualan</a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Aksi</th>
    </tr>

    <?php 
    $no = 1;
    while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_produk']; ?></td>
            <td><?= $row['nama_pelanggan']; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td>Rp <?= number_format($row['total_harga']); ?></td>
            <td>
                <a class="edit" href="edit.php?id=<?= $row['id_penjualan']; ?>">Edit</a>
                <a class="delete" 
                   onclick="return confirm('Yakin hapus data ini?')"
                   href="hapus.php?id=<?= $row['id_penjualan']; ?>">
                   Hapus
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
