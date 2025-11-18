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
    <title>Detail Menu - Bakery Bliss</title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .detail-header {
            margin-bottom: 30px;
        }
        .detail-header h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .detail-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .detail-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .detail-info {
            display: flex;
            flex-direction: column;
        }
        .info-item {
            margin-bottom: 20px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
            font-size: 14px;
        }
        .info-value {
            font-size: 18px;
            color: #333;
        }
        .badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
        }
        .badge-tersedia {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-habis {
            background-color: #f8d7da;
            color: #721c24;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
        .btn-update-status {
            background-color: #dc3545;
            color: white;
        }
        .btn-update-status:hover {
            background-color: #c82333;
        }
        @media (max-width: 768px) {
            .detail-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🍞 Bakery Bliss</h1>
    </div>

    <div class="container">
        <div class="detail-header">
            <h2>Detail Menu Roti</h2>
        </div>

        <div class="detail-content">
            <div class="detail-image">
                <img src="<?= $data['gambar_url']; ?>" alt="<?= $data['nama_roti']; ?>">
            </div>

            <div class="detail-info">
                <div class="info-item">
                    <div class="info-label">Nama Menu</div>
                    <div class="info-value"><?= $data['nama_roti']; ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jenis Roti</div>
                    <div class="info-value"><?= $data['jenis_roti']; ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Harga</div>
                    <div class="info-value">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div>
                        <span class="badge <?= $data['status'] == 'Tersedia' ? 'badge-tersedia' : 'badge-habis'; ?>">
                            <?= $data['status']; ?>
                        </span>
                    </div>
                </div>

                <div class="button-group">
                    <a href="index.php" class="btn btn-back">Kembali</a>
                    <?php if($data['status'] == 'Tersedia'): ?>
                    <a href="logic/update.php?id=<?= $data['id_roti']; ?>" class="btn btn-update-status" onclick="return confirm('Ubah status menjadi Habis?')">Ubah Status ke Habis</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>