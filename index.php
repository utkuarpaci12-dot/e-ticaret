<?php
/**
 * IKLIMDEPOSU - Profesyonel E-Ticaret Sistemi
 */
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
require_once("baglan.php"); 

$sepet_sayisi = 0;
$favori_sayisi = 0;
$k_id = isset($_SESSION['kullanici_id']) ? $_SESSION['kullanici_id'] : 0;
$session_id = session_id(); // Misafir kimliği

// 1. DİNAMİK SEPET KONTROLÜ (ÜYE VEYA MİSAFİR)
if ($k_id > 0) {
    $sepet_sorgu = mysqli_query($baglan, "SELECT SUM(adet) as toplam FROM sepet WHERE kullanici_id = $k_id");
    $favori_sorgu = mysqli_query($baglan, "SELECT id FROM favoriler WHERE kullanici_id = $k_id");
    if($favori_sorgu) $favori_sayisi = mysqli_num_rows($favori_sorgu);
} else {
    // Misafir sepeti
    $sepet_sorgu = mysqli_query($baglan, "SELECT SUM(adet) as toplam FROM sepet WHERE session_id = '$session_id'");
}

if($sepet_sorgu){
    $sepet_sonuc = mysqli_fetch_assoc($sepet_sorgu);
    $sepet_sayisi = $sepet_sonuc['toplam'] ? $sepet_sonuc['toplam'] : 0;
}

// 2. VERİ GRUPLANDIRMA
$indirimli_urunler = mysqli_query($baglan, "SELECT * FROM `ürünler` WHERE indirim_durumu = 1 ORDER BY id DESC LIMIT 8");
$kombiler = mysqli_query($baglan, "SELECT * FROM `ürünler` WHERE kategori = 'kombi' AND indirim_durumu = 0 ORDER BY id DESC LIMIT 8");
$klimalar = mysqli_query($baglan, "SELECT * FROM `ürünler` WHERE kategori = 'klima' AND indirim_durumu = 0 ORDER BY id DESC LIMIT 8");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="İklimDeposu - Adıyaman ve çevresi için en uygun fiyatlı, garantili kombi ve klima çözümleri.">
    <title>İklimDeposu | Utku Arpacı - Profesyonel Isı Çözümleri</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --ana-renk: #1a508b; 
            --ikincil-renk: #ff7b54; 
            --klima-mavi: #00d2ff;
            --indirim-kirmizi: #e74c3c;
            --koyu-gri: #2c3e50;
            --acik-bg: #f4f7f6;
            --beyaz: #ffffff;
            --shadow: 0 15px 45px rgba(0,0,0,0.1);
        }
        
        html { scroll-behavior: smooth; }
        body { background-color: var(--acik-bg); font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        
        /* Navbar ve Menü Detayları */
        .navbar { background: var(--ana-renk) !important; border-bottom: 5px solid var(--ikincil-renk); padding: 1.5rem 0; transition: 0.5s; }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 2.2rem; letter-spacing: -1.5px; }
        
        /* DÜZELTİLDİ: Kategori Menüsü Butonu */
        .btn-category-menu { 
            font-size: 1.8rem; 
            color: rgba(255,255,255,0.9); 
            transition: 0.3s ease; 
            background: none; 
            border: none; 
            cursor: pointer;
        }
        .btn-category-menu:hover { color: var(--ikincil-renk); transform: scale(1.1); }
        .btn-category-menu:focus { outline: none; }

        .search-container { position: relative; width: 100%; max-width: 550px; }
        .search-field { border-radius: 50px; border: none; padding: 15px 30px; font-size: 0.95rem; box-shadow: inset 0 2px 5px rgba(0,0,0,0.05); }
        .search-field:focus { box-shadow: 0 0 25px rgba(255,123,84,0.4); outline: none; }

        .nav-link { font-weight: 600; color: rgba(255,255,255,0.9) !important; transition: 0.3s ease; }
        .nav-link:hover { color: var(--ikincil-renk) !important; transform: translateY(-2px); }

        /* Gelişmiş Hero Slider Bileşeni */
        .main-hero { position: relative; height: 650px; background: #000; overflow: hidden; }
        .carousel-item { height: 650px; }
        .carousel-item img { object-fit: cover; height: 100%; width: 100%; opacity: 0.5; transition: transform 8s ease-in-out; }
        .carousel-item.active img { transform: scale(1.15); }
        
        .hero-caption-box { 
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.45); 
            padding: 60px; border-radius: 50px; 
            backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.15);
            width: 80%; max-width: 900px; text-align: center;
        }

        /* Bölüm Başlıkları ve Layout */
        .section-header { 
            font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 2rem;
            color: var(--koyu-gri); border-left: 12px solid var(--ana-renk); 
            padding-left: 25px; margin: 90px 0 50px; text-transform: uppercase;
        }
        .section-header.indirim { border-left-color: var(--indirim-kirmizi); color: var(--indirim-kirmizi); }
        .section-header.klima { border-left-color: var(--klima-mavi); }
        
        /* Profesyonel Ürün Kartı Tasarımı */
        .product-card { 
            border: none; border-radius: 35px; background: var(--beyaz); 
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1); 
            height: 100%; position: relative; overflow: hidden;
            display: flex; flex-direction: column; box-shadow: var(--shadow);
        }
        .product-card:hover { transform: translateY(-20px); box-shadow: 0 40px 80px rgba(0,0,0,0.15); }
        
        .promo-tag { 
            position: absolute; top: 25px; right: 25px; background: var(--indirim-kirmizi); color: white; 
            padding: 8px 22px; border-radius: 50px; font-weight: 900; font-size: 0.85rem; z-index: 10;
            box-shadow: 0 10px 20px rgba(231, 76, 60, 0.35);
        }

        /* Favori Kalp Butonu */
        .fav-btn {
            position: absolute; top: 25px; left: 25px; background: white; width: 45px; height: 45px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: #ccc; box-shadow: 0 5px 15px rgba(0,0,0,0.1); z-index: 10; transition: 0.3s; text-decoration: none;
        }
        .fav-btn:hover { transform: scale(1.1); color: #e74c3c; }
        .fav-btn.active { color: #e74c3c; }

        .img-container { height: 260px; background: #fcfcfc; display: flex; align-items: center; justify-content: center; padding: 35px; }
        .img-container img { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.6s ease; }
        .product-card:hover .img-container img { transform: scale(1.1) rotate(3deg); }

        .card-details { padding: 30px; flex-grow: 1; display: flex; flex-direction: column; }
        .product-name { font-weight: 700; color: var(--koyu-gri); font-size: 1.15rem; margin-bottom: 15px; min-height: 55px; }
        
        .price-current { color: var(--ana-renk); font-weight: 900; font-size: 1.7rem; letter-spacing: -1px; }
        .price-prev { text-decoration: line-through; color: #c0c0c0; font-size: 1rem; margin-bottom: -5px; }

        .buy-button { 
            border-radius: 50px; padding: 15px; font-weight: 800; 
            transition: 0.4s; text-transform: uppercase; letter-spacing: 1px;
            background: var(--ana-renk); color: #fff; border: none; margin-top: 20px;
        }
        .buy-button:hover { background: var(--ikincil-renk); color: #fff; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(255, 123, 84, 0.3); }

        /* Kurumsal "Neden Biz?" Alanı */
        .trust-section { background: var(--beyaz); padding: 100px 0; margin: 100px 0; border-radius: 60px; box-shadow: var(--shadow); }
        .trust-icon { 
            width: 90px; height: 90px; background: rgba(26, 80, 139, 0.08); 
            border-radius: 25px; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; color: var(--ana-renk); transition: 0.4s;
        }
        .trust-item:hover .trust-icon { background: var(--ana-renk); color: #fff; transform: scale(1.1); }

        /* Footer Kurumsal Tasarım */
        footer { background: var(--koyu-gri); color: #f0f0f0; padding: 120px 0 50px; }
        .footer-logo-text { font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 2.5rem; color: #fff; text-decoration: none; }
        .footer-head { color: var(--ikincil-renk); font-weight: 800; margin-bottom: 35px; text-transform: uppercase; letter-spacing: 2px; }
        .footer-nav-link { color: #bbbbbb; text-decoration: none; transition: 0.3s; display: block; margin-bottom: 15px; font-size: 0.95rem; }
        .footer-nav-link:hover { color: var(--ikincil-renk); padding-left: 12px; }

        /* Yüzen Ekstra Butonlar */
        .floating-whatsapp {
            position: fixed; bottom: 30px; left: 30px; background-color: #25d366; color: #fff;
            border-radius: 50px; padding: 12px 25px; font-size: 1.5rem; box-shadow: var(--shadow); z-index: 1000; transition: 0.3s; display: flex; align-items: center; text-decoration: none;
        }
        .floating-whatsapp:hover { background-color: #128c7e; color: #fff; transform: translateY(-5px); }
        .floating-whatsapp span { font-size: 1.1rem; font-weight: 600; margin-left: 10px; font-family: 'Poppins', sans-serif; }

        .scroll-to-top {
            position: fixed; bottom: 30px; right: 30px; background-color: var(--ana-renk); color: #fff;
            width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; box-shadow: var(--shadow); z-index: 1000; transition: 0.3s; opacity: 0; pointer-events: none; text-decoration: none; border: none;
        }
        .scroll-to-top.show { opacity: 1; pointer-events: auto; }
        .scroll-to-top:hover { background-color: var(--ikincil-renk); color: #fff; transform: translateY(-5px); }
    </style>
</head>
<body>
    <div style="background:#ffc107;text-align:center;padding:6px;font-size:0.85rem;font-weight:600;">
    Demo proje: Bu site portföy amaçlıdır, siparişler gerçek değildir.
</div>

    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="kategoriMenu" aria-labelledby="kategoriMenuLabel">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold" id="kategoriMenuLabel"><i class="fa-solid fa-list me-2 text-warning"></i> Kategoriler</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="list-group list-group-flush mt-2">
                <a href="#indirimli" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 fw-bold kategori-link">
                    <i class="fa-solid fa-tags text-danger me-3 fs-5"></i> Günün Dev Fırsatları
                </a>
                <a href="#kombiler" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 fw-bold kategori-link">
                    <i class="fa-solid fa-fire text-warning me-3 fs-5"></i> Kombi Sistemleri
                </a>
                <a href="#klimalar" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 fw-bold kategori-link">
                    <i class="fa-solid fa-wind text-info me-3 fs-5"></i> Klima Çözümleri
                </a>
            </div>
            <div class="p-4 mt-4 text-center">
                <p class="text-muted small">İklimDeposu güvencesiyle en iyi fiyatlar.</p>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
        <div class="container">
            
            <div class="d-flex align-items-center">
                <button class="btn-category-menu p-0 me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#kategoriMenu" aria-controls="kategoriMenu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <a class="navbar-brand m-0" href="index.php">
                    <i class="fa-solid fa-snowflake me-2"></i>İKLİM<span style="color: var(--ikincil-renk);">DEPOSU</span>
                </a>
            </div>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <div class="search-container mx-auto my-3 my-lg-0">
                    <form action="ara.php" method="GET">
                        <input type="text" class="form-control search-field shadow-none" name="q" placeholder="Ürün, kategori veya marka ismi ara...">
                        <button class="search-btn d-none" type="submit"></button>
                    </form>
                </div>

                <ul class="navbar-nav align-items-center gap-4">
                    <li class="nav-item">
                        <a href="favorilerim.php" class="nav-link position-relative p-2">
                            <i class="fa-solid fa-heart fa-xl"></i>
                            <?php if($favori_sayisi > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark shadow-lg border border-2 border-white">
                                    <?php echo $favori_sayisi; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="sepetim.php" class="nav-link position-relative p-2">
                            <i class="fa-solid fa-cart-shopping fa-xl"></i>
                            <?php if($sepet_sayisi > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-lg border border-2 border-white">
                                    <?php echo $sepet_sayisi; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <?php if(isset($_SESSION['kullanici_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn btn-outline-light rounded-pill px-4 text-white" href="#" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle me-2"></i> <?php echo explode(' ', $_SESSION['kullanici_ad'])[0]; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-2xl border-0 mt-3 p-3 rounded-4">
                                <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                                    <li><a class="dropdown-item fw-bold text-primary mb-2" href="admin.php"><i class="fa-solid fa-gauge me-2"></i>Admin Paneli</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item py-2" href="siparislerim.php"><i class="fa-solid fa-box-open me-2"></i>Siparişlerim</a></li>
                                <li><a class="dropdown-item py-2" href="profil.php"><i class="fa-solid fa-user-gear me-2"></i>Hesap Ayarları</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger py-2" href="cikis.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Güvenli Çıkış</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="login.php" class="btn btn-outline-light rounded-pill px-4 fw-bold shadow-sm">Giriş Yap</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div id="mainHero" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.pexels.com/photos/7568398/pexels-photo-7568398.jpeg" class="d-block w-100">
                <div class="hero-caption-box shadow-lg">
                    <h1 class="display-3 fw-black text-white">KIŞA ÖZEL KONFOR</h1>
                    <p class="lead text-white-50 fs-4 mb-5">Yoğuşmalı kombi modellerinde %30'a varan enerji tasarrufu ve montaj desteği.</p>
                    <a href="#kombiler" class="btn btn-warning btn-lg rounded-pill px-5 py-3 fw-bold shadow-2xl">İNCELEMEYE BAŞLA</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        
        <h2 class="section-header indirim" id="indirimli"><i class="fa-solid fa-tags me-3"></i>Günün Dev Fırsatları</h2>
        <div class="row g-4 mb-5">
            <?php if($indirimli_urunler && mysqli_num_rows($indirimli_urunler) > 0): ?>
                <?php while($u = mysqli_fetch_assoc($indirimli_urunler)): ?>
                    <div class="col-12 col-md-4 col-lg-3">
                        <div class="product-card">
                            <?php 
                            // Favori Kontrolü
                            $is_fav = false;
                            if($k_id > 0){
                                $f_check = mysqli_query($baglan, "SELECT id FROM favoriler WHERE kullanici_id = $k_id AND urun_id = ".$u['id']);
                                if(mysqli_num_rows($f_check) > 0) $is_fav = true;
                            }
                            ?>
                            <a href="favori_ekle.php?id=<?php echo $u['id']; ?>" class="fav-btn <?php echo $is_fav ? 'active' : ''; ?>">
                                <i class="fa-<?php echo $is_fav ? 'solid' : 'regular'; ?> fa-heart"></i>
                            </a>
                            
                            <div class="promo-tag">SEZON FIRSATI</div>
                            <div class="img-container">
                                <img src="resimler/<?php echo $u['resim']; ?>" alt="İndirim">
                            </div>
                            <div class="card-details text-center">
                                <h6 class="product-name"><?php echo htmlspecialchars($u["urun_adi"]); ?></h6>
                                <div class="mt-auto">
                                    <div class="price-prev"><?php echo number_format($u["fiyat"]*1.3, 0, ',', '.'); ?> TL</div>
                                    <div class="price-current text-danger mb-2"><?php echo number_format($u["fiyat"], 0, ',', '.'); ?> TL</div>
                                    <a href="sepet_ekle.php?id=<?php echo $u['id']; ?>" class="btn buy-button btn-danger w-100 shadow-sm">
                                        SEPETE EKLE
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-light text-center py-4 border-1 border-danger shadow-sm rounded-4 text-danger">
                        <i class="fa-solid fa-stopwatch fa-2x mb-3"></i><br>
                        <strong>Şu an aktif bir indirim bulunmuyor.</strong> Fırsatlar için takipte kalın!
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <h2 class="section-header" id="kombiler"><i class="fa-solid fa-fire text-danger me-3"></i>Kombi Sistemleri</h2>
        <div class="row g-4 mb-5">
            <?php if($kombiler && mysqli_num_rows($kombiler) > 0): ?>
                <?php while($u = mysqli_fetch_assoc($kombiler)): ?>
                    <div class="col-12 col-md-4 col-lg-3">
                        <div class="product-card">
                            <?php 
                            $is_fav = false;
                            if($k_id > 0){
                                $f_check = mysqli_query($baglan, "SELECT id FROM favoriler WHERE kullanici_id = $k_id AND urun_id = ".$u['id']);
                                if(mysqli_num_rows($f_check) > 0) $is_fav = true;
                            }
                            ?>
                            <a href="favori_ekle.php?id=<?php echo $u['id']; ?>" class="fav-btn <?php echo $is_fav ? 'active' : ''; ?>">
                                <i class="fa-<?php echo $is_fav ? 'solid' : 'regular'; ?> fa-heart"></i>
                            </a>
                            
                            <div class="img-container">
                                <img src="resimler/<?php echo $u['resim']; ?>" alt="Kombi">
                            </div>
                            <div class="card-details text-center">
                                <h6 class="product-name"><?php echo htmlspecialchars($u["urun_adi"]); ?></h6>
                                <div class="mt-auto">
                                    <div class="price-current mb-2"><?php echo number_format($u["fiyat"], 0, ',', '.'); ?> TL</div>
                                    <a href="sepet_ekle.php?id=<?php echo $u['id']; ?>" class="btn buy-button w-100">
                                        SEPETE EKLE
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-4 border-0 shadow-sm rounded-4">
                        <i class="fa-solid fa-box-open fa-2x mb-3 text-muted"></i><br>
                        Yeni sezon kombi modellerimiz stoklarımıza eklenmektedir.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="trust-section">
            <div class="container text-center">
                <h2 class="fw-bold mb-5">Neden İklim Deposu'nu Seçmelisiniz?</h2>
                <div class="row g-5">
                    <div class="col-md-4 trust-item">
                        <div class="trust-icon mx-auto"><i class="fa-solid fa-truck-fast fa-3x"></i></div>
                        <h5 class="fw-bold">Aynı Gün Sevkiyat</h5>
                        <p class="text-muted px-4">Siparişleriniz en hızlı şekilde kargoya teslim edilir.</p>
                    </div>
                    <div class="col-md-4 trust-item">
                        <div class="trust-icon mx-auto"><i class="fa-solid fa-shield-halved fa-3x"></i></div>
                        <h5 class="fw-bold">Resmi Garanti</h5>
                        <p class="text-muted px-4">Tüm ürünlerimiz 2 yıl yetkili servis garantisindedir.</p>
                    </div>
                    <div class="col-md-4 trust-item">
                        <div class="trust-icon mx-auto"><i class="fa-solid fa-screwdriver-wrench fa-3x"></i></div>
                        <h5 class="fw-bold">Ücretsiz Keşif</h5>
                        <p class="text-muted px-4">Eviniz için en uygun cihazı uzmanlarımızla belirleyin.</p>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-header klima" id="klimalar"><i class="fa-solid fa-wind text-info me-3"></i>Klima Çözümleri</h2>
        <div class="row g-4">
            <?php if($klimalar && mysqli_num_rows($klimalar) > 0): ?>
                <?php while($u = mysqli_fetch_assoc($klimalar)): ?>
                    <div class="col-12 col-md-4 col-lg-3">
                        <div class="product-card">
                            <?php 
                            $is_fav = false;
                            if($k_id > 0){
                                $f_check = mysqli_query($baglan, "SELECT id FROM favoriler WHERE kullanici_id = $k_id AND urun_id = ".$u['id']);
                                if(mysqli_num_rows($f_check) > 0) $is_fav = true;
                            }
                            ?>
                            <a href="favori_ekle.php?id=<?php echo $u['id']; ?>" class="fav-btn <?php echo $is_fav ? 'active' : ''; ?>">
                                <i class="fa-<?php echo $is_fav ? 'solid' : 'regular'; ?> fa-heart"></i>
                            </a>
                            
                            <div class="img-container">
                                <img src="resimler/<?php echo $u['resim']; ?>" alt="Klima">
                            </div>
                            <div class="card-details text-center">
                                <h6 class="product-name"><?php echo htmlspecialchars($u["urun_adi"]); ?></h6>
                                <div class="mt-auto">
                                    <div class="price-current mb-2"><?php echo number_format($u["fiyat"], 0, ',', '.'); ?> TL</div>
                                    <a href="sepet_ekle.php?id=<?php echo $u['id']; ?>" class="btn buy-button w-100">
                                        SEPETE EKLE
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center py-4 border-0 shadow-sm rounded-4">
                        <i class="fa-solid fa-box-open fa-2x mb-3 text-muted"></i><br>
                        Yeni sezon klima modellerimiz stoklarımıza eklenmektedir.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="https://wa.me/905550000000" target="_blank" class="floating-whatsapp">
        <i class="fa-brands fa-whatsapp"></i>
        <span>Canlı Destek</span>
    </a>
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="scroll-to-top" id="scrollTopBtn">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 text-center text-lg-start">
                    <a href="index.php" class="footer-logo-text d-block mb-4">
                        İKLİM<span class="text-warning">DEPOSU</span>
                    </a>
                    <p class="opacity-75 pe-lg-5">2016'dan beri ısıtma ve soğutma sektöründe Adıyaman ve çevre illere hizmet vermekteyiz. Güvenilir alışverişin tek adresi.</p>
                    <div class="d-flex justify-content-center justify-content-lg-start mt-4">
                        <i class="fa-brands fa-cc-visa fa-3x me-3 opacity-50"></i>
                        <i class="fa-brands fa-cc-mastercard fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-head">HIZLI MENÜ</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-nav-link">Hakkımızda</a></li>
                        <li><a href="#" class="footer-nav-link">Sıkça Sorulan Sorular</a></li>
                        <li><a href="#" class="footer-nav-link">Kullanım Şartları</a></li>
                        <li><a href="#" class="footer-nav-link">İade Politikası</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-head">İLETİŞİM BİLGİSİ</h5>
                    <p class="small mb-3"><i class="fa-solid fa-location-dot me-3 text-warning"></i> Kahta, Adıyaman, Türkiye</p>
                    <p class="small mb-3"><i class="fa-solid fa-phone-volume me-3 text-warning"></i> +90 555 000 00 00</p>
                    <p class="small mb-3"><i class="fa-solid fa-envelope-open-text me-3 text-warning"></i> demo@example.com</p>
                </div>
                <div class="col-lg-2">
                    <h5 class="footer-head">SOSYAL</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white opacity-75"><i class="fa-brands fa-facebook fa-2xl"></i></a>
                        <a href="#" class="text-white opacity-75"><i class="fa-brands fa-instagram fa-2xl"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4 opacity-25">
            <div class="text-center small opacity-50">
               © 2026 İklimDeposu | Demo e-ticaret projesi, gerçek bir satış yapılmamaktadır. | Utku Arpacı
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // 1. Sayfa aşağı kaydıkça beliren Yukarı Çık butonu
        window.addEventListener('scroll', function() {
            var scrollBtn = document.getElementById('scrollTopBtn');
            if (window.scrollY > 400) scrollBtn.classList.add('show');
            else scrollBtn.classList.remove('show');
        });

        // 2. Kategori Menüsünden (Offcanvas) tıklama işlemi
        document.addEventListener('DOMContentLoaded', function() {
            var kategoriLinkleri = document.querySelectorAll('.kategori-link');
            
            kategoriLinkleri.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault(); // Sayfanın anında (kötü şekilde) atlamasını engeller
                    
                    var targetId = this.getAttribute('href');
                    var targetElement = document.querySelector(targetId);
                    
                    // Menüyü kodla düzgünce kapatıyoruz
                    var offcanvasElement = document.getElementById('kategoriMenu');
                    var bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
                    if (bsOffcanvas) {
                        bsOffcanvas.hide();
                    }
                    
                    // Menü kapanırken aynı anda sayfayı ilgili başlığa "yapışkan menü" payı bırakarak kaydırıyoruz
                    if (targetElement) {
                        setTimeout(function() {
                            var navbarHeight = 100; // Üstteki menünün yüksekliği (başlığın üstünü örtmesin diye)
                            var elementPosition = targetElement.getBoundingClientRect().top;
                            var offsetPosition = elementPosition + window.pageYOffset - navbarHeight;
            
                            window.scrollTo({
                                top: offsetPosition,
                                behavior: "smooth"
                            });
                        }, 300); // Menünün kapanma animasyonunun süresi
                    }
                });
            });
        });
    </script>
</body>
</html>