<?php
/**
 * IKLIMDEPOSU - Ürün İşlem Merkezi
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// 1. GÜVENLİK KONTROLÜ
// Sadece admin yetkisi olanların işlem yapmasına izin veriyoruz
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php?hata=yetkisiz");
    exit();
}

// 2. YENİ ÜRÜN EKLEME İŞLEMİ
if (isset($_POST['urun_ekle'])) {
    $ad = mysqli_real_escape_string($baglan, $_POST['urun_adi']);
    $fiyat = (float)$_POST['fiyat'];
    $stok = (int)$_POST['stok'];
    $kategori = mysqli_real_escape_string($baglan, $_POST['kategori']); // Kombi mi Klima mı?
    $indirim = (int)$_POST['indirim_durumu']; // Normal mi Fırsat mı?
    
    // Resim Yükleme İşlemi
    $resim_adi = time() . "_" . $_FILES['resim']['name'];
    $hedef = "resimler/" . $resim_adi;

    if (move_uploaded_file($_FILES['resim']['tmp_name'], $hedef)) {
        $sorgu = "INSERT INTO `ürünler` (urun_adi, fiyat, stok, indirim_durumu, kategori, resim) 
                  VALUES ('$ad', '$fiyat', '$stok', '$indirim', '$kategori', '$resim_adi')";
        
        if (mysqli_query($baglan, $sorgu)) {
            header("Location: admin.php?durum=basarili");
        } else {
            header("Location: admin.php?durum=hata&mesaj=" . mysqli_error($baglan));
        }
    } else {
        header("Location: admin.php?durum=resim_hatasi");
    }
}

// 3. ÜRÜN GÜNCELLEME (DÜZENLEME) İŞLEMİ
if (isset($_POST['urun_guncelle'])) {
    $id = (int)$_POST['id'];
    $ad = mysqli_real_escape_string($baglan, $_POST['urun_adi']);
    $fiyat = (float)$_POST['fiyat'];
    $stok = (int)$_POST['stok'];
    $kategori = mysqli_real_escape_string($baglan, $_POST['kategori']);
    $indirim = (int)$_POST['indirim_durumu'];

    // Resim değişikliği kontrolü
    if ($_FILES['resim']['name'] != "") {
        // Yeni resim yüklendiyse
        $resim_adi = time() . "_" . $_FILES['resim']['name'];
        $hedef = "resimler/" . $resim_adi;
        
        if (move_uploaded_file($_FILES['resim']['tmp_name'], $hedef)) {
            // Sorguda resmi de güncelliyoruz
            $sorgu = "UPDATE `ürünler` SET 
                      urun_adi='$ad', 
                      fiyat='$fiyat', 
                      stok='$stok', 
                      indirim_durumu='$indirim', 
                      kategori='$kategori', 
                      resim='$resim_adi' 
                      WHERE id=$id";
        }
    } else {
        // Resim değiştirilmediyse mevcut resim kalır
        $sorgu = "UPDATE `ürünler` SET 
                  urun_adi='$ad', 
                  fiyat='$fiyat', 
                  stok='$stok', 
                  indirim_durumu='$indirim', 
                  kategori='$kategori' 
                  WHERE id=$id";
    }

    if (mysqli_query($baglan, $sorgu)) {
        header("Location: admin.php?durum=guncellendi");
    } else {
        header("Location: admin.php?durum=hata");
    }
}

// 4. ÜRÜN SİLME İŞLEMİ (Opsiyonel: sil.php yerine burada da yönetilebilir)
if (isset($_GET['sil_id'])) {
    $sil_id = (int)$_GET['sil_id'];
    // Güvenlik için önce ürünün resim dosyasını klasörden silmek iyi bir pratiktir
    $bul = mysqli_query($baglan, "SELECT resim FROM `ürünler` WHERE id=$sil_id");
    $resim_verisi = mysqli_fetch_assoc($bul);
    if(file_exists("resimler/".$resim_verisi['resim'])) {
        unlink("resimler/".$resim_verisi['resim']);
    }

    mysqli_query($baglan, "DELETE FROM `ürünler` WHERE id=$sil_id");
    header("Location: admin.php?durum=silindi");
}
?>