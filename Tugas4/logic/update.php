<?php
include "../connection.php";

$id = $_GET['id'];

$sql = "UPDATE roti SET status = 'Habis' WHERE id_roti = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: ../detail.php?id=" . $id);
    exit;
}else{
    echo "Error : " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>