<?php
/**
 * IKLIMDEPOSU - Akıllı Filtrelemeli Arama Sonuçları Sayfası
 */
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("baglan.php"); 

// 1. DİNAMİK SEPET VE FAVORİ KONTROLÜ
$sepet_sayisi = 0;
$favori_sayisi = 0;
$k_id = isset($_SESSION['kullanici_id']) ? $_SESSION['kullanici_id'] : 0;
$session_id = session_id();

if ($k_id > 0) {
    $sepet_sorgu = mysqli_query($baglan, "SELECT SUM(adet) as toplam FROM sepet WHERE kullanici_id = $k_id");
    $favori_sorgu = mysqli_query($baglan, "SELECT id FROM favoriler WHERE kullanici_id = $k_id");
    if($favori_sorgu) $favori_sayisi = mysqli_num_rows($favori_sorgu);
} else {
    $sepet_sorgu = mysqli_query($baglan, "SELECT SUM(adet) as toplam FROM sepet WHERE session_id = '$session_id'");
}
if($sepet_sorgu){
    $sepet_sonuc = mysqli_fetch_assoc($sepet_sorgu);
    $sepet_sayisi = $sepet_sonuc['toplam'] ? $sepet_sonuc['toplam'] : 0;
}

// 2. ARAMA VE FİLTRELEME MANTIĞI
$aranan_kelime = isset($_GET['q']) ? mysqli_real_escape_string($baglan, trim($_GET['q'])) : '';
$filtre_siralama = isset($_GET['siralama']) ? $_GET['siralama'] : 'yeni';
$filtre_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$filtre_indirim = isset($_GET['indirim']) ? 1 : 0;

$arama_sorgu = null;

// Sadece arama kelimesi varsa veya filtre seçilmişse sorguyu çalıştır
if (!empty($aranan_kelime) || !empty($filtre_kategori) || $filtre_indirim == 1) {
    
    // Temel WHERE Şartı (Eğer kelime girildiyse isme veya kategoriye bak)
    $where_sql = "WHERE 1=1";
    if (!empty($aranan_kelime)) {
        $where_sql .= " AND (urun_adi LIKE '%$aranan_kelime%' OR kategori LIKE '%$aranan_kelime%')";
    }

    // Kategori Filtresi (Klima veya Kombi)
    if ($filtre_kategori == 'klima') {
        $where_sql .= " AND kategori = 'Klima'";
    } elseif ($filtre_kategori == 'kombi') {
        $where_sql .= " AND kategori = 'Kombi'";
    }

    // İndirim Filtresi
    if ($filtre_indirim == 1) {
        $where_sql .= " AND indirim_durumu = 1";
    }

    // Sıralama Filtresi
    $order_sql = "ORDER BY id DESC"; // Varsayılan: En Yeniler
    if ($filtre_siralama == 'artan') {
        $order_sql = "ORDER BY fiyat ASC";
    } elseif ($filtre_siralama == 'azalan') {
        $order_sql = "ORDER BY fiyat DESC";
    }

    // Nihai Sorguyu Birleştir ve Çalıştır
    $tam_sorgu = "SELECT * FROM `ürünler` $where_sql $order_sql";
    $arama_sorgu = mysqli_query($baglan, $tam_sorgu);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arama Sonuçları | İklimDeposu</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --ana-renk: #1a508b; 
            --ikincil-renk: #ff7b54; 
            --indirim-kirmizi: #e74c3c;
            --koyu-gri: #2c3e50;
            --acik-bg: #f4f7f6;
            --beyaz: #ffffff;
            --shadow: 0 15px 45px rgba(0,0,0,0.08);
        }
        
        body { background-color: var(--acik-bg); font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        
        /* Navbar */
        .navbar { background: var(--ana-renk) !important; border-bottom: 5px solid var(--ikincil-renk); padding: 1.5rem 0; }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 2.2rem; letter-spacing: -1.5px; }
        .btn-category-menu { font-size: 1.8rem; color: rgba(255,255,255,0.9); background: none; border: none; cursor: pointer; transition: 0.3s; }
        .btn-category-menu:hover { color: var(--ikincil-renk); transform: scale(1.1); }
        .search-container { position: relative; width: 100%; max-width: 550px; }
        .search-field { border-radius: 50px; border: none; padding: 15px 30px; font-size: 0.95rem; }
        .nav-link { font-weight: 600; color: rgba(255,255,255,0.9) !important; transition: 0.3s; }
        .nav-link:hover { color: var(--ikincil-renk) !important; transform: translateY(-2px); }

        /* Filtre Alanı Tasarımı */
        .filter-sidebar {
            background: var(--beyaz); border-radius: 20px; padding: 25px; box-shadow: var(--shadow); position: sticky; top: 110px;
        }
        .filter-title { font-weight: 800; font-size: 1.2rem; color: var(--koyu-gri); border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 20px; }
        .filter-group { margin-bottom: 25px; }
        .filter-subtitle { font-weight: 600; font-size: 0.95rem; color: var(--ana-renk); margin-bottom: 10px; display: block; }
        
        /* Özel Radio ve Checkbox Tasarımı */
        .form-check-input:checked { background-color: var(--ikincil-renk); border-color: var(--ikincil-renk); }
        .form-select { border-radius: 10px; border-color: #e0e0e0; font-size: 0.9rem; padding: 10px 15px; }
        .form-select:focus { border-color: var(--ikincil-renk); box-shadow: 0 0 0 0.25rem rgba(255, 123, 84, 0.25); }

        /* Ürün Kartı */
        .product-card { 
            border: none; border-radius: 25px; background: var(--beyaz); transition: all 0.4s; height: 100%; position: relative; display: flex; flex-direction: column; box-shadow: var(--shadow);
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .promo-tag { position: absolute; top: 20px; right: 20px; background: var(--indirim-kirmizi); color: white; padding: 5px 15px; border-radius: 50px; font-weight: 800; font-size: 0.8rem; z-index: 10; }
        .fav-btn { position: absolute; top: 20px; left: 20px; background: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ccc; box-shadow: 0 5px 15px rgba(0,0,0,0.1); z-index: 10; transition: 0.3s; text-decoration: none; }
        .fav-btn:hover, .fav-btn.active { color: var(--indirim-kirmizi); transform: scale(1.1); }
        .img-container { height: 220px; display: flex; align-items: center; justify-content: center; padding: 20px; background: #fcfcfc; border-radius: 25px 25px 0 0; }
        .img-container img { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.5s; }
        .product-card:hover .img-container img { transform: scale(1.08); }
        .card-details { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; text-align: center; }
        .product-name { font-weight: 700; color: var(--koyu-gri); font-size: 1.05rem; margin-bottom: 10px; min-height: 48px; }
        .price-current { color: var(--ana-renk); font-weight: 800; font-size: 1.5rem; letter-spacing: -0.5px; }
        .price-prev { text-decoration: line-through; color: #a0a0a0; font-size: 0.9rem; margin-bottom: -5px; }
        .buy-button { border-radius: 50px; padding: 12px; font-weight: 700; transition: 0.3s; background: var(--ana-renk); color: #fff; border: none; margin-top: 15px; }
        .buy-button:hover { background: var(--ikincil-renk); color: #fff; transform: translateY(-2px); }

    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
        <div class="container">
            <div class="d-flex align-items-center">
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
                        <input type="text" class="form-control search-field shadow-none" name="q" placeholder="Ürün, kategori veya marka ismi ara..." value="<?= htmlspecialchars($aranan_kelime) ?>">
                    </form>
                </div>

                <ul class="navbar-nav align-items-center gap-4">
                    <li class="nav-item">
                        <a href="favorilerim.php" class="nav-link position-relative p-2">
                            <i class="fa-solid fa-heart fa-xl"></i>
                            <?php if($favori_sayisi > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-2 border-white"><?php echo $favori_sayisi; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="sepetim.php" class="nav-link position-relative p-2">
                            <i class="fa-solid fa-cart-shopping fa-xl"></i>
                            <?php if($sepet_sayisi > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-2 border-white"><?php echo $sepet_sayisi; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php if(isset($_SESSION['kullanici_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn btn-outline-light rounded-pill px-4 text-white" href="#" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle me-2"></i> <?php echo explode(' ', $_SESSION['kullanici_ad'])[0]; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-3 rounded-4">
                                <?php if(isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                                    <li><a class="dropdown-item fw-bold text-primary mb-2" href="admin.php"><i class="fa-solid fa-gauge me-2"></i>Admin Paneli</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item py-2" href="siparislerim.php"><i class="fa-solid fa-box-open me-2"></i>Siparişlerim</a></li>
                                <li><a class="dropdown-item py-2" href="profil.php"><i class="fa-solid fa-user-gear me-2"></i>Hesap Ayarları</a></li>
                                <li><a class="dropdown-item text-danger py-2" href="cikis.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Çıkış Yap</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a href="login.php" class="btn btn-outline-light rounded-pill px-4 fw-bold shadow-sm">Giriş Yap</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        
        <?php if(!empty($aranan_kelime)): ?>
            <h3 class="fw-bold mb-4" style="color: var(--koyu-gri);">
                <i class="fa-solid fa-search text-warning me-2"></i> "<?= htmlspecialchars($aranan_kelime) ?>" için sonuçlar
            </h3>
        <?php else: ?>
            <h3 class="fw-bold mb-4" style="color: var(--koyu-gri);">
                <i class="fa-solid fa-filter text-warning me-2"></i> Filtrelenmiş Ürünler
            </h3>
        <?php endif; ?>

        <div class="row g-4">
            
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <h5 class="filter-title"><i class="fa-solid fa-sliders me-2"></i> Filtreler</h5>
                    
                    <form action="ara.php" method="GET" id="filtreForm">
                        
                        <input type="hidden" name="q" value="<?= htmlspecialchars($aranan_kelime) ?>">

                        <div class="filter-group">
                            <span class="filter-subtitle"><i class="fa-solid fa-arrow-down-a-z me-1"></i> Sıralama</span>
                            <select class="form-select shadow-none" name="siralama" onchange="document.getElementById('filtreForm').submit();">
                                <option value="yeni" <?= $filtre_siralama == 'yeni' ? 'selected' : '' ?>>En Yeniler</option>
                                <option value="artan" <?= $filtre_siralama == 'artan' ? 'selected' : '' ?>>Fiyat: Azdan Çoğa</option>
                                <option value="azalan" <?= $filtre_siralama == 'azalan' ? 'selected' : '' ?>>Fiyat: Çoktan Aza</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <span class="filter-subtitle"><i class="fa-solid fa-layer-group me-1"></i> Kategori Seçimi</span>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="kategori" id="katTumu" value="" onchange="document.getElementById('filtreForm').submit();" <?= empty($filtre_kategori) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="katTumu">Tüm Ürünler</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="kategori" id="katKlima" value="klima" onchange="document.getElementById('filtreForm').submit();" <?= $filtre_kategori == 'klima' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="katKlima">Sadece Klimalar</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kategori" id="katKombi" value="kombi" onchange="document.getElementById('filtreForm').submit();" <?= $filtre_kategori == 'kombi' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="katKombi">Sadece Kombiler</label>
                            </div>
                        </div>

                        <div class="filter-group mb-0">
                            <span class="filter-subtitle"><i class="fa-solid fa-tag me-1"></i> Fırsatlar</span>
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input" type="checkbox" role="switch" id="indirimSwitch" name="indirim" value="1" onchange="document.getElementById('filtreForm').submit();" <?= $filtre_indirim == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label text-danger fw-bold" for="indirimSwitch">Sadece İndirimdekiler</label>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row g-4">
                    <?php 
                    if(empty($aranan_kelime) && empty($filtre_kategori) && $filtre_indirim == 0): 
                    ?>
                        <div class="col-12">
                            <div class="alert alert-light text-center py-5 border rounded-4">
                                <i class="fa-solid fa-keyboard fa-3x mb-3 text-warning"></i><br>
                                <h5 class="fw-bold">Arama Yapın veya Filtre Seçin</h5>
                                <p class="text-muted">Sonuçları görmek için sol taraftan bir kategori seçebilir veya yukarıdan arama yapabilirsiniz.</p>
                            </div>
                        </div>
                    <?php 
                    elseif($arama_sorgu && mysqli_num_rows($arama_sorgu) > 0): 
                        while($u = mysqli_fetch_assoc($arama_sorgu)): 
                    ?>
                        <div class="col-12 col-md-6 col-xl-4">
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
                                
                                <?php if($u['indirim_durumu'] == 1): ?>
                                    <div class="promo-tag">İNDİRİM</div>
                                <?php endif; ?>
                                
                                <div class="img-container">
                                    <img src="resimler/<?php echo $u['resim']; ?>" alt="Ürün Resmi">
                                </div>
                                <div class="card-details">
                                    <h6 class="product-name"><?php echo htmlspecialchars($u["urun_adi"]); ?></h6>
                                    <div class="mt-auto">
                                        <?php if($u['indirim_durumu'] == 1): ?>
                                            <div class="price-prev"><?php echo number_format($u["fiyat"]*1.3, 0, ',', '.'); ?> TL</div>
                                            <div class="price-current text-danger mb-2"><?php echo number_format($u["fiyat"], 0, ',', '.'); ?> TL</div>
                                        <?php else: ?>
                                            <div class="price-current mb-2"><?php echo number_format($u["fiyat"], 0, ',', '.'); ?> TL</div>
                                        <?php endif; ?>
                                        
                                        <form action="sepet_ekle.php" method="POST">
                                            <input type="hidden" name="urun_id" value="<?php echo $u['id']; ?>">
                                            <button type="submit" class="btn buy-button w-100 shadow-sm"><i class="fa-solid fa-cart-plus me-2"></i> SEPETE EKLE</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <div class="col-12">
                            <div class="alert bg-white text-center py-5 border-0 shadow-sm rounded-4">
                                <i class="fa-solid fa-face-frown fa-3x mb-3 text-danger opacity-50"></i><br>
                                <h4 class="fw-bold">Eşleşen Ürün Bulunamadı</h4>
                                <p class="text-muted">Seçtiğiniz filtrelere veya aradığınız kelimeye ait bir ürünümüz kalmamış olabilir. Lütfen filtreleri temizleyerek tekrar deneyin.</p>
                                <a href="ara.php" class="btn btn-outline-danger mt-3 rounded-pill px-4 fw-bold">Filtreleri Temizle</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>