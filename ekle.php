<?php
include("baglan.php");

if ($_POST) {
    $ad    = $_POST['urun_adi'];
    $kat   = $_POST['kategori'];
    $fiyat = $_POST['fiyat'];
    $stok  = $_POST['stok'];

    // Tablo adını tırnak içinde kullanıyoruz: `ürünler`
    $sorgu = "INSERT INTO `ürünler` (urun_adi, kategori, fiyat, stok) 
              VALUES ('$ad', '$kat', '$fiyat', '$stok')";

    if (mysqli_query($baglan, $sorgu)) {
        echo "<script>alert('Ürün başarıyla eklendi!'); window.location.href='index.php';</script>";
    } else {
        echo "Hata: " . mysqli_error($baglan);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ürün Ekle</title>
    <style>
        body { font-family: Arial; padding: 40px; background: #eee; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; }
        button { background: #007bff; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Yeni Ürün Kaydı</h2>
        <input type="text" name="urun_adi" placeholder="Ürün Adı" required>
        <select name="kategori">
            <option value="Kombi">Kombi</option>
            <option value="Klima">Klima</option>
        </select>
        <input type="number" step="0.01" name="fiyat" placeholder="Fiyat (TL)" required>
        <input type="number" name="stok" placeholder="Stok Adedi" required>
        <button type="submit">Sisteme Kaydet</button>
    </form>
</body>
</html>