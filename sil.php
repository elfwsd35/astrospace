<?php
require "inc/fonksiyonlar.php";
giris_gerekli();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = $_POST["id"] ?? "";
$gozlemler = json_oku("data/gozlemler.json");

if ($gozlemler === null) {
    $_SESSION["hata"] = "Gözlem dosyası okunamadı, silme yapılmadı.";
} else {
    $sira = gozlem_sirasi_bul($gozlemler, $id);

    if ($sira === -1) {
        $_SESSION["hata"] = "Silinmek istenen gözlem bulunamadı.";
    } else {
        array_splice($gozlemler, $sira, 1);

        if (json_yaz("data/gozlemler.json", $gozlemler)) {
            $_SESSION["mesaj"] = "Gözlem silindi.";
        } else {
            $_SESSION["hata"] = "Silme işlemi kaydedilemedi.";
        }
    }
}

header("Location: index.php");
exit;