<?php
session_start();
include("baglan.php");

// Güvenlik: Giriş yapmamış kullanıcıların ürün silmesini engelliyoruz
if (!isset($_SESSION['kullanici_id'])) {
    die("Bu işlemi yapmak için yetkiniz yok.");
}

// URL'den gelen id parametresini alıyoruz (Örn: sil.php?id=5)
if (isset($_GET["id"])) {
    // Gelen ID'nin sayı olduğundan emin olalım (Güvenlik için)
    $id = (int)$_GET["id"];

    // Veritabanından o id'ye sahip ürünü siliyoruz
    // Tablo adını veritabanındaki gibi `ürünler` olarak kullanıyoruz
    $sorgu = mysqli_query($baglan, "DELETE FROM `ürünler` WHERE id = $id");

    if ($sorgu) {
        // Silme başarılıysa admin paneline geri gönder
        header("Location: admin.php?mesaj=silindi");
        exit();
    } else {
        // Hata varsa ekrana yazdır
        echo "Silme işlemi sırasında hata oluştu: " . mysqli_error($baglan);
    }
} else {
    // Eğer ID gelmemişse admin paneline geri at
    header("Location: admin.php");
    exit();
}
?>