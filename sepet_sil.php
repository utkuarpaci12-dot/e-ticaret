<?php
session_start();
include("baglan.php");

if (isset($_GET['id'])) {
    $sepet_id = (int)$_GET['id'];
    $k_id = $_SESSION['kullanici_id'];

    // Güvenlik: Sadece kendi sepetindeki ürünü silebilir
    $sil = mysqli_query($baglan, "DELETE FROM sepet WHERE id = $sepet_id AND kullanici_id = $k_id");

    header("Location: sepetim.php");
    exit();
}
?>