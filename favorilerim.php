<?php
/**
 * IKLIMDEPOSU - Şık Favorilerim Sayfası
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// Giriş kontrolü
if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

$k_id = $_SESSION['kullanici_id'];

// Favori ürünleri çek (Join ile ürün detaylarını alıyoruz)
$sorgu = mysqli_query($baglan, "
    SELECT f.id as fav_id, u.* FROM favoriler f 
    INNER JOIN ürünler u ON f.urun_id = u.id 
    WHERE f.kullanici_id = $k_id 
    ORDER BY f.id DESC
");

// Navbar sepet sayacı için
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
    <title>Favorilerim | İklimDeposu</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --ana-renk: #1a508b;
            --ikincil-renk: #ff7b54;
            --arka-plan: #f8fafc;
            --beyaz: #ffffff;
        }

        body { 
            background-color: var(--arka-plan); 
            font-family: 'Poppins', sans-serif; 
            color: #334155;
        }

        /* Navbar Tasarımı (Ana sayfa ile uyumlu) */
        .navbar { 
            background: var(--ana-renk) !important; 
            border-bottom: 4px solid var(--ikincil-renk); 
            padding: 1.2rem 0; 
        }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 1.8rem; }

        /* Başlık Alanı */
        .page-header {
            padding: 60px 0 40px;
            background: linear-gradient(to bottom, #fff, var(--arka-plan));
            margin-bottom: 20px;
        }
        .title-box h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            color: var(--ana-renk);
            margin: 0;
        }

        /* Ürün Kartı Tasarımı */
        .fav-card {
            background: var(--beyaz);
            border: none;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .fav-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 35px rgba(0,0,0,0.1);
        }

        /* Kart Üstü Kaldır Butonu */
        .remove-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: #ef4444;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            transition: 0.3s;
            z-index: 5;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .remove-btn:hover {
            background: #ef4444;
            color: white;
            transform: rotate(90deg);
        }

        .img-box {
            height: 220px;
            background: #fdfdfd;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .img-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: 0.5s;
        }
        .fav-card:hover .img-box img { transform: scale(1.08); }

        .details-box {
            padding: 25px;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .product-title {
            font-weight: 700;
            font-size: 1rem;
            color: #1e293b;
            margin-bottom: 12px;
            line-height: 1.4;
            min-height: 2.8em;
        }
        .product-price {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--ana-renk);
            margin-bottom: 20px;
        }

        /* Aksiyon Butonu */
        .btn-add-cart {
            background: var(--ana-renk);
            color: white;
            border-radius: 15px;
            padding: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: 0.3s;
            border: none;
            width: 100%;
            text-decoration: none;
            display: block;
        }
        .btn-add-cart:hover {
            background: var(--ikincil-renk);
            color: white;
            box-shadow: 0 8px 20px rgba(255, 123, 84, 0.3);
        }

        /* Boş Durum Tasarımı */
        .empty-state {
            padding: 100px 0;
            text-align: center;
        }
        .empty-icon {
            font-size: 5rem;
            color: #cbd5e1;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-snowflake me-2"></i>İKLİM<span style="color: var(--ikincil-renk);">DEPOSU</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="sepetim.php" class="nav-link position-relative text-white me-3">
                    <i class="fa-solid fa-cart-shopping fa-lg"></i>
                    <?php if($sepet_sayisi > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white">
                            <?php echo $sepet_sayisi; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold shadow-sm d-none d-md-block">
                    <i class="fa-solid fa-house me-2"></i>Vitrine Dön
                </a>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 title-box">
                    <h1><i class="fa-solid fa-heart text-danger me-3"></i>Beğendiğim Ürünler</h1>
                    <p class="text-muted mt-2">Daha sonra satın almak için kaydettiğiniz tüm ürünler burada.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-white text-primary border px-4 py-2 rounded-pill fs-6 shadow-sm">
                        <?php echo mysqli_num_rows($sorgu); ?> Ürün Kayıtlı
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <?php if(mysqli_num_rows($sorgu) > 0): ?>
                <?php while($u = mysqli_fetch_assoc($sorgu)): ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="fav-card">
                            <a href="favori_ekle.php?id=<?php echo $u['id']; ?>" class="remove-btn" title="Listeden Kaldır">
                                <i class="fa-solid fa-xmark"></i>
                            </a>

                            <div class="img-box">
                                <img src="resimler/<?php echo $u['resim']; ?>" alt="Ürün Görseli">
                            </div>

                            <div class="details-box">
                                <h6 class="product-title"><?php echo htmlspecialchars($u['urun_adi']); ?></h6>
                                <div class="product-price"><?php echo number_format($u['fiyat'], 0, ',', '.'); ?> TL</div>
                                
                                <div class="mt-auto">
                                    <a href="sepet_ekle.php?id=<?php echo $u['id']; ?>" class="btn-add-cart">
                                        <i class="fa-solid fa-cart-plus me-2"></i> Sepete Ekle
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fa-regular fa-heart-circle-xmark"></i></div>
                        <h3 class="fw-bold text-muted">Favori listeniz şu an boş</h3>
                        <p class="text-secondary mb-4">Henüz kalbinizi çalan bir ürün bulamadınız mı?</p>
                        <a href="index.php" class="btn btn-primary rounded-pill px-5 py-3 fw-bold" style="background: var(--ana-renk); border:none;">
                            Keşfe Çıkalım
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>