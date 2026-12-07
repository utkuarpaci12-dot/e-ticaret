<?php
session_start();
require_once("baglan.php");

// Güvenlik kontrolü
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol'] !== 'admin') { exit(); }

if (isset($_GET['id'])) {
    $silinecek_id = (int)$_GET['id'];
    
    // Admin kendi kendini silemesin
    if ($silinecek_id == $_SESSION['kullanici_id']) {
        header("Location: kullanicilar_yonetim.php?hata=kendi_hesabini_silemezsin");
        exit();
    }

    // Silme sorgusu
    $sil = mysqli_query($baglan, "DELETE FROM kullanicilar WHERE id = $silinecek_id");
    
    if ($sil) {
        header("Location: kullanicilar_yonetim.php?durum=silindi");
    } else {
        header("Location: kullanicilar_yonetim.php?hata=hata_olustu");
    }
}
?>