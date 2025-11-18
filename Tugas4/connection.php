<?php
session_start();

$hostname = "localhost";
$port = "3306";
$username = "root";
$password = "";
$database = "tugas4_if-f";

$koneksi = new mysqli($hostname, $username, $password, $database, $port);

if($koneksi->connect_error){
    die("Koneksi Gagal: " . $koneksi->connect_error);
}

?>