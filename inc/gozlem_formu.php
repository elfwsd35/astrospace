<?php foreach ($hatalar as $h): ?>
    <div class="mesaj mesaj-hata"><?= htmlspecialchars($h) ?></div>
<?php endforeach; ?>

<form method="post" class="form">
    <fieldset class="form-alan">
        <legend>Gök cismi</legend>
        <div class="secim-izgara">
            <?php foreach (CISIMLER as $c): ?>
                <label class="secim">
                    <input type="radio" name="cisim" value="<?= $c ?>" <?= $cisim === $c ? "checked" : "" ?> required>
                    <span class="secim-kutu rozet-<?= cisim_kodu($c) ?>">
                        <span class="secim-ikon"><?= ikon(cisim_kodu($c)) ?><img src="<?= cisim_gorseli($c) ?>" alt="" loading="lazy" onerror="this.remove()"></span>
                        <?= $c ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <div class="form-ikili">
        <div class="form-alan">
            <label for="tarih">Gözlem tarihi</label>
            <input type="date" id="tarih" name="tarih" value="<?= htmlspecialchars($tarih) ?>" max="<?= date("Y-m-d") ?>" required>
        </div>

        <fieldset class="form-alan">
            <legend>Hava durumu</legend>
            <div class="segment">
                <?php foreach (HAVA_DURUMLARI as $hd): ?>
                    <label>
                        <input type="radio" name="hava" value="<?= $hd ?>" <?= $hava === $hd ? "checked" : "" ?> required>
                        <span><?= $hd ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
    </div>

    <div class="form-alan">
        <label for="not">Not <small>(isteğe bağlı, en fazla 500 karakter)</small></label>
        <textarea id="not" name="not" maxlength="500" placeholder="Ne gördün? Teleskop, konum, dikkat çeken detaylar..."><?= htmlspecialchars($not) ?></textarea>
    </div>

    <div class="form-butonlar">
        <a href="index.php" class="buton buton-ikincil">Vazgeç</a>
        <button type="submit" class="buton"><?= $buton_yazisi ?></button>
    </div>
</form>
