<?php
include "../connection.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$jenis = $_POST['jenis'];
$harga = $_POST['harga'];
$gambar = $_POST['gambar'];

if(empty($gambar)){
    $gambar = "https://placehold.co/600x400?text=Foto+Kosong";
}

$sql = "UPDATE roti SET nama_roti=?, jenis_roti=?, harga=?, gambar_url=? WHERE id_roti=?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssisi", $nama, $jenis, $harga, $gambar, $id);

if($stmt->execute()){
    header("Location: ../index.php");
}else{
    echo "Error : " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>