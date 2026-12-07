<?php
session_start();
require_once("baglan.php");

$islem = isset($_GET['islem']) ? $_GET['islem'] : '';
$urun_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$k_id = isset($_SESSION['kullanici_id']) ? intval($_SESSION['kullanici_id']) : 0;
$session_id = session_id();

if ($urun_id > 0 && in_array($islem, ['artir', 'azalt', 'sil'])) {
    
    // Üye veya misafir sepetini bul
    if ($k_id > 0) {
        $sorgu = "SELECT id, adet FROM sepet WHERE kullanici_id = $k_id AND urun_id = $urun_id";
    } else {
        $sorgu = "SELECT id, adet FROM sepet WHERE session_id = '$session_id' AND urun_id = $urun_id";
    }
    
    $sonuc = mysqli_query($baglan, $sorgu);
    
    if ($sonuc && mysqli_num_rows($sonuc) > 0) {
        $sepet_urun = mysqli_fetch_assoc($sonuc);
        $mevcut_adet = intval($sepet_urun['adet']);
        $sepet_row_id = $sepet_urun['id']; 

        // Arttırma, Azaltma veya Silme İşlemleri
        if ($islem == 'artir') {
            mysqli_query($baglan, "UPDATE sepet SET adet = adet + 1 WHERE id = $sepet_row_id");
        } elseif ($islem == 'azalt') {
            if ($mevcut_adet > 1) {
                // Eğer adet 1'den büyükse sadece eksilt
                mysqli_query($baglan, "UPDATE sepet SET adet = adet - 1 WHERE id = $sepet_row_id");
            } else {
                // Eğer adet 1 ise ve eksiye basıldıysa direkt sil
                mysqli_query($baglan, "DELETE FROM sepet WHERE id = $sepet_row_id");
            }
        } elseif ($islem == 'sil') {
            mysqli_query($baglan, "DELETE FROM sepet WHERE id = $sepet_row_id");
        }
    }
}

// İşlem bitince hemen sepete geri dön
header("Location: sepetim.php");
exit;
?>