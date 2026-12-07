<?php
/**
 * IKLIMDEPOSU - Premium Admin Paneli
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// GÜVENLİK DUVARI: Sadece yetkisi 'admin' olanlar girebilir
if (!isset($_SESSION['kullanici_id']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. İSTATİSTİKLERİ ÇEK
$k_sorgu = mysqli_query($baglan, "SELECT COUNT(id) as toplam FROM kullanicilar WHERE rol != 'admin'");
$toplam_kullanici = $k_sorgu ? mysqli_fetch_assoc($k_sorgu)['toplam'] : 0;

$u_sorgu = mysqli_query($baglan, "SELECT COUNT(id) as toplam FROM ürünler");
$toplam_urun = $u_sorgu ? mysqli_fetch_assoc($u_sorgu)['toplam'] : 0;

$s_sorgu = mysqli_query($baglan, "SELECT COUNT(id) as toplam FROM siparisler WHERE durum NOT LIKE '%Teslim%' AND durum NOT LIKE '%İptal%'");
$bekleyen_siparis = $s_sorgu ? mysqli_fetch_assoc($s_sorgu)['toplam'] : 0;

$c_sorgu = mysqli_query($baglan, "SELECT SUM(toplam_fiyat) as ciro FROM siparisler WHERE durum LIKE '%Teslim%'");
$toplam_ciro = ($c_sorgu && mysqli_num_rows($c_sorgu) > 0) ? mysqli_fetch_assoc($c_sorgu)['ciro'] : 0;
if(!$toplam_ciro) $toplam_ciro = 0;

// Son 5 Siparişi Çek
$son_siparisler = mysqli_query($baglan, "
    SELECT s.*, k.kullanici_ad 
    FROM siparisler s 
    LEFT JOIN kullanicilar k ON s.kullanici_id = k.id 
    ORDER BY s.id DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli | İklimDeposu</title>
    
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
            letter-spacing: -1px;
            color: #fff;
            text-decoration: none;
            display: block;
        }
        
        .sidebar-logo span { color: var(--ikincil-renk); }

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
        
        .nav-item-custom i { width: 30px; font-size: 1.2rem; }
        
        .nav-item-custom:hover, 
        .nav-item-custom.active {
            background: var(--menu-hover);
            color: #fff;
            border-left-color: var(--ikincil-renk);
        }

        /* Ana İçerik */
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; }

        .top-header {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 20px 30px; border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03); margin-bottom: 40px;
        }
        
        .admin-profile { display: flex; align-items: center; gap: 15px; font-weight: 600; color: var(--koyu-renk); }
        .admin-avatar { 
            width: 45px; height: 45px; background: var(--ikincil-renk); color: #fff; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            font-size: 1.2rem; font-weight: bold; 
        }

        /* İstatistik Kartları */
        .stat-card {
            background: #fff; border-radius: 20px; padding: 25px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04); transition: 0.3s; border: none;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-info h3 { font-size: 2rem; font-weight: 800; color: var(--koyu-renk); margin: 0; }
        .stat-info p { color: #64748b; font-size: 0.9rem; margin: 0; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
        .stat-icon { width: 70px; height: 70px; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; }
        
        .icon-blue { background: rgba(26, 80, 139, 0.1); color: var(--ana-renk); }
        .icon-orange { background: rgba(255, 123, 84, 0.1); color: var(--ikincil-renk); }
        .icon-green { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .icon-purple { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }

        /* Tablo Tasarımı */
        .table-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); padding: 30px; margin-top: 20px; }
        .table-title { font-weight: 700; color: var(--koyu-renk); margin-bottom: 25px; font-size: 1.2rem; display: flex; justify-content: space-between; align-items: center; }
        .table th { background: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.85rem; border: none; padding: 15px; }
        .table td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #334155; font-weight: 500; }
        
        .badge-status { padding: 6px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
        .badge-hazirlaniyor { background: #fef08a; color: #b45309; }
        .badge-kargoda { background: #bfdbfe; color: #1d4ed8; }
        .badge-teslim { background: #bbf7d0; color: #15803d; }
        .badge-iptal { background: #fecaca; color: #b91c1c; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="admin.php" class="sidebar-logo">İKLİM<span>DEPOSU</span></a>
        
        <div class="menu-items">
            <a href="admin.php" class="nav-item-custom active">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
            <a href="siparisler.php" class="nav-item-custom">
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
                <h4 class="m-0 fw-bold" style="color: var(--koyu-renk);">
                    Hoş Geldin, <?php echo explode(' ', $_SESSION['kullanici_ad'])[0]; ?>! 👋
                </h4>
                <small class="text-muted">Mağazanın bugünkü genel durumu aşağıda özetlenmiştir.</small>
            </div>
            <div class="admin-profile">
                <span>Yönetici Hesabı</span>
                <div class="admin-avatar">
                    <?php echo mb_strtoupper(mb_substr($_SESSION['kullanici_ad'], 0, 1, 'UTF-8'), 'UTF-8'); ?>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Bekleyen Sipariş</p>
                        <h3><?php echo $bekleyen_siparis; ?></h3>
                    </div>
                    <div class="stat-icon icon-orange">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Toplam Ciro</p>
                        <h3><?php echo number_format($toplam_ciro, 0, ',', '.'); ?>₺</h3>
                    </div>
                    <div class="stat-icon icon-green">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Kayıtlı Müşteri</p>
                        <h3><?php echo $toplam_kullanici; ?></h3>
                    </div>
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Toplam Ürün</p>
                        <h3><?php echo $toplam_urun; ?></h3>
                    </div>
                    <div class="stat-icon icon-purple">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-title">
                <span>
                    <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> 
                    Son Gelen 5 Sipariş
                </span>
                <a href="siparisler.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    Tümünü Gör
                </a>
            </div>
            
            <?php if($son_siparisler && mysqli_num_rows($son_siparisler) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>SİPARİŞ NO</th>
                                <th>MÜŞTERİ BİLGİSİ</th>
                                <th>TUTAR</th>
                                <th>TARİH</th>
                                <th>DURUM</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($s = mysqli_fetch_assoc($son_siparisler)): 
                                $durum = mb_strtolower($s['durum'], 'UTF-8');
                                $badge = "badge-hazirlaniyor";
                                
                                if(strpos($durum, 'kargo') !== false) {
                                    $badge = "badge-kargoda";
                                } elseif(strpos($durum, 'teslim') !== false) {
                                    $badge = "badge-teslim";
                                } elseif(strpos($durum, 'iptal') !== false) {
                                    $badge = "badge-iptal";
                                }

                                // MİSAFİR VE ÜYE BİLGİLERİ KONTROLÜ
                                if (isset($s['kullanici_id']) && $s['kullanici_id'] > 0) {
                                    $musteri_ad = $s['kullanici_ad'] ? $s['kullanici_ad'] : 'İsimsiz Üye';
                                    $musteri_tipi = '<span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 ms-2" style="font-size:0.7rem; padding: 4px 8px;">Kayıtlı Üye</span>';
                                    $iletisim_bilgisi = '';
                                } else {
                                    $musteri_ad = !empty($s['misafir_ad_soyad']) ? $s['misafir_ad_soyad'] : 'İsimsiz Misafir';
                                    $musteri_tipi = '<span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50 ms-2" style="font-size:0.7rem; padding: 4px 8px;">Misafir</span>';
                                    $tel = !empty($s['misafir_telefon']) ? $s['misafir_telefon'] : 'Telefon Yok';
                                    $adr = !empty($s['adres']) ? $s['adres'] : 'Adres Yok';
                                    $iletisim_bilgisi = '<div class="small text-muted mt-1 fw-normal" style="font-size:0.8rem;"><i class="fa-solid fa-phone me-1"></i> ' . htmlspecialchars($tel) . '<br><i class="fa-solid fa-map-marker-alt me-1 mt-1"></i> ' . htmlspecialchars($adr) . '</div>';
                                }

                                // DÜZELTME: Doğrudan toplam_fiyat okunur
                                $gosterilecek_fiyat = isset($s['toplam_fiyat']) ? $s['toplam_fiyat'] : 0;
                            ?>
                            <tr>
                                <td class="text-muted fw-bold">
                                    #<?php echo 1000 + $s['id']; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="fa-solid fa-circle-user text-secondary fs-4 mt-1"></i>
                                        <div>
                                            <div class="fw-bold text-dark d-flex align-items-center">
                                                <?php echo htmlspecialchars($musteri_ad); ?>
                                                <?php echo $musteri_tipi; ?>
                                            </div>
                                            <?php echo $iletisim_bilgisi; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold text-dark">
                                    <?php echo number_format($gosterilecek_fiyat, 0, ',', '.'); ?> TL
                                </td>
                                <td class="text-muted small">
                                    <?php echo isset($s['tarih']) ? date('d.m.Y H:i', strtotime($s['tarih'])) : '-'; ?>
                                </td>
                                <td>
                                    <span class="badge-status <?php echo $badge; ?>">
                                        <?php echo htmlspecialchars($s['durum']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fa-solid fa-inbox fa-3x mb-3 opacity-25"></i>
                    <p>Sistemde henüz kayıtlı bir sipariş bulunmuyor.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>