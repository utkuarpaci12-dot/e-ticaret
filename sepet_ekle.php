<?php
session_start();
require_once("baglan.php");

$urun_id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['urun_id']) ? intval($_POST['urun_id']) : 0);
$k_id = isset($_SESSION['kullanici_id']) ? $_SESSION['kullanici_id'] : 0;
$session_id = session_id(); // Tarayıcı bazlı misafir kimliği

if($urun_id > 0) {
    if($k_id > 0) {
        // ÜYE İŞLEMİ
        $kontrol = mysqli_query($baglan, "SELECT * FROM sepet WHERE kullanici_id = $k_id AND urun_id = $urun_id");
        if(mysqli_num_rows($kontrol) > 0) {
            mysqli_query($baglan, "UPDATE sepet SET adet = adet + 1 WHERE kullanici_id = $k_id AND urun_id = $urun_id");
        } else {
            mysqli_query($baglan, "INSERT INTO sepet (kullanici_id, urun_id, adet) VALUES ($k_id, $urun_id, 1)");
        }
    } else {
        // MİSAFİR İŞLEMİ
        $kontrol = mysqli_query($baglan, "SELECT * FROM sepet WHERE session_id = '$session_id' AND urun_id = $urun_id");
        if(mysqli_num_rows($kontrol) > 0) {
            mysqli_query($baglan, "UPDATE sepet SET adet = adet + 1 WHERE session_id = '$session_id' AND urun_id = $urun_id");
        } else {
            mysqli_query($baglan, "INSERT INTO sepet (session_id, urun_id, adet) VALUES ('$session_id', $urun_id, 1)");
        }
    }
}

// Geldiği sayfaya geri döndür
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>