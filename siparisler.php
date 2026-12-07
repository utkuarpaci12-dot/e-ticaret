<?php
/**
 * IKLIMDEPOSU - Admin Sipariş Yönetim Paneli
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// GÜVENLİK DUVARI: Sadece admin girebilir
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

// 1. AKTİF SİPARİŞLER (Hazırlanıyor veya Kargoda)
$aktif_siparisler = mysqli_query($baglan, "SELECT * FROM siparisler WHERE durum NOT LIKE '%İptal%' AND durum NOT LIKE '%Teslim%' ORDER BY id DESC");

// 2. GEÇMİŞ SİPARİŞLER (İptal Edildi veya Teslim Edildi)
$gecmis_siparisler = mysqli_query($baglan, "SELECT * FROM siparisler WHERE durum LIKE '%İptal%' OR durum LIKE '%Teslim%' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Yönetimi | İklimDeposu</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --ana-renk: #1a508b; 
            --ikincil-renk: #ff7b54; 
            --koyu-renk: #1e293b; 
            --acik-gri: #f8fafc; 
            --menu-hover: rgba(255, 255, 255, 0.1); 
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--acik-gri); 
            margin: 0; 
            overflow-x: hidden; 
        }

        /* Sidebar Tasarımı */
        .sidebar { 
            width: 280px; 
            background: linear-gradient(180deg, var(--koyu-renk) 0%, var(--ana-renk) 100%); 
            height: 100vh; 
            position: fixed; 
            top: 0; 
            left: 0; 
            padding-top: 30px; 
            color: #fff; 
            box-shadow: 4px 0 20px rgba(0,0,0,0.1); 
            z-index: 100; 
        }
        
        .sidebar-logo { 
            font-family: 'Montserrat', sans-serif; 
            font-size: 1.8rem; 
            font-weight: 800; 
            text-align: center; 
            margin-bottom: 40px; 
            color: #fff; 
            text-decoration: none; 
            display: block; 
        }
        
        .sidebar-logo span { 
            color: var(--ikincil-renk); 
        }
        
        .nav-item-custom { 
            padding: 15px 30px; 
            color: rgba(255,255,255,0.7); 
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            font-weight: 500; 
            transition: 0.3s; 
            border-left: 4px solid transparent; 
        }
        
        .nav-item-custom i { 
            width: 30px; 
            font-size: 1.2rem; 
        }
        
        .nav-item-custom:hover, 
        .nav-item-custom.active { 
            background: var(--menu-hover); 
            color: #fff; 
            border-left-color: var(--ikincil-renk); 
        }

        /* Ana İçerik Alanı */
        .main-content { 
            margin-left: 280px; 
            padding: 40px; 
            min-height: 100vh; 
        }
        
        .top-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background: #fff; 
            padding: 20px 30px; 
            border-radius: 20px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.03); 
            margin-bottom: 40px; 
        }
        
        /* Kart ve Tablo Tasarımı */
        .admin-card { 
            background: #fff; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            border: none; 
            overflow: hidden; 
            margin-bottom: 40px; 
        }
        
        .card-header-custom { 
            background: #fff; 
            border-bottom: 2px solid #f4f7f6; 
            padding: 20px 30px; 
            font-weight: 700; 
            font-size: 1.2rem; 
        }
        
        .table > :not(caption) > * > * { 
            padding: 15px 20px; 
            vertical-align: middle; 
            border-bottom-color: #f0f0f0; 
        }
        
        /* Durum Rozetleri */
        .badge-durum { 
            padding: 8px 15px; 
            border-radius: 50px; 
            font-weight: 600; 
            font-size: 0.85rem; 
        }
        
        .bg-hazirlaniyor { background-color: #fff3cd; color: #856404; }
        .bg-kargoda { background-color: #cce5ff; color: #004085; }
        .bg-teslim { background-color: #d4edda; color: #155724; }
        .bg-iptal { background-color: #f8d7da; color: #721c24; }

        /* Güncelleme Formu */
        .update-form { 
            display: flex; 
            gap: 10px; 
            align-items: center; 
            justify-content: flex-end; 
        }
        
        .form-select-custom { 
            border-radius: 50px; 
            font-size: 0.85rem; 
            border: 2px solid #e1e5ea; 
            width: 140px; 
        }
        
        .btn-update { 
            border-radius: 50px; 
            font-size: 0.85rem; 
            font-weight: 600; 
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="admin.php" class="sidebar-logo">İKLİM<span>DEPOSU</span></a>
        
        <div class="menu-items">
            <a href="admin.php" class="nav-item-custom">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
            <a href="siparisler.php" class="nav-item-custom active">
                <i class="fa-solid fa-box-open"></i> Sipariş Yönetimi
            </a>
            <a href="urun_yonetimi.php" class="nav-item-custom">
                <i class="fa-solid fa-list-check"></i> Ürünleri Yönet
            </a>
            <a href="urun_ekle.php" class="nav-item-custom">
                <i class="fa-solid fa-plus-circle"></i> Yeni Ürün Ekle
            </a>
            <a href="index.php" target="_blank" class="nav-item-custom">
                <i class="fa-solid fa-store"></i> Siteyi Görüntüle
            </a>
        </div>
        
        <div style="position: absolute; bottom: 30px; width: 100%;">
            <a href="cikis.php" class="nav-item-custom text-danger border-0">
                <i class="fa-solid fa-power-off"></i> Güvenli Çıkış
            </a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="top-header">
            <div>
                <h4 class="m-0 fw-bold" style="color: var(--koyu-renk);">Müşteri Siparişleri 📦</h4>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header-custom text-primary">
                <i class="fa-solid fa-truck-fast me-2"></i> Aktif Siparişler
            </div>
            <div class="card-body p-0">
                <?php if(mysqli_num_rows($aktif_siparisler) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>NO</th>
                                    <th>MÜŞTERİ</th>
                                    <th>TUTAR</th>
                                    <th>TARİH</th>
                                    <th>DURUM</th>
                                    <th class="text-end pe-4">İŞLEM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($s = mysqli_fetch_assoc($aktif_siparisler)): 
                                    
                                    // Müşteri bilgisini çek
                                    $k_id = $s['kullanici_id']; 
                                    $m_sorgu = mysqli_query($baglan, "SELECT kullanici_ad FROM kullanicilar WHERE id = '$k_id'");
                                    $musteri = mysqli_fetch_assoc($m_sorgu); 
                                    $m_isim = $musteri['kullanici_ad'] ?? "Bilinmeyen Müşteri";
                                    
                                    // Duruma göre rozet rengi belirle
                                    $durum = $s['durum']; 
                                    $badge = "bg-hazirlaniyor";
                                    if(strpos(strtolower($durum), 'kargo') !== false) {
                                        $badge = "bg-kargoda";
                                    }
                                ?>
                                <tr>
                                    <td class="fw-bold text-muted">
                                        #<?php echo $s['id'] + 1000; ?>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?php echo htmlspecialchars($m_isim); ?>
                                    </td>
                                    <td class="fw-bold text-primary">
                                        <?php echo number_format($s['toplam_fiyat'], 0, ',', '.'); ?> TL
                                    </td>
                                    <td class="small text-muted">
                                        <?php echo $s['tarih']; ?>
                                    </td>
                                    <td>
                                        <span class="badge-durum <?php echo $badge; ?>">
                                            <?php echo htmlspecialchars($durum); ?>
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <form action="siparis_guncelle.php" method="POST" class="update-form">
                                            <input type="hidden" name="siparis_id" value="<?php echo $s['id']; ?>">
                                            
                                            <select name="yeni_durum" class="form-select form-select-custom">
                                                <option value="Hazırlanıyor" <?php if($durum == 'Hazırlanıyor') echo 'selected'; ?>>
                                                    Hazırlanıyor
                                                </option>
                                                <option value="Kargoda" <?php if($durum == 'Kargoda') echo 'selected'; ?>>
                                                    Kargoda
                                                </option>
                                                <option value="Teslim Edildi">
                                                    Teslim Edildi
                                                </option>
                                                <option value="İptal Edildi">
                                                    İptal Edildi
                                                </option>
                                            </select>
                                            
                                            <button type="submit" name="guncelle" class="btn btn-primary btn-update">
                                                Güncelle
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">Aktif sipariş yok.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="admin-card opacity-75">
            <div class="card-header-custom text-secondary">
                <i class="fa-solid fa-clock-rotate-left me-2"></i> Geçmiş Siparişler
            </div>
            <div class="card-body p-0">
                <?php if(mysqli_num_rows($gecmis_siparisler) > 0): ?>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>NO</th>
                                    <th>MÜŞTERİ</th>
                                    <th>TUTAR</th>
                                    <th>TARİH</th>
                                    <th>DURUM</th>
                                    <th class="text-end pe-4">İŞLEM</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($s = mysqli_fetch_assoc($gecmis_siparisler)): 
                                    
                                    // Müşteri bilgisini çek
                                    $k_id = $s['kullanici_id']; 
                                    $m_sorgu = mysqli_query($baglan, "SELECT kullanici_ad FROM kullanicilar WHERE id = '$k_id'");
                                    $musteri = mysqli_fetch_assoc($m_sorgu); 
                                    $m_isim = $musteri['kullanici_ad'] ?? "Bilinmeyen Müşteri";
                                    
                                    // Duruma göre rozet rengi belirle
                                    $durum = $s['durum']; 
                                    $badge = "bg-teslim";
                                    if(strpos(strtolower($durum), 'iptal') !== false) {
                                        $badge = "bg-iptal";
                                    }
                                ?>
                                <tr>
                                    <td class="fw-bold text-muted">
                                        #<?php echo $s['id'] + 1000; ?>
                                    </td>
                                    <td class="fw-bold text-secondary">
                                        <?php echo htmlspecialchars($m_isim); ?>
                                    </td>
                                    <td class="fw-bold text-secondary">
                                        <?php echo number_format($s['toplam_fiyat'], 0, ',', '.'); ?> TL
                                    </td>
                                    <td class="small text-muted">
                                        <?php echo $s['tarih']; ?>
                                    </td>
                                    <td>
                                        <span class="badge-durum <?php echo $badge; ?>">
                                            <?php echo htmlspecialchars($durum); ?>
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <form action="siparis_guncelle.php" method="POST" class="update-form">
                                            <input type="hidden" name="siparis_id" value="<?php echo $s['id']; ?>">
                                            
                                            <select name="yeni_durum" class="form-select form-select-custom bg-light">
                                                <option value="Hazırlanıyor">
                                                    Geri Al: Hazırlanıyor
                                                </option>
                                                <option value="Teslim Edildi" <?php if($durum == 'Teslim Edildi') echo 'selected'; ?>>
                                                    Teslim Edildi
                                                </option>
                                                <option value="İptal Edildi" <?php if($durum == 'İptal Edildi') echo 'selected'; ?>>
                                                    İptal Edildi
                                                </option>
                                            </select>
                                            
                                            <button type="submit" name="guncelle" class="btn btn-secondary btn-update">
                                                Değiştir
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">Geçmiş sipariş yok.</div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</body>
</html>