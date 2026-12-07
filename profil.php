<?php
/**
 * IKLIMDEPOSU - Profesyonel Profil ve Hesap Ayarları
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// Giriş yapılmamışsa ana sayfaya kov
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

$k_id = $_SESSION['kullanici_id'];
$mesaj = "";
$mesaj_tur = "";

// 1. FORMDAN GELEN BİLGİ GÜNCELLEME İŞLEMİ
if (isset($_POST['bilgi_guncelle'])) {
    $yeni_ad = mysqli_real_escape_string($baglan, $_POST['kullanici_ad']);
    $yeni_eposta = mysqli_real_escape_string($baglan, $_POST['eposta']);
    $yeni_telefon = mysqli_real_escape_string($baglan, $_POST['telefon']);
    $yeni_adres = mysqli_real_escape_string($baglan, $_POST['adres']);

    $guncelle_sorgu = mysqli_query($baglan, "UPDATE kullanicilar SET kullanici_ad = '$yeni_ad', eposta = '$yeni_eposta', telefon = '$yeni_telefon', adres = '$yeni_adres' WHERE id = $k_id");

    if ($guncelle_sorgu) {
        $_SESSION['kullanici_ad'] = $yeni_ad; // Üst menüdeki ismi anında yenile
        $mesaj = "Kişisel bilgileriniz başarıyla güncellendi!";
        $mesaj_tur = "success";
    } else {
        $mesaj = "Güncelleme sırasında bir hata oluştu.";
        $mesaj_tur = "danger";
    }
}

// 2. FORMDAN GELEN ŞİFRE GÜNCELLEME İŞLEMİ
if (isset($_POST['sifre_guncelle'])) {
    $eski_sifre = $_POST['eski_sifre'];
    $yeni_sifre = $_POST['yeni_sifre'];
    $yeni_sifre_tekrar = $_POST['yeni_sifre_tekrar'];

    // Önce kullanıcının mevcut şifresini veritabanından çekelim
    $kontrol_sorgu = mysqli_query($baglan, "SELECT sifre FROM kullanicilar WHERE id = $k_id");
    $kullanici_veri = mysqli_fetch_assoc($kontrol_sorgu);

    if (password_verify($eski_sifre, $kullanici_veri['sifre'])) {
        if ($yeni_sifre === $yeni_sifre_tekrar) {
            $yeni_sifre_hash = password_hash($yeni_sifre, PASSWORD_DEFAULT);
            $sifre_degistir = mysqli_query($baglan, "UPDATE kullanicilar SET sifre = '$yeni_sifre_hash' WHERE id = $k_id");
            
            if ($sifre_degistir) {
                $mesaj = "Şifreniz güvenli bir şekilde değiştirildi!";
                $mesaj_tur = "success";
            }
        } else {
            $mesaj = "Yeni şifreleriniz birbiriyle uyuşmuyor!";
            $mesaj_tur = "warning";
        }
    } else {
        $mesaj = "Eski şifrenizi yanlış girdiniz!";
        $mesaj_tur = "danger";
    }
}

// SAYFA YÜKLENİRKEN KULLANICI BİLGİLERİNİ ÇEK
$kullanici_sorgu = mysqli_query($baglan, "SELECT * FROM kullanicilar WHERE id = $k_id");
$k = mysqli_fetch_assoc($kullanici_sorgu);

// Sepet Sayacı (Navbar için)
$sepet_sayisi = 0;
$sepet_sorgu = mysqli_query($baglan, "SELECT SUM(adet) as toplam FROM sepet WHERE kullanici_id = $k_id");
if($sepet_sorgu){
    $sepet_sonuc = mysqli_fetch_assoc($sepet_sorgu);
    $sepet_sayisi = $sepet_sonuc['toplam'] ? $sepet_sonuc['toplam'] : 0;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hesap Ayarları | İklimDeposu</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --ana-renk: #1a508b; 
            --ikincil-renk: #ff7b54; 
            --acik-bg: #f4f7f6;
            --shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        body { background-color: var(--acik-bg); font-family: 'Poppins', sans-serif; }
        
        /* Navbar Tasarımı (Index ile Aynı Stabil Yapı) */
        .navbar { background: var(--ana-renk) !important; border-bottom: 5px solid var(--ikincil-renk); padding: 1.5rem 0; }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 2rem; letter-spacing: -1px; }
        .nav-link { font-weight: 600; color: rgba(255,255,255,0.9) !important; }
        
        /* Profil Layout */
        .profile-wrapper { margin-top: 60px; margin-bottom: 100px; }
        .profile-card { background: #fff; border-radius: 30px; box-shadow: var(--shadow); border: none; overflow: hidden; }
        
        /* Dinamik Avatar Avatar */
        .avatar-circle {
            width: 120px; height: 120px; background: linear-gradient(135deg, var(--ana-renk), var(--ikincil-renk));
            color: #fff; font-size: 3rem; font-weight: 800; font-family: 'Montserrat', sans-serif;
            display: flex; align-items: center; justify-content: center; border-radius: 50%;
            margin: 0 auto 20px; border: 5px solid #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .profile-sidebar { background: #f8fcfb; padding: 40px 20px; text-align: center; border-right: 1px solid #eee; height: 100%; }
        .profile-name { font-weight: 800; color: var(--ana-renk); font-size: 1.3rem; }
        .profile-role { background: rgba(255, 123, 84, 0.1); color: var(--ikincil-renk); padding: 5px 15px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; display: inline-block; margin-top: 10px;}

        /* Sekmeler (Tabs) */
        .nav-pills .nav-link { color: #555; font-weight: 600; border-radius: 15px; padding: 12px 25px; transition: 0.3s; }
        .nav-pills .nav-link.active { background: var(--ana-renk); color: #fff; box-shadow: 0 5px 15px rgba(26, 80, 139, 0.3); }
        .nav-pills .nav-link:hover:not(.active) { background: #eef2f5; }

        /* Form Elemanları */
        .form-label { font-weight: 600; color: #444; font-size: 0.9rem; margin-bottom: 8px; }
        .form-control { border-radius: 15px; padding: 12px 20px; border: 2px solid #e1e5ea; font-size: 0.95rem; transition: 0.3s; background: #fcfcfc;}
        .form-control:focus { border-color: var(--ana-renk); box-shadow: none; background: #fff; }
        
        .btn-save { background: var(--ikincil-renk); color: #fff; font-weight: 700; border-radius: 50px; padding: 12px 30px; transition: 0.3s; border: none; }
        .btn-save:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(255, 123, 84, 0.3); background: #e66a45; color:#fff;}
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-snowflake me-2"></i>İKLİM<span style="color: var(--ikincil-renk);">DEPOSU</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navContent">
                <ul class="navbar-nav align-items-center gap-4">
                    <li class="nav-item">
                        <a href="sepetim.php" class="nav-link position-relative p-2">
                            <i class="fa-solid fa-cart-shopping fa-xl"></i>
                            <?php if($sepet_sayisi > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-lg">
                                    <?php echo $sepet_sayisi; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn btn-outline-light rounded-pill px-4 text-white" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle me-2"></i> <?php echo explode(' ', $_SESSION['kullanici_ad'])[0]; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-3 rounded-4">
                            <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                                <li><a class="dropdown-item fw-bold text-primary mb-2" href="admin.php"><i class="fa-solid fa-gauge me-2"></i>Admin Paneli</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item py-2" href="siparislerim.php"><i class="fa-solid fa-box-open me-2"></i>Siparişlerim</a></li>
                            <li><a class="dropdown-item py-2 active" href="profil.php"><i class="fa-solid fa-user-gear me-2"></i>Hesap Ayarları</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger py-2" href="cikis.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Güvenli Çıkış</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container profile-wrapper">
        
        <?php if($mesaj != ""): ?>
            <div class="alert alert-<?php echo $mesaj_tur; ?> alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                <i class="fa-solid <?php echo $mesaj_tur == 'success' ? 'fa-check-circle' : 'fa-triangle-exclamation'; ?> me-2"></i> 
                <strong>Bilgi:</strong> <?php echo $mesaj; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="profile-card row g-0">
            <div class="col-md-4 profile-sidebar">
                <div class="avatar-circle">
                    <?php echo mb_strtoupper(mb_substr($k['kullanici_ad'], 0, 1, 'UTF-8'), 'UTF-8'); ?>
                </div>
                <h4 class="profile-name"><?php echo htmlspecialchars($k['kullanici_ad']); ?></h4>
                <div class="profile-role">
                    <?php echo $k['rol'] == 'admin' ? '<i class="fa-solid fa-crown me-1"></i> Yönetici' : '<i class="fa-solid fa-user-check me-1"></i> Onaylı Üye'; ?>
                </div>
                
                <hr class="my-4 opacity-10">
                
                <div class="nav flex-column nav-pills text-start gap-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-bilgiler" type="button">
                        <i class="fa-regular fa-id-card me-2"></i> Kişisel Bilgiler
                    </button>
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-sifre" type="button">
                        <i class="fa-solid fa-shield-halved me-2"></i> Şifre Değiştir
                    </button>
                    <a href="siparislerim.php" class="nav-link text-dark mt-3 border">
                        <i class="fa-solid fa-box me-2"></i> Siparişlerime Git
                    </a>
                </div>
            </div>

            <div class="col-md-8 p-5">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="tab-bilgiler" role="tabpanel">
                        <h3 class="fw-bold mb-4" style="color: var(--koyu-gri);">Hesap Detayları</h3>
                        <form action="profil.php" method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">Ad Soyad</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="fa-solid fa-user text-muted"></i></span>
                                        <input type="text" class="form-control border-start-0" name="kullanici_ad" value="<?php echo htmlspecialchars($k['kullanici_ad']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">E-Posta Adresi</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="fa-solid fa-envelope text-muted"></i></span>
                                        <input type="email" class="form-control border-start-0" name="eposta" value="<?php echo htmlspecialchars($k['eposta']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Telefon Numarası</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="fa-solid fa-phone text-muted"></i></span>
                                        <input type="text" class="form-control border-start-0" name="telefon" placeholder="05XX XXX XX XX" value="<?php echo isset($k['telefon']) ? htmlspecialchars($k['telefon']) : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Teslimat Adresi</label>
                                    <textarea class="form-control" name="adres" rows="3" placeholder="Siparişlerinizin gönderileceği açık adresi yazınız..."><?php echo isset($k['adres']) ? htmlspecialchars($k['adres']) : ''; ?></textarea>
                                </div>
                                <div class="col-12 text-end mt-4">
                                    <button type="submit" name="bilgi_guncelle" class="btn btn-save px-5"><i class="fa-solid fa-floppy-disk me-2"></i> Bilgileri Kaydet</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-sifre" role="tabpanel">
                        <h3 class="fw-bold mb-4" style="color: var(--koyu-gri);">Güvenlik Ayarları</h3>
                        <form action="profil.php" method="POST">
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label">Mevcut Şifreniz</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-4"><i class="fa-solid fa-lock text-muted"></i></span>
                                        <input type="password" class="form-control border-start-0" name="eski_sifre" placeholder="Şu anki şifrenizi girin" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-primary">Yeni Şifre</label>
                                    <input type="password" class="form-control" name="yeni_sifre" placeholder="Yeni şifrenizi belirleyin" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-primary">Yeni Şifre (Tekrar)</label>
                                    <input type="password" class="form-control" name="yeni_sifre_tekrar" placeholder="Yeni şifrenizi doğrulayın" required>
                                </div>
                                <div class="col-12 text-end mt-4">
                                    <button type="submit" name="sifre_guncelle" class="btn btn-dark rounded-pill px-5 py-2 fw-bold"><i class="fa-solid fa-key me-2"></i> Şifreyi Güncelle</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>