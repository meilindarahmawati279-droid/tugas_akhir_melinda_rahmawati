<?php include '../config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk Mebel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #850E35 ;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 40px;
        }

        h1 {
            margin-bottom: 20px;
            color: white ;
        }

        a.btn {
            text-decoration: none;
            padding: 10px 15px;
            background:  #cc677c ;
            color: white;
            border-radius: 5px;
        }

        a.btn:hover {
            background: #FFDADA;
        }

        table {
            width: 80%;
            max-width: 900px;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #cc677c ;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #f2f2f2;
        }

        .aksi-btn {
            padding: 7px 12px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
        }

        .edit {
            background:  #D8A5A5 ;
        }

        .hapus {
            background: #850E35 ;
        }

    </style>

</head>
<body>

<h1>DATA PRODUK MEBEL RAHAYU JAYA</h1>

<a class="btn" href="tambah.php">➕ Tambah Produk</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($conn, "SELECT * FROM produk_mebel");
    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?= $d['id_produk']; ?></td>
        <td><?= $d['nama_produk']; ?></td>
        <td><?= $d['harga']; ?></td>
        <td><?= $d['stok']; ?></td>
        <td>
            <a class="aksi-btn edit" href="edit.php?id=<?= $d['id_produk']; ?>">Edit</a>
            <a class="aksi-btn hapus" href="hapus.php?id=<?= $d['id_produk']; ?>" 
               onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
