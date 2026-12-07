<?php
session_start();
require_once("baglan.php");

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: login.php");
    exit();
}

$k_id = $_SESSION['kullanici_id'];

// 1. AKTİF SİPARİŞLER (Hazırlanıyor veya Kargoda olanlar)
$aktif_sorgu = mysqli_query($baglan, "
    SELECT s.id as siparis_no, s.adet, s.toplam_fiyat, s.durum, s.tarih, u.urun_adi, u.resim 
    FROM siparisler s 
    INNER JOIN ürünler u ON s.urun_id = u.id 
    WHERE s.kullanici_id = $k_id AND s.durum NOT LIKE '%Teslim%' AND s.durum NOT LIKE '%İptal%'
    ORDER BY s.id DESC
");

// 2. GEÇMİŞ SİPARİŞLER (Teslim Edildi veya İptal Edildi olanlar)
$gecmis_sorgu = mysqli_query($baglan, "
    SELECT s.id as siparis_no, s.adet, s.toplam_fiyat, s.durum, s.tarih, u.urun_adi, u.resim 
    FROM siparisler s 
    INNER JOIN ürünler u ON s.urun_id = u.id 
    WHERE s.kullanici_id = $k_id AND (s.durum LIKE '%Teslim%' OR s.durum LIKE '%İptal%')
    ORDER BY s.id DESC
");

// Navbar için Sepet Sayacı
$sepet_sorgu = mysqli_query($baglan, "SELECT SUM(adet) as toplam FROM sepet WHERE kullanici_id = $k_id");
$sepet_sayisi = 0;
if($sepet_sorgu) {
    $sepet_sonuc = mysqli_fetch_assoc($sepet_sorgu);
    $sepet_sayisi = $sepet_sonuc['toplam'] ? $sepet_sonuc['toplam'] : 0;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siparişlerim | İklimDeposu</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .navbar { background: #1a508b !important; border-bottom: 5px solid #ff7b54; padding: 1.5rem 0; }
        .navbar-brand { font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 2rem; letter-spacing: -1px; }
        .nav-link { font-weight: 600; color: rgba(255,255,255,0.9) !important; }
        
        .orders-container { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 40px; margin-bottom: 50px; }
        .product-img { width: 70px; height: 70px; object-fit: contain; background: #f8f9fa; border-radius: 10px; padding: 5px; }
        
        .status-badge { font-weight: 600; padding: 8px 15px; border-radius: 50px; font-size: 0.85rem; display: inline-block;}
        .status-hazirlaniyor { background-color: #fff3cd; color: #856404; }
        .status-kargoda { background-color: #cce5ff; color: #004085; }
        .status-teslim { background-color: #d4edda; color: #155724; }
        .status-iptal { background-color: #f8d7da; color: #721c24; }
        
        .btn-cancel { font-size: 0.8rem; font-weight: 600; border-radius: 50px; padding: 5px 15px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-snowflake me-2"></i>İKLİM<span style="color: #ff7b54;">DEPOSU</span>
            </a>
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
                            <li><a class="dropdown-item py-2 active" href="siparislerim.php"><i class="fa-solid fa-box-open me-2"></i>Siparişlerim</a></li>
                            <li><a class="dropdown-item py-2" href="profil.php"><i class="fa-solid fa-user-gear me-2"></i>Hesap Ayarları</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger py-2" href="cikis.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Güvenli Çıkış</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        
        <?php if(isset($_GET['iptal']) && $_GET['iptal'] == 'basarili'): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                <i class="fa-solid fa-check-circle me-2"></i> Siparişiniz başarıyla iptal edildi.
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['hata']) && $_GET['hata'] == 'iptal_edilemez'): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Bu sipariş artık iptal edilemez (Kargoya verilmiş olabilir).
            </div>
        <?php endif; ?>

        <div class="orders-container">
            <h3 class="fw-bold mb-4" style="color: #1a508b;"><i class="fa-solid fa-truck-fast me-3"></i>Aktif Siparişlerim</h3>
            
            <?php if(mysqli_num_rows($aktif_sorgu) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sipariş No</th>
                                <th>Ürün Görseli</th>
                                <th>Ürün Adı</th>
                                <th>Adet</th>
                                <th>Toplam Tutar</th>
                                <th>Tarih</th>
                                <th>Durum</th>
                                <th class="text-end">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($siparis = mysqli_fetch_assoc($aktif_sorgu)): 
                                // Türkçe karakter uyumlu durum kontrolü
                                $kontrol_durum = mb_strtolower($siparis['durum'], 'UTF-8');
                                $badge_class = "status-hazirlaniyor"; 
                                if (strpos($kontrol_durum, 'kargo') !== false) { $badge_class = "status-kargoda"; }
                            ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?php echo 1000 + $siparis['siparis_no']; ?></td>
                                    <td><img src="resimler/<?php echo $siparis['resim']; ?>" class="product-img" alt="Ürün"></td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($siparis['urun_adi']); ?></td>
                                    <td><span class="badge bg-secondary rounded-pill"><?php echo $siparis['adet']; ?></span></td>
                                    <td class="fw-bold text-success"><?php echo number_format($siparis['toplam_fiyat'], 0, ',', '.'); ?> TL</td>
                                    <td class="text-muted small"><?php echo isset($siparis['tarih']) ? date('d.m.Y H:i', strtotime($siparis['tarih'])) : '-'; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($siparis['durum']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?php if(strpos($kontrol_durum, 'hazır') !== false || strpos($kontrol_durum, 'hazir') !== false): ?>
                                            <a href="siparis_iptal.php?id=<?php echo $siparis['siparis_no']; ?>" class="btn btn-outline-danger btn-cancel" onclick="return confirm('Bu siparişi iptal etmek istediğinize emin misiniz?');">
                                                <i class="fa-solid fa-xmark me-1"></i> İptal Et
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small"><i class="fa-solid fa-lock me-1"></i> İşlem Kilitli</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-light text-center border-0 text-muted">Şu an devam eden aktif bir siparişiniz bulunmuyor.</div>
            <?php endif; ?>
        </div>

        <div class="orders-container">
            <h3 class="fw-bold mb-4" style="color: #6c757d;"><i class="fa-solid fa-box-archive me-3"></i>Önceki Siparişlerim</h3>
            
            <?php if(mysqli_num_rows($gecmis_sorgu) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle opacity-75">
                        <thead class="table-light">
                            <tr>
                                <th>Sipariş No</th>
                                <th>Ürün Görseli</th>
                                <th>Ürün Adı</th>
                                <th>Adet</th>
                                <th>Toplam Tutar</th>
                                <th>Tarih</th>
                                <th class="text-end">Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($siparis = mysqli_fetch_assoc($gecmis_sorgu)): 
                                $kontrol_durum = mb_strtolower($siparis['durum'], 'UTF-8');
                                $badge_class = "status-teslim"; 
                                if (strpos($kontrol_durum, 'iptal') !== false) { $badge_class = "status-iptal"; }
                            ?>
                                <tr>
                                    <td class="fw-bold text-muted">#<?php echo 1000 + $siparis['siparis_no']; ?></td>
                                    <td><img src="resimler/<?php echo $siparis['resim']; ?>" class="product-img" alt="Ürün" style="filter: grayscale(100%);"></td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($siparis['urun_adi']); ?></td>
                                    <td><span class="badge bg-secondary rounded-pill"><?php echo $siparis['adet']; ?></span></td>
                                    <td class="fw-bold text-secondary"><?php echo number_format($siparis['toplam_fiyat'], 0, ',', '.'); ?> TL</td>
                                    <td class="text-muted small"><?php echo isset($siparis['tarih']) ? date('d.m.Y H:i', strtotime($siparis['tarih'])) : '-'; ?></td>
                                    <td class="text-end">
                                        <span class="status-badge <?php echo $badge_class; ?>">
                                            <?php echo htmlspecialchars($siparis['durum']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-light text-center border-0 text-muted">Henüz tamamlanmış veya iptal edilmiş geçmiş bir siparişiniz yok.</div>
            <?php endif; ?>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>