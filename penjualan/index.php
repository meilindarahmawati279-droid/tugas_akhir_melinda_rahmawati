<?php
include '../config.php';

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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #1f3e2e; /* hijau tua */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding-top: 40px;
        }

        /* Kotak utama */
        .card {
            background-color: #ffffff; /* putih */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            width: 90%;
            max-width: 1000px;
        }

        h2 {
            text-align: center;
            color: #1f3e2e; /* hijau tua */
            margin-bottom: 20px;
        }

        .top-btn {
            text-align: center;
            margin-bottom: 20px;
        }
        .top-btn a {
            display: inline-block;
            padding: 10px 18px;
            background-color: #1f3e2e; /* hijau tua */
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .top-btn a:hover {
            background-color: #346444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #1f3e2e;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f8f8f8;
        }
        tr:hover {
            background-color: #e0f2e9;
        }

        /* Tombol aksi */
        a.edit, a.delete {
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        a.edit {
            background-color: #b0efce; 
            color: #000;
        }
        a.edit:hover {
            background-color: #9be4b7;
        }
        a.delete {
            background-color: #1f3e2e;
            color: #fff;
        }
        a.delete:hover {
            background-color: #346444;
        }
    </style>
</head>
<body>

<div class="card">
    <h2> PENJUALAN MEBEL RAHAYU JAYA</h2>

    <div class="top-btn">
        <a href="tambah.php">+ Tambah Penjualan</a>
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
                <a class="delete" href="hapus.php?id=<?= $row['id_penjualan']; ?>" 
                   onclick="return confirm('Yakin hapus data ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
