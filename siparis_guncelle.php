<?php
session_start();
require_once("baglan.php");

// Sadece admin erişebilir
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['guncelle'])) {
    $siparis_id = intval($_POST['siparis_id']);
    $yeni_durum = mysqli_real_escape_string($baglan, $_POST['yeni_durum']);

    // Durumu güncelle
    $guncelle = mysqli_query($baglan, "UPDATE siparisler SET durum = '$yeni_durum' WHERE id = $siparis_id");

    if ($guncelle) {
        header("Location: siparisler.php?durum=guncellendi");
    } else {
        echo "Hata: " . mysqli_error($baglan);
    }
}
?>