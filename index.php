<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F0F3FA;
            text-align: center;
            padding-top: 80px;
        }
        .menu {
            margin: 20px auto;
            width: 300px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .menu .produk {
            background: #850E35 ;
        }
        .menu .produk:hover {
            background: #66223C ;
        }
        .menu .pelanggan {
            background: #395886 ;
        }
        .menu .pelanggan:hover {
            background: #2c4361 ;
        }
        .menu .penjualan {
            background: #1f3e2e ;
        }
        .menu .penjualan:hover {
            background: #145226 ;
        }
        a {
            display: block;
            margin: 15px;
            padding: 10px;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h1>KASIR MEBEL RAHYU JAYA</h1>

<div class="menu">
    <a class="produk" href="produk/index.php">Data Produk</a>
    <a class="pelanggan"  href="pelanggan/index.php">Data Pelanggan</a>
    <a class="penjualan" href="penjualan/index.php">Data Penjualan</a>
</div>

</body>
</html>
