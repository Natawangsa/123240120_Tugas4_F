<?php
include "connection.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM roti WHERE id_roti='$id'";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

if(!$data){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Bakery Bliss</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .navbar {
            background-color: #d4845c;
            color: white;
            padding: 15px 30px;
        }
        .navbar h1 {
            font-size: 24px;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .button-group {
            display: flex;
            gap: 10px;
        }
        button, .btn-back {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        button[type="submit"] {
            background-color: #ffc107;
            color: black;
            flex: 1;
        }
        button[type="submit"]:hover {
            background-color: #e0a800;
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🍞 Bakery Bliss</h1>
    </div>

    <div class="container">
        <h2>Edit Menu Roti</h2>
        
        <form action="logic/edit.php" method="post">
            <input type="text" name="id" value="<?= $data['id_roti']; ?>" hidden>

            <label for="nama">Nama Menu:</label>
            <input type="text" name="nama" id="nama" value="<?= $data['nama_roti']; ?>" required>

            <label for="jenis">Jenis Roti:</label>
            <select name="jenis" id="jenis" required>
                <option value="Roti Manis" <?= $data['jenis_roti'] == 'Roti Manis' ? 'selected' : ''; ?>>Roti Manis</option>
                <option value="Roti Tawar" <?= $data['jenis_roti'] == 'Roti Tawar' ? 'selected' : ''; ?>>Roti Tawar</option>
                <option value="Roti Sobek" <?= $data['jenis_roti'] == 'Roti Sobek' ? 'selected' : ''; ?>>Roti Sobek</option>
            </select>

            <label for="harga">Harga:</label>
            <input type="number" name="harga" id="harga" value="<?= $data['harga']; ?>" required>
            
            <label for="gambar">URL Gambar:</label>
            <input type="text" name="gambar" id="gambar" value="<?= $data['gambar_url']; ?>">
            
            <div class="button-group">
                <a href="index.php" class="btn-back">Kembali</a>
                <button type="submit">Update Menu</button>
            </div>
        </form>
    </div>
</body>
</html>