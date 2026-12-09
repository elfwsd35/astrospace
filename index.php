<?php
require "inc/fonksiyonlar.php";
giris_gerekli();

$mesaj = $_SESSION["mesaj"] ?? "";
$hata  = $_SESSION["hata"] ?? "";
unset($_SESSION["mesaj"], $_SESSION["hata"]);

$gozlemler = json_oku("data/gozlemler.json");
$dosya_hatasi = ($gozlemler === null);

// İstatistikler
$toplam = 0;
$bu_ay = 0;
$en_cok = "-";

if (!$dosya_hatasi) {
    usort($gozlemler, function ($a, $b) {
        return strcmp($b["tarih"], $a["tarih"]);
    });

    $toplam = count($gozlemler);

    foreach ($gozlemler as $g) {
        if (substr($g["tarih"], 0, 7) === date("Y-m")) {
            $bu_ay++;
        }
    }

    if ($toplam > 0) {
        $sayac = array_count_values(array_column($gozlemler, "cisim"));
        arsort($sayac);
        $en_cok = array_key_first($sayac);
    }
}

$baslik = "Gözlemlerim";
require "inc/ust.php";
?>

<section class="karsilama">
    <div>
        <span class="etiket">Gözlem paneli</span>
        <h1>Merhaba, <span class="grad-yazi"><?= htmlspecialchars($_SESSION["kullanici"]) ?></span></h1>
        <p class="soluk">Bu gece gökyüzünde ne gördün?</p>
    </div>
    <a href="ekle.php" class="buton"><?= ikon("arti") ?> Yeni gözlem</a>
</section>

<section class="istatistikler">
    <a href="#kayitlar" class="istatistik istatistik-link" data-filtre="" title="Tüm gözlemleri göster">
        <span class="istatistik-ikon rozet-gezegen">
            <?= ikon("liste") ?>
            <img src="<?= nasa_gorsel("GSFC_20171208_Archive_e002074") ?>" alt="" onerror="this.remove()">
        </span>
        <div><strong><?= $toplam ?></strong><span>Toplam gözlem</span></div>
    </a>
    <div class="istatistik">
        <span class="istatistik-ikon rozet-takimyildiz">
            <?= ikon("takvim") ?>
            <img src="<?= nasa_gorsel("GSFC_20171208_Archive_e000383") ?>" alt="" onerror="this.remove()">
        </span>
        <div><strong><?= $bu_ay ?></strong><span>Bu ayki gözlem</span></div>
    </div>
    <a href="#kayitlar" class="istatistik istatistik-link" data-filtre="<?= $en_cok === "-" ? "" : htmlspecialchars($en_cok) ?>" title="Bu gök cisminin gözlemlerini göster">
        <span class="istatistik-ikon rozet-gunes">
            <?= ikon($en_cok === "-" ? "yildiz" : cisim_kodu($en_cok)) ?>
            <?php if ($en_cok !== "-"): ?>
                <img src="<?= cisim_gorseli($en_cok) ?>" alt="" onerror="this.remove()">
            <?php endif; ?>
        </span>
        <div><strong><?= htmlspecialchars($en_cok) ?></strong><span>En çok gözlenen</span></div>
    </a>
</section>

<?php if ($mesaj !== ""): ?>
    <div class="mesaj mesaj-basari"><?= htmlspecialchars($mesaj) ?></div>
<?php endif; ?>

<?php if ($hata !== ""): ?>
    <div class="mesaj mesaj-hata"><?= htmlspecialchars($hata) ?></div>
<?php endif; ?>

<section class="bolum" id="kayitlar">
    <div class="bolum-baslik">
        <h2>Gözlem kayıtları</h2>
        <?php if (!$dosya_hatasi && $toplam > 0): ?>
            <div class="filtre">
                <label for="filtre">Filtre</label>
                <select id="filtre">
                    <option value="">Tüm gök cisimleri</option>
                    <?php foreach (CISIMLER as $c): ?>
                        <option value="<?= $c ?>" data-gorsel="<?= $c === "Diğer" ? "" : cisim_gorseli($c) ?>"><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($dosya_hatasi): ?>
        <div class="mesaj mesaj-hata">Gözlem dosyası okunamadı.</div>
    <?php elseif ($toplam === 0): ?>
        <div class="bos-durum">
            <span class="bos-ikon"><?= ikon("gezegen") ?></span>
            <h3>Henüz kayıt eklenmedi.</h3>
            <p class="soluk">İlk gözlemini ekleyerek günlüğüne başla.</p>
            <a href="ekle.php" class="buton"><?= ikon("arti") ?> İlk gözlemi ekle</a>
        </div>
    <?php else: ?>
        <div class="kayitlar">
            <?php foreach ($gozlemler as $g): ?>
                <?php $kod = cisim_kodu($g["cisim"]); ?>
                <article class="kayit" data-cisim="<?= htmlspecialchars($g["cisim"]) ?>">
                    <div class="kayit-gorsel rozet-<?= $kod ?>">
                        <img src="<?= cisim_gorseli($g["cisim"]) ?>" alt="" loading="lazy" onerror="this.remove()">
                        <span class="kayit-ikon"><?= ikon($kod) ?></span>
                    </div>
                    <div class="kayit-ust">
                        <h3><?= htmlspecialchars($g["cisim"]) ?></h3>
                        <span class="kayit-tarih"><?= ikon("takvim", "ikon ikon-kucuk") ?> <?= htmlspecialchars($g["tarih"]) ?></span>
                    </div>

                    <span class="hava-cip"><?= ikon("bulut", "ikon ikon-kucuk") ?> <?= htmlspecialchars($g["hava"]) ?></span>

                    <p class="kayit-not <?= $g["not"] === "" ? "kayit-not-bos" : "" ?>">
                        <?= $g["not"] !== "" ? htmlspecialchars($g["not"]) : "Not eklenmedi." ?>
                    </p>

                    <div class="kayit-alt">
                        <span class="kayit-id">#<?= htmlspecialchars(substr($g["id"], -5)) ?></span>
                        <div class="islemler">
                            <a href="duzenle.php?id=<?= urlencode($g["id"]) ?>" class="ikon-buton" title="Düzenle" aria-label="Düzenle"><?= ikon("duzenle") ?></a>
                            <form method="post" action="sil.php" onsubmit="return confirm('Bu gözlem silinsin mi?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($g["id"]) ?>">
                                <button type="submit" class="ikon-buton ikon-buton-tehlike" title="Sil" aria-label="Sil"><?= ikon("sil") ?></button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div id="filtre-bos" class="filtre-bos" hidden>
            <img id="filtre-bos-foto" class="filtre-bos-foto" alt="" hidden>
            <div class="filtre-bos-icerik">
                <h3 id="filtre-bos-baslik">Uygun kayıt bulunamadı.</h3>
                <p class="soluk">Bu gök cismi için henüz bir gözlem kaydetmedin.</p>
                <a id="filtre-bos-link" href="ekle.php" class="buton"><?= ikon("arti") ?> <span>Gözlem ekle</span></a>
            </div>
        </div>
    <?php endif; ?>
</section>

<section class="bolum">
    <div class="bolum-baslik">
        <div>
            <h2>NASA uzay galerisi</h2>
            <p class="soluk">Görüntüler NASA arşivinden canlı olarak çekilir. Beğendiklerini favorilerine ekle.</p>
        </div>
        <button type="button" id="galeri-yenile" class="buton buton-ikincil">Yeni görüntüler</button>
    </div>

    <div class="cipler" id="galeri-cipler">
        <button type="button" class="cip" data-sorgu="nebula hubble">Bulutsu</button>
        <button type="button" class="cip" data-sorgu="spiral galaxy hubble">Galaksi</button>
        <button type="button" class="cip" data-sorgu="full moon">Ay</button>
        <button type="button" class="cip" data-sorgu="saturn cassini">Satürn</button>
        <button type="button" class="cip" data-sorgu="jupiter juno">Jüpiter</button>
        <button type="button" class="cip" data-sorgu="mars curiosity rover">Mars</button>
        <button type="button" class="cip" data-sorgu="aurora borealis from space station">Kutup ışıkları</button>
    </div>

    <p id="galeri-durum" class="galeri-durum">Görüntüler yükleniyor...</p>
    <div id="galeri" class="galeri"></div>

    <div id="favori-alani" class="favori-alani" hidden>
        <h3><?= ikon("kalp", "ikon ikon-kucuk") ?> Favori görüntülerim</h3>
        <div id="favori-listesi" class="favori-serit"></div>
    </div>
</section>

<?php require "inc/alt.php"; ?>
