<?php
session_start();
require_once("baglan.php");

// Giriş yapılmamışsa login'e gönder
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

$k_id = $_SESSION['kullanici_id'];

// ADRES KONTROLÜ
$adres_kontrol = mysqli_query($baglan, "SELECT adres FROM kullanicilar WHERE id = $k_id");
$kullanici = mysqli_fetch_assoc($adres_kontrol);

if(empty(trim($kullanici['adres']))) {
    header("Location: profil.php");
    exit();
}

// 1. Sepetteki ürünleri çekiyoruz
$sepet_sorgu = mysqli_query($baglan, "SELECT * FROM sepet WHERE kullanici_id = $k_id");

if (mysqli_num_rows($sepet_sorgu) > 0) {
    
    // 2. Siparişleri veritabanına işliyoruz
    while ($sepet_urun = mysqli_fetch_assoc($sepet_sorgu)) {
        $urun_id = $sepet_urun['urun_id'];
        $adet = $sepet_urun['adet'];
        
        // Ürünün güncel fiyatını alıyoruz ('ürünler' tablosundan)
        $urun_fiyat_sorgu = mysqli_query($baglan, "SELECT fiyat FROM ürünler WHERE id = $urun_id");
        $urun_bilgi = mysqli_fetch_assoc($urun_fiyat_sorgu);
        $toplam_fiyat = $urun_bilgi['fiyat'] * $adet;
        
        // SİPARİŞİ EKLE: Eğer tablo veya sütun hatası varsa ekrana basıp durduracak
        $siparis_ekle = mysqli_query($baglan, "INSERT INTO siparisler (kullanici_id, urun_id, adet, toplam_fiyat, durum) VALUES ($k_id, $urun_id, $adet, $toplam_fiyat, 'Hazırlanıyor')");
        
        if(!$siparis_ekle) {
            die("<div style='padding:20px; background:#ff4d4d; color:white; font-family:sans-serif; border-radius:10px; margin:50px;'>
                 <h3>SQL Hatası Oluştu!</h3>
                 <p>Sipariş tabloya eklenemedi. Muhtemelen <b>siparisler</b> tablosu eksik veya sütun adları uyuşmuyor.</p>
                 <p><b>Hata Detayı:</b> " . mysqli_error($baglan) . "</p>
                 </div>");
        }
    }

    // 3. Siparişler başarıyla eklendikten sonra sepeti boşaltıyoruz
    mysqli_query($baglan, "DELETE FROM sepet WHERE kullanici_id = $k_id");
    
    // 4. İşlem bitince Siparişlerim sayfasına yönlendir
    header("Location: siparislerim.php");
    exit();
    
} else {
    // Sepet zaten boşsa ana sayfaya dön
    header("Location: index.php");
    exit();
}
?>