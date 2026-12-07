<?php
session_start();
require_once("baglan.php");

if (!isset($_SESSION['kullanici_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$k_id = $_SESSION['kullanici_id'];
$u_id = intval($_GET['id']);

$kontrol = mysqli_query($baglan, "SELECT * FROM favoriler WHERE kullanici_id = $k_id AND urun_id = $u_id");

if (mysqli_num_rows($kontrol) > 0) {
    mysqli_query($baglan, "DELETE FROM favoriler WHERE kullanici_id = $k_id AND urun_id = $u_id");
} else {
    mysqli_query($baglan, "INSERT INTO favoriler (kullanici_id, urun_id) VALUES ($k_id, $u_id)");
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>