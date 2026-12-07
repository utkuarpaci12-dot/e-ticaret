<?php
/**
 * IKLIMDEPOSU - Güvenli Çıkış Sistemi
 */
session_start(); // Mevcut oturumu başlat
session_destroy(); // Tüm oturum verilerini (id, rol, ad) temizle

// Kullanıcıyı ana sayfaya yönlendir
header("Location: index.php");
exit();
?>