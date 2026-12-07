<?php
session_start();
include("baglan.php");

if ($_POST) {
    $email = mysqli_real_escape_string($baglan, $_POST['eposta']);
    $sifre = $_POST['sifre'];

    // Kullanıcıyı e-posta ile buluyoruz
    $sorgu = mysqli_query($baglan, "SELECT * FROM kullanicilar WHERE eposta = '$email'");
    $kullanici = mysqli_fetch_assoc($sorgu);

    if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
        // Oturum bilgilerini yüklüyoruz
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['kullanici_ad'] = $kullanici['ad_soyad'];
        
        // KRİTİK: Veritabanındaki rolü (admin/user) session'a aktarıyoruz
        $_SESSION['rol'] = $kullanici['rol']; 
        
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('E-posta veya şifre hatalı!'); window.location.href='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap | İklimDeposu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 30px; border-radius: 20px; border: none; }
    </style>
</head>
<body>
    <div class="card login-card shadow-lg">
        <h3 class="text-center fw-bold text-primary mb-4">Giriş Yap</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">E-posta Adresi</label>
                <input type="email" name="eposta" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Şifre</label>
                <input type="password" name="sifre" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Giriş Yap</button>
            <div class="text-center mt-3 small">Hesabın yok mu? <a href="kayit.php">Kayıt Ol</a></div>
        </form>
    </div>
</body>
</html>