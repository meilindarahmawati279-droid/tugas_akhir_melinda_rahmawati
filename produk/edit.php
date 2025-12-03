<?php 
include '../config.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk_mebel WHERE id_produk='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

   <style>
    body {
        font-family: Arial, sans-serif;
        background: #850E35;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background: white;
        width: 420px;
        padding: 30px 35px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
        
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    label {
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    input:focus {
        border-color: #850E35;
        outline: none;
        box-shadow: 0 0 4px rgba(52,152,219,0.4);
    }

    button {
        width: 100%;
        padding: 14px;
        background:  #850E35;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #850E35;
    }
</style>

</head>
<body>

<div class="container">

    <h2>Edit Data Produk</h2>

    <form method="post">
        <label>Nama Produk</label>
        <input type="text" name="nama" value="<?= $d['nama_produk']; ?>" required>

        <label>Harga</label>
        <input type="number" name="harga" value="<?= $d['harga']; ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $d['stok']; ?>" required>

        <button type="submit" name="update">Update</button>
    </form>

</div>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "UPDATE produk_mebel SET 
        nama_produk='$nama', 
        harga='$harga', 
        stok='$stok' 
        WHERE id_produk='$id'");

    echo "<script>alert('Produk berhasil diupdate'); 
          window.location='index.php';</script>";
}
?>

</body>
</html>
