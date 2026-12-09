<?php
require "inc/fonksiyonlar.php";
giris_gerekli();

$hatalar = [];
$tarih = "";
// Filtredeki "gözlem ekle" butonundan gelindiyse o gök cismi seçili gelsin
$cisim = in_array($_GET["cisim"] ?? "", CISIMLER, true) ? $_GET["cisim"] : "";
$hava = "";
$not = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tarih = trim($_POST["tarih"] ?? "");
    $cisim = trim($_POST["cisim"] ?? "");
    $hava  = trim($_POST["hava"] ?? "");
    $not   = trim($_POST["not"] ?? "");

    $hatalar = gozlem_dogrula($tarih, $cisim, $hava, $not);

    if (count($hatalar) === 0) {
        $gozlemler = json_oku("data/gozlemler.json");

        if ($gozlemler === null) {
            $hatalar[] = "Gözlem dosyası okunamadı, kayıt eklenmedi.";
        } else {
            $gozlemler[] = [
                "id"    => uniqid(),
                "tarih" => $tarih,
                "cisim" => $cisim,
                "hava"  => $hava,
                "not"   => $not
            ];

            if (json_yaz("data/gozlemler.json", $gozlemler)) {
                $_SESSION["mesaj"] = "Gözlem başarıyla eklendi.";
                header("Location: index.php");
                exit;
            } else {
                $hatalar[] = "Kayıt dosyaya yazılamadı.";
            }
        }
    }
}
?>
<?php
$baslik = "Yeni gözlem";
require "inc/ust.php";
?>
<div class="form-sayfa">
    <a href="index.php" class="geri-link"><?= ikon("geri") ?> Gözlemlere dön</a>
    <h1 class="sayfa-h1">Yeni gözlem</h1>
    <p class="soluk">Gökyüzünde gördüğün şeyi kaydet.</p>

    <div class="kart">
        <?php
        $buton_yazisi = "Kaydet";
        require "inc/gozlem_formu.php";
        ?>
    </div>
</div>
<?php require "inc/alt.php"; ?>
