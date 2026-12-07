<?php
session_start();
require_once("baglan.php");

if (!isset($_SESSION['kullanici_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Verileri çek
$sorgu = mysqli_query($baglan, "SELECT * FROM kullanicilar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sistem Kullanıcıları | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8fafc; padding-top: 50px; }
        .user-panel { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .avatar-circle { width: 40px; height: 40px; background: #3b82f6; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Sistem Kullanıcıları</h2>
        <a href="admin.php" class="btn btn-outline-dark rounded-pill">Geri Dön</a>
    </div>

    <div class="user-panel">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı Bilgisi</th>
                    <th>E-posta</th>
                    <th>Yetki</th>
                    <th class="text-center">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while($k = mysqli_fetch_assoc($sorgu)): 
                    // Boş isim kontrolü
                    $gosterilecek_ad = !empty($k['kullanici_ad']) ? htmlspecialchars($k['kullanici_ad']) : "İsimsiz Üye #".$k['id'];
                ?>
                <tr>
                    <td>#<?php echo $k['id']; ?></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle me-3"><?php echo strtoupper(substr($gosterilecek_ad, 0, 1)); ?></div>
                            <div class="fw-bold"><?php echo $gosterilecek_ad; ?></div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($k['eposta']); ?></td>
                    <td><span class="badge bg-light text-dark border px-3"><?php echo $k['rol']; ?></span></td>
                    <td class="text-center">
                        <?php if($k['id'] != $_SESSION['kullanici_id']): ?>
                            <a href="kullanici_sil.php?id=<?php echo $k['id']; ?>" class="btn btn-sm btn-danger rounded-pill px-3" onclick="return confirm('Silinsin mi?')">Sil</a>
                        <?php else: ?>
                            <span class="text-muted small italic">Kendi Hesabınız</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>