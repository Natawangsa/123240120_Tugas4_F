<?php
include "../connection.php";

$nama = $_POST['nama'];
$jenis = $_POST['jenis'];
$harga = $_POST['harga'];
$gambar = $_POST['gambar'];

if(empty($gambar)){
    $gambar = "https://placehold.co/600x400?text=Foto+Kosong";
}

$sql = "INSERT INTO roti (nama_roti, jenis_roti, harga, gambar_url, status) VALUES (?, ?, ?, ?, 'Tersedia')";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssis", $nama, $jenis, $harga, $gambar);

if($stmt->execute()){
    header("Location: ../index.php");
}else{
    echo "Error : " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>