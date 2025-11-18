<?php
include "../connection.php";

$id = $_GET['id'];

$sql = "DELETE FROM roti WHERE id_roti = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: ../index.php");
}else{
    echo "Error : " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>