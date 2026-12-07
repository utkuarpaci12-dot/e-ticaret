<?php
session_start(); // Mevcut oturumu bulur
session_unset(); // Tüm oturum değişkenlerini temizler
session_destroy(); // Oturumu tamamen yok eder

// Kullanıcıyı ana sayfaya geri gönderir
header("Location: index.php");
exit();
?>