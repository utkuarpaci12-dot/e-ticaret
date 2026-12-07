<?php
session_start();
include("baglan.php");

// Yetki Kontrolü: Admin değilse ana sayfaya at
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Düzenlenecek ürünün ID'sini alıyoruz
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sorgu = mysqli_query($baglan, "SELECT * FROM ürünler WHERE id = $id");
    $urun = mysqli_fetch_assoc($sorgu);

    if (!$urun) {
        die("Ürün bulunamadı!");
    }
} else {
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle | İklimDeposu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; }
        .edit-card { max-width: 600px; margin: 50px auto; border-radius: 20px; border: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="card edit-card shadow-lg p-4">
        <h3 class="fw-bold text-primary mb-4 border-bottom pb-2">Ürün Düzenle</h3>
        
        <form action="urun_islem.php" method="POST" enctype="multipart/form-data">
            <!-- Gizli ID Alanı: Hangi ürünün güncelleneceğini anlamak için şart -->
            <input type="hidden" name="id" value="<?php echo $urun['id']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Ürün Adı</label>
                <input type="text" name="urun_adi" class="form-control" value="<?php echo htmlspecialchars($urun['urun_adi']); ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Fiyat (TL)</label>
                    <input type="number" name="fiyat" class="form-control" value="<?php echo $urun['fiyat']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Stok Adedi</label>
                    <input type="number" name="stok" class="form-control" value="<?php echo $urun['stok']; ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Vitrin/Durum Seçeneği</label>
                <select name="indirim_durumu" class="form-select">
                    <option value="0" <?php echo ($urun['indirim_durumu'] == 0) ? 'selected' : ''; ?>>Normal Ürün (Popüler)</option>
                    <option value="1" <?php echo ($urun['indirim_durumu'] == 1) ? 'selected' : ''; ?>>İndirimli Ürün (Fırsat)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Mevcut Görsel</label><br>
                <img src="resimler/<?php echo $urun['resim']; ?>" width="100" class="img-thumbnail mb-2">
                <input type="file" name="resim" class="form-control" accept="image/*">
                <small class="text-muted">Değiştirmek istemiyorsanız boş bırakın.</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="urun_guncelle" class="btn btn-primary w-100 py-2 fw-bold">Değişiklikleri Kaydet</button>
                <a href="admin.php" class="btn btn-secondary w-100 py-2 fw-bold">İptal Et</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>