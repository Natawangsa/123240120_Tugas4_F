<?php
include "connection.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM roti ORDER BY id_roti DESC";
$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bakery Bliss</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            font-size: 24px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            padding: 8px 15px;
            background-color: rgba(255,255,255,0.2);
            border-radius: 4px;
        }
        .navbar a:hover {
            background-color: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .btn-tambah {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-tambah:hover {
            background-color: #218838;
        }
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-body {
            padding: 15px;
        }
        .card-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .card-info {
            color: #666;
            margin-bottom: 5px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            margin-top: 5px;
        }
        .badge-tersedia {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-habis {
            background-color: #f8d7da;
            color: #721c24;
        }
        .card-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
            flex: 1;
        }
        .btn-detail {
            background-color: #17a2b8;
            color: white;
        }
        .btn-edit {
            background-color: #ffc107;
            color: black;
        }
        .btn-hapus {
            background-color: #dc3545;
            color: white;
        }
        .btn-detail:hover {
            background-color: #138496;
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }
        .btn-hapus:hover {
            background-color: #c82333;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
        }
        .empty-state h2 {
            color: #999;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🍞 Bakery Bliss</h1>
        <div>
            <span>Welcome, <?= $_SESSION['username']; ?></span>
            <a href="logic/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <h2>Daftar Menu Roti</h2>
            <a href="tambah.php" class="btn-tambah">+ Tambah Menu</a>
        </div>

        <?php if(mysqli_num_rows($result) > 0): ?>
        <div class="card-container">
            <?php while($data = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <img src="<?= $data['gambar_url']; ?>" alt="<?= $data['nama_roti']; ?>">
                <div class="card-body">
                    <div class="card-title"><?= $data['nama_roti']; ?></div>
                    <div class="card-info">Jenis: <?= $data['jenis_roti']; ?></div>
                    <div class="card-info">Harga: Rp <?= number_format($data['harga'], 0, ',', '.'); ?></div>
                    <span class="badge <?= $data['status'] == 'Tersedia' ? 'badge-tersedia' : 'badge-habis'; ?>">
                        <?= $data['status']; ?>
                    </span>
                    <div class="card-actions">
                        <a href="detail.php?id=<?= $data['id_roti']; ?>" class="btn btn-detail">Detail</a>
                        <a href="edit.php?id=<?= $data['id_roti']; ?>" class="btn btn-edit">Edit</a>
                        <a href="logic/delete.php?id=<?= $data['id_roti']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <h2>Belum ada menu roti</h2>
            <p>Silahkan tambah menu terlebih dahulu</p>
            <br>
            <a href="tambah.php" class="btn-tambah">+ Tambah Menu Pertama</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>