<?php
session_start();
require_once("baglan.php");

if (!isset($_SESSION['kullanici_id']) || !isset($_GET['id'])) {
    header("Location: siparislerim.php");
    exit();
}

$k_id = $_SESSION['kullanici_id'];
$siparis_id = intval($_GET['id']);

// Siparişin mevcut durumunu kontrol et
$kontrol = mysqli_query($baglan, "SELECT durum FROM siparisler WHERE id = $siparis_id AND kullanici_id = $k_id");

if($kontrol && mysqli_num_rows($kontrol) > 0) {
    $siparis = mysqli_fetch_assoc($kontrol);
    $mevcut_durum = mb_strtolower($siparis['durum'], 'UTF-8');
    
    // İptal izni: İçinde "hazır" kelimesi geçen her durumda (Geri alınmış olsa bile) iptal edebilir
    if(strpos($mevcut_durum, 'hazır') !== false || strpos($mevcut_durum, 'hazir') !== false) {
        
        // Siparişi iptal et
        mysqli_query($baglan, "UPDATE siparisler SET durum = 'İptal Edildi' WHERE id = $siparis_id");
        
        header("Location: siparislerim.php?iptal=basarili");
        exit();
    }
}

header("Location: siparislerim.php?hata=iptal_edilemez");
exit();
?>