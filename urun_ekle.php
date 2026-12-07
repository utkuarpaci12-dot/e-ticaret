<?php
/**
 * IKLIMDEPOSU - Admin Ürün Ekleme Sayfası
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// GÜVENLİK: Sadece admin girebilir
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$mesaj = "";
$mesaj_tur = "";

// FORMDAN VERİ GELDİĞİNDE ÇALIŞACAK KISIM
if (isset($_POST['urun_ekle'])) {
    $urun_adi = mysqli_real_escape_string($baglan, $_POST['urun_adi']);
    $fiyat = intval($_POST['fiyat']);
    $kategori = mysqli_real_escape_string($baglan, $_POST['kategori']);
    $indirim_durumu = intval($_POST['indirim_durumu']);

    // Resim Yükleme İşlemleri
    $resim_isim = $_FILES['resim']['name'];
    $resim_tmp = $_FILES['resim']['tmp_name'];
    
    // Rastgele sayı ekleyerek aynı isimde resim çakışmasını önle
    $yeni_resim_isim = rand(1000, 9999) . "_" . $resim_isim;
    $hedef_klasor = "resimler/" . $yeni_resim_isim;

    if (!empty($urun_adi) && !empty($fiyat) && !empty($resim_isim)) {
        // Resmi 'resimler' klasörüne kopyala
        if (move_uploaded_file($resim_tmp, $hedef_klasor)) {
            // Veritabanına Ekle
            $ekle = mysqli_query($baglan, "INSERT INTO ürünler (urun_adi, fiyat, resim, kategori, indirim_durumu) VALUES ('$urun_adi', $fiyat, '$yeni_resim_isim', '$kategori', $indirim_durumu)");
            
            if ($ekle) {
                $mesaj = "Harika! Ürün mağazaya başarıyla eklendi.";
                $mesaj_tur = "success";
            } else {
                $mesaj = "Veritabanı hatası: " . mysqli_error($baglan);
                $mesaj_tur = "danger";
            }
        } else {
            $mesaj = "Resim yüklenemedi! Proje klasörünüzde 'resimler' adında bir klasör olduğundan emin olun.";
            $mesaj_tur = "danger";
        }
    } else {
        $mesaj = "Lütfen tüm alanları doldurun ve bir resim seçin.";
        $mesaj_tur = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Ürün Ekle | Yönetim Paneli</title>
    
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

        /* Sidebar Tasarımı (Admin paneli ile birebir aynı) */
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
        
        .admin-profile { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            font-weight: 600; 
            color: var(--koyu-renk); 
        }
        
        .admin-avatar { 
            width: 45px; 
            height: 45px; 
            background: var(--ikincil-renk); 
            color: #fff; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.2rem; 
            font-weight: bold; 
        }

        /* Form Kartı */
        .form-card { 
            background: #fff; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.04); 
            padding: 40px; 
            border: none; 
        }
        
        .form-label { 
            font-weight: 600; 
            color: var(--koyu-renk); 
            margin-bottom: 10px; 
        }
        
        .form-control, .form-select { 
            border-radius: 12px; 
            padding: 12px 20px; 
            border: 2px solid #e2e8f0; 
            font-size: 0.95rem; 
            background-color: #f8fafc; 
            transition: 0.3s; 
        }
        
        .form-control:focus, .form-select:focus { 
            border-color: var(--ana-renk); 
            box-shadow: none; 
            background-color: #fff; 
        }
        
        .btn-submit { 
            background: var(--ana-renk); 
            color: #fff; 
            font-weight: 700; 
            border-radius: 50px; 
            padding: 12px 30px; 
            border: none; 
            transition: 0.3s; 
        }
        
        .btn-submit:hover { 
            background: var(--ikincil-renk); 
            color: #fff; 
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(255, 123, 84, 0.3); 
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
            <a href="siparisler.php" class="nav-item-custom">
                <i class="fa-solid fa-box-open"></i> Sipariş Yönetimi
            </a>
            <a href="urun_yonetimi.php" class="nav-item-custom">
                <i class="fa-solid fa-list-check"></i> Ürünleri Yönet
            </a>
            <a href="urun_ekle.php" class="nav-item-custom active">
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
                <h4 class="m-0 fw-bold" style="color: var(--koyu-renk);">Yeni Ürün Ekle 📦</h4>
                <small class="text-muted">Mağazanıza yeni kombi veya klima modelleri ekleyin.</small>
            </div>
            <div class="admin-profile">
                <span>Yönetici Hesabı</span>
                <div class="admin-avatar">
                    <?php echo mb_strtoupper(mb_substr($_SESSION['kullanici_ad'], 0, 1, 'UTF-8'), 'UTF-8'); ?>
                </div>
            </div>
        </div>

        <div class="container-fluid p-0">
            <div class="row">
                
                <div class="col-lg-8">
                    
                    <?php if($mesaj != ""): ?>
                        <div class="alert alert-<?php echo $mesaj_tur; ?> border-0 shadow-sm rounded-4 mb-4">
                            <i class="fa-solid <?php echo $mesaj_tur == 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?> me-2"></i>
                            <?php echo $mesaj; ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-card">
                        <form action="urun_ekle.php" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-4">
                                <label class="form-label">Ürün Adı / Modeli</label>
                                <input type="text" class="form-control" name="urun_adi" placeholder="Örn: Bosch Condens 2200i W" required>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Satış Fiyatı (TL)</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="fiyat" placeholder="Örn: 15000" required>
                                        <span class="input-group-text border-0 bg-light fw-bold text-muted">₺</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Ürün Kategorisi</label>
                                    <select class="form-select" name="kategori" required>
                                        <option value="kombi">Kombi Sistemleri</option>
                                        <option value="klima">Klima ve Soğutma</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Kampanya Durumu</label>
                                <select class="form-select" name="indirim_durumu">
                                    <option value="0">Normal Fiyat (Standart Vitrin)</option>
                                    <option value="1">İndirimli (Fırsat Ürünleri Vitrini)</option>
                                </select>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fa-solid fa-circle-info me-1"></i> İndirimli seçerseniz ürün ana sayfada kırmızı etiketle en üstte çıkar.
                                </small>
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Ürün Görseli</label>
                                <input type="file" class="form-control" name="resim" accept="image/png, image/jpeg, image/jpg, image/webp" required>
                                <small class="text-muted mt-2 d-block">
                                    Sadece JPG, PNG veya WEBP formatında, arka planı beyaz resimler tercih edin.
                                </small>
                            </div>

                            <div class="text-end">
                                <button type="submit" name="urun_ekle" class="btn btn-submit px-5">
                                    <i class="fa-solid fa-cloud-arrow-up me-2"></i> Ürünü Yayınla
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="form-card" style="background: linear-gradient(135deg, #1a508b, #2c3e50); color: white;">
                        <h5 class="fw-bold mb-3">
                            <i class="fa-solid fa-lightbulb text-warning me-2"></i>İpuçları
                        </h5>
                        <p class="small opacity-75 mb-4">Ürün eklerken dikkat etmeniz gereken bazı kurallar:</p>
                        
                        <ul class="list-unstyled small opacity-75" style="line-height: 1.8;">
                            <li class="mb-3">
                                <i class="fa-solid fa-check text-success me-2"></i> Fiyatları küsuratsız (tam sayı) girin.
                            </li>
                            <li class="mb-3">
                                <i class="fa-solid fa-check text-success me-2"></i> Görsellerin kare (örn: 800x800) olması tasarıma tam oturmasını sağlar.
                            </li>
                            <li class="mb-3">
                                <i class="fa-solid fa-check text-success me-2"></i> İndirimli ürünler sistem tarafından otomatik olarak üstü çizik fiyat efektiyle gösterilir.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>