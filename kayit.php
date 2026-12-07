<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("baglan.php");

if (isset($_POST['kayit_ol'])) {
    $k_ad = mysqli_real_escape_string($baglan, $_POST['kullanici_ad']);
    $email = mysqli_real_escape_string($baglan, $_POST['eposta']);
    $sifre = password_hash($_POST['sifre'], PASSWORD_DEFAULT);

    // Sütun isminden %100 emin olmak için bu sorguyu kullanıyoruz
    $sql = "INSERT INTO kullanicilar (kullanici_ad, eposta, sifre, rol) VALUES ('$k_ad', '$email', '$sifre', 'user')";
    
    if (mysqli_query($baglan, $sql)) {
        header("Location: login.php?durum=basarili");
        exit();
    } else {
        // Hata kodunu ekrana bas ki sütun isminin ne olduğunu görelim
        die("HATA OLUŞTU! Veritabanı mesajı: " . mysqli_error($baglan));
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol | İklimDeposu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .kayit-card { background: white; padding: 40px; border-radius: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="kayit-card">
        <h3 class="fw-bold text-center mb-4">Yeni Üyelik</h3>
        <form action="kayit.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Ad Soyad</label>
                <input type="text" name="kullanici_ad" class="form-control rounded-pill" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">E-posta</label>
                <input type="email" name="eposta" class="form-control rounded-pill" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Şifre</label>
                <input type="password" name="sifre" class="form-control rounded-pill" required>
            </div>
            <button type="submit" name="kayit_ol" class="btn btn-primary w-100 rounded-pill py-2">Kayıt Ol</button>
        </form>
    </div>
</body>
</html>