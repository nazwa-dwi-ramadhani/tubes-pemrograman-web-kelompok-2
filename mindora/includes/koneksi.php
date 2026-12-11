<?php

if (!isset($_SESSION)){
    session_start();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'mindora';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if ($koneksi->connect_error){
    die("Koneksi Gagal : ".mysqli_connect_error());
} 
// else echo "Koneksi Berhasil";