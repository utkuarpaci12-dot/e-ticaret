<?php
session_start();
require_once("baglan.php");

$k_id = isset($_SESSION['kullanici_id']) ? $_SESSION['kullanici_id'] : 0;
$session_id = session_id();

// Sepetteki Ürünleri Çek
if ($k_id > 0) {
    $sepet_sorgu = mysqli_query($baglan, "SELECT sepet.*, ürünler.urun_adi, ürünler.fiyat, ürünler.resim FROM sepet JOIN ürünler ON sepet.urun_id = ürünler.id WHERE sepet.kullanici_id = $k_id");
} else {
    $sepet_sorgu = mysqli_query($baglan, "SELECT sepet.*, ürünler.urun_adi, ürünler.fiyat, ürünler.resim FROM sepet JOIN ürünler ON sepet.urun_id = ürünler.id WHERE sepet.session_id = '$session_id'");
}

$toplam_tutar = 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim | İklimDeposu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Poppins', sans-serif; }
        .navbar { background: #1a508b !important; padding: 1.5rem 0; border-bottom: 5px solid #ff7b54; }
        .navbar-brand { font-weight: 900; font-size: 2.2rem; color: #fff; text-decoration: none; }
        
        .cart-card { background: #fff; border-radius: 25px; box-shadow: 0 15px 45px rgba(0,0,0,0.05); padding: 30px; border: none; }
        .checkout-box { background: #1a508b; color: #fff; border-radius: 25px; padding: 35px; box-shadow: 0 15px 45px rgba(26,80,139,0.2); }
        .form-control { border-radius: 10px; padding: 12px; }
        .btn-checkout { background: #ff7b54; color: #fff; font-weight: 800; border-radius: 50px; padding: 15px; font-size: 1.2rem; transition: 0.3s; border: none; width: 100%; }
        .btn-checkout:hover { background: #e66a45; transform: translateY(-3px); }
        
        /* Sepet Artır/Azalt Butonları İçin CSS */
        .qty-btn { 
            width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; 
            border-radius: 50%; border: 1px solid #dee2e6; color: #2c3e50; text-decoration: none; transition: 0.2s; background: #fff;
        }
        .qty-btn:hover { background: #ff7b54; color: #fff; border-color: #ff7b54; }
    </style>
</head>
<body>

<nav class="navbar shadow-lg mb-5">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fa-solid fa-snowflake me-2 text-info"></i>İKLİM<span style="color: #ff7b54;">DEPOSU</span></a>
    </div>
</nav>

<div class="container pb-5">
    <h2 class="fw-bold mb-4" style="color: #2c3e50;"><i class="fa-solid fa-cart-shopping me-2 text-danger"></i> Alışveriş Sepetim</h2>
    
    <div class="row g-5">
        <div class="col-lg-7">
            <div class="cart-card">
                <?php if(mysqli_num_rows($sepet_sorgu) > 0): ?>
                    <div class="table-responsive">
                        <table class="table align-middle border-0">
                            <tbody>
                                <?php while($urun = mysqli_fetch_assoc($sepet_sorgu)): 
                                    $ara_toplam = $urun['fiyat'] * $urun['adet'];
                                    $toplam_tutar += $ara_toplam;
                                ?>
                                <tr style="border-bottom: 1px solid #f0f0f0;">
                                    <td width="100">
                                        <img src="resimler/<?= $urun['resim'] ?>" class="img-fluid rounded shadow-sm" alt="Ürün">
                                    </td>
                                    
                                    <td>
                                        <h6 class="fw-bold mb-1 text-dark"><?= $urun['urun_adi'] ?></h6>
                                        <a href="sepet_guncelle.php?islem=sil&id=<?= $urun['urun_id'] ?>" class="text-danger small text-decoration-none opacity-75">
                                            <i class="fa-solid fa-trash me-1"></i> Sepetten Sil
                                        </a>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-3">
                                            <a href="sepet_guncelle.php?islem=azalt&id=<?= $urun['urun_id'] ?>" class="qty-btn shadow-sm">
                                                <i class="fa-solid fa-minus"></i>
                                            </a>
                                            <span class="fw-bold fs-5 text-dark" style="width: 20px; text-align: center;">
                                                <?= $urun['adet'] ?>
                                            </span>
                                            <a href="sepet_guncelle.php?islem=artir&id=<?= $urun['urun_id'] ?>" class="qty-btn shadow-sm">
                                                <i class="fa-solid fa-plus"></i>
                                            </a>
                                        </div>
                                    </td>
                                    
                                    <td class="text-end fw-bold text-danger fs-5"><?= number_format($ara_toplam, 0, ',', '.') ?> TL</td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-box-open fa-4x mb-3 opacity-50"></i>
                        <h4>Sepetinizde ürün bulunmuyor.</h4>
                        <a href="index.php" class="btn btn-outline-primary rounded-pill mt-3 px-4 fw-bold">Alışverişe Başla</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($toplam_tutar > 0): ?>
        <div class="col-lg-5">
            <div class="checkout-box">
                <h4 class="fw-bold mb-4 border-bottom border-light pb-3">Siparişi Tamamla</h4>
                
                <div class="d-flex justify-content-between mb-4 fs-5">
                    <span>Ödenecek Tutar:</span>
                    <span class="fw-bold text-warning"><?= number_format($toplam_tutar, 0, ',', '.') ?> TL</span>
                </div>

                <form action="siparis_tamamla.php" method="POST">
                    <input type="hidden" name="toplam_tutar" value="<?= $toplam_tutar ?>">
                    
                    <?php if($k_id == 0): ?>
                        <div class="alert alert-warning py-2 small fw-bold text-dark border-0">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> Üye olmadan devam ediyorsunuz. Lütfen bilgilerinizi girin.
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-light opacity-75">Ad Soyad</label>
                            <input type="text" name="ad_soyad" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-light opacity-75">Telefon Numarası</label>
                            <input type="text" name="telefon" class="form-control shadow-none" required placeholder="05XX XXX XX XX">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small text-light opacity-75">Teslimat Adresi</label>
                            <textarea name="adres" class="form-control shadow-none" rows="3" required placeholder="Mahalle, Sokak, No, İlçe/İl"></textarea>
                        </div>
                    <?php else: ?>
                        <div class="alert bg-white text-dark py-3 rounded-4 shadow-sm mb-4">
                            <i class="fa-solid fa-location-dot text-primary me-2 fs-5"></i> 
                            <span class="fw-bold">Kayıtlı Adresinize Gönderilecek</span><br>
                            <small class="text-muted d-block mt-1">Siparişiniz hesap ayarlarınızda bulunan mevcut adresinize teslim edilecektir.</small>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="btn-checkout shadow"><i class="fa-solid fa-check-circle me-2"></i> SİPARİŞİ ONAYLA</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>