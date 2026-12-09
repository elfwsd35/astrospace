<?php
require "inc/fonksiyonlar.php";
giris_gerekli();

$id = $_GET["id"] ?? "";
$gozlemler = json_oku("data/gozlemler.json");

if ($gozlemler === null) {
    $_SESSION["hata"] = "Gözlem dosyası okunamadı.";
    header("Location: index.php");
    exit;
}

$sira = gozlem_sirasi_bul($gozlemler, $id);

if ($sira === -1) {
    $_SESSION["hata"] = "Düzenlenmek istenen gözlem bulunamadı.";
    header("Location: index.php");
    exit;
}

$tarih = $gozlemler[$sira]["tarih"];
$cisim = $gozlemler[$sira]["cisim"];
$hava  = $gozlemler[$sira]["hava"];
$not   = $gozlemler[$sira]["not"];
$hatalar = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tarih = trim($_POST["tarih"] ?? "");
    $cisim = trim($_POST["cisim"] ?? "");
    $hava  = trim($_POST["hava"] ?? "");
    $not   = trim($_POST["not"] ?? "");

    $hatalar = gozlem_dogrula($tarih, $cisim, $hava, $not);

    if (count($hatalar) === 0) {
        $gozlemler[$sira] = [
            "id"    => $id,
            "tarih" => $tarih,
            "cisim" => $cisim,
            "hava"  => $hava,
            "not"   => $not
        ];

        if (json_yaz("data/gozlemler.json", $gozlemler)) {
            $_SESSION["mesaj"] = "Gözlem güncellendi.";
            header("Location: index.php");
            exit;
        } else {
            $hatalar[] = "Değişiklik dosyaya yazılamadı.";
        }
    }
}
?>
<?php
$baslik = "Gözlemi düzenle";
require "inc/ust.php";
?>
<div class="form-sayfa">
    <a href="index.php" class="geri-link"><?= ikon("geri") ?> Gözlemlere dön</a>
    <h1 class="sayfa-h1">Gözlemi düzenle</h1>
    <p class="soluk">Kayıt bilgilerini güncelle.</p>

    <div class="kart">
        <?php
        $buton_yazisi = "Güncelle";
        require "inc/gozlem_formu.php";
        ?>
    </div>
</div>
<?php require "inc/alt.php"; ?>
