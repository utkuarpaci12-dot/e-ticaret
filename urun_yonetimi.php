<?php
/**
 * IKLIMDEPOSU - Ürün Yönetim Paneli
 * Geliştirici: Utku Arpacı
 */
session_start();
require_once("baglan.php");

// GÜVENLİK: Sadece admin girebilir
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Tüm ürünleri çek
$sorgu = mysqli_query($baglan, "SELECT * FROM ürünler ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Yönetimi | İklimDeposu</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --ana-renk: #1a508b; --ikincil-renk: #ff7b54; --koyu-renk: #1e293b; --acik-gri: #f8fafc; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--acik-gri); margin: 0; }

        /* Sidebar Tasarımı (Sabit Tutuyoruz) */
        .sidebar { width: 280px; background: linear-gradient(180deg, var(--koyu-renk) 0%, var(--ana-renk) 100%); height: 100vh; position: fixed; top: 0; left: 0; padding-top: 30px; color: #fff; z-index: 100; }
        .sidebar-logo { font-family: 'Montserrat', sans-serif; font-size: 1.8rem; font-weight: 800; text-align: center; margin-bottom: 40px; color: #fff; text-decoration: none; display: block; }
        .sidebar-logo span { color: var(--ikincil-renk); }
        .nav-item-custom { padding: 15px 30px; color: rgba(255,255,255,0.7); display: flex; align-items: center; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-item-custom:hover, .nav-item-custom.active { background: rgba(255,255,255,0.1); color: #fff; border-left-color: var(--ikincil-renk); }
        .nav-item-custom i { width: 30px; }

        .main-content { margin-left: 280px; padding: 40px; }
        .product-img-admin { width: 60px; height: 60px; object-fit: contain; background: #fff; border-radius: 10px; padding: 5px; border: 1px solid #eee; }
        .table-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); padding: 30px; }
        .badge-cat { padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .cat-kombi { background: #e0f2fe; color: #0369a1; }
        .cat-klima { background: #ecfeff; color: #0891b2; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="admin.php" class="sidebar-logo">İKLİM<span>DEPOSU</span></a>
        <div class="menu-items">
            <a href="admin.php" class="nav-item-custom"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
            <a href="siparisler.php" class="nav-item-custom"><i class="fa-solid fa-box-open"></i> Sipariş Yönetimi</a>
            <a href="urun_yonetimi.php" class="nav-item-custom active"><i class="fa-solid fa-list-check"></i> Ürünleri Yönet</a>
            <a href="urun_ekle.php" class="nav-item-custom"><i class="fa-solid fa-plus-circle"></i> Yeni Ürün Ekle</a>
            <a href="index.php" target="_blank" class="nav-item-custom"><i class="fa-solid fa-store"></i> Siteyi Görüntüle</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Mağaza Envanteri 🛠️</h2>
            <a href="urun_ekle.php" class="btn btn-primary rounded-pill px-4"><i class="fa-solid fa-plus me-2"></i>Hızlı Ürün Ekle</a>
        </div>

        <?php if(isset($_GET['sil']) && $_GET['sil'] == 'tamam'): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">Ürün ve görselleri başarıyla silindi.</div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Görsel</th>
                            <th>Ürün Adı</th>
                            <th>Kategori</th>
                            <th>Fiyat</th>
                            <th>Durum</th>
                            <th class="text-end">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u = mysqli_fetch_assoc($sorgu)): ?>
                        <tr>
                            <td><img src="resimler/<?php echo $u['resim']; ?>" class="product-img-admin"></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($u['urun_adi']); ?></td>
                            <td>
                                <span class="badge-cat <?php echo ($u['kategori'] == 'kombi') ? 'cat-kombi' : 'cat-klima'; ?>">
                                    <?php echo $u['kategori']; ?>
                                </span>
                            </td>
                            <td class="fw-bold text-primary"><?php echo number_format($u['fiyat'], 0, ',', '.'); ?> TL</td>
                            <td>
                                <?php echo ($u['indirim_durumu'] == 1) ? '<span class="text-danger small fw-bold"><i class="fa-solid fa-tag me-1"></i>İndirimde</span>' : '<span class="text-muted small">Normal</span>'; ?>
                            </td>
                            <td class="text-end">
                                <a href="urun_sil.php?id=<?php echo $u['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz? Bu işlem geri alınamaz.');">
                                    <i class="fa-solid fa-trash-can me-1"></i> Sil
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>