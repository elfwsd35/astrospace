<?php
session_start();
require "inc/fonksiyonlar.php";

if (isset($_SESSION["kullanici"])) {
    header("Location: index.php");
    exit;
}

$hata = "";
$kullanici_adi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kullanici_adi = trim($_POST["kullanici_adi"] ?? "");
    $parola = $_POST["parola"] ?? "";

    if ($kullanici_adi === "" || $parola === "") {
        $hata = "Kullanıcı adı ve parola boş bırakılamaz.";
    } else {
        $kullanicilar = json_oku("data/users.json");

        if ($kullanicilar === null) {
            $hata = "Kullanıcı dosyası okunamadı.";
        } else {
            $bulunan = null;
            foreach ($kullanicilar as $k) {
                if ($k["kullanici_adi"] === $kullanici_adi) {
                    $bulunan = $k;
                    break;
                }
            }

            if ($bulunan !== null && password_verify($parola, $bulunan["parola_hash"])) {
                session_regenerate_id(true);
                $_SESSION["kullanici"] = $bulunan["kullanici_adi"];
                header("Location: index.php");
                exit;
            } else {
                $hata = "Kullanıcı adı veya parola hatalı.";
            }
        }
    }
}
?>
<?php
$baslik = "Giriş";
require "inc/ust.php";
?>
<?php if (file_exists("assets/media/giris-koyu.mp4")): ?>
    <video class="giris-video" autoplay muted loop playsinline aria-hidden="true">
        <source src="assets/media/giris-koyu.mp4" type="video/mp4">
    </video>
    <div class="giris-perde" aria-hidden="true"></div>
<?php endif; ?>
<div class="giris-sayfa">
    <section class="giris-tanitim">
        <span class="etiket">Kişisel gözlem günlüğü</span>
        <h1>Gökyüzünü <span class="grad-yazi">kaydet</span>,<br>keşiflerini takip et.</h1>
        <p class="soluk">Gözlemlerini tarih, gök cismi ve hava durumuyla not al. NASA arşivinden uzay görüntülerini keşfet, beğendiklerini favorilerine ekle.</p>
        <ul class="ozellikler">
            <li><span class="ozellik-foto"><img src="<?= cisim_gorseli("Ay") ?>" alt="" onerror="this.remove()"></span> Gözlem kayıtları</li>
            <li><span class="ozellik-foto"><img src="<?= nasa_gorsel("GSFC_20171208_Archive_e002074") ?>" alt="" onerror="this.remove()"></span> NASA uzay galerisi</li>
            <li><span class="ozellik-foto"><img src="<?= cisim_gorseli("Gezegen") ?>" alt="" onerror="this.remove()"></span> Favori görüntüler</li>
        </ul>
    </section>

    <section class="kart giris-kart">
        <span class="giris-kilit"><?= ikon("kilit") ?></span>
        <h2>Giriş yap</h2>
        <p class="soluk">Devam etmek için hesabınla giriş yap.</p>

        <?php if ($hata !== ""): ?>
            <div class="mesaj mesaj-hata"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="post" class="form">
            <div class="form-alan">
                <label for="kullanici_adi">Kullanıcı adı</label>
                <input type="text" id="kullanici_adi" name="kullanici_adi" value="<?= htmlspecialchars($kullanici_adi) ?>" autocomplete="username" placeholder="ör. astrohuman" required>
            </div>
            <div class="form-alan">
                <label for="parola">Parola</label>
                <input type="password" id="parola" name="parola" autocomplete="current-password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="buton buton-genis">Giriş yap</button>
        </form>
        <p class="giris-not"><?= ikon("kilit") ?> Bilgileriniz bizde ve uzayda saklıdır.</p>
    </section>
</div>
<?php require "inc/alt.php"; ?>
