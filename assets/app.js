const FILTRE_ANAHTARI = "astrospace_filtre";
const GALERI_ANAHTARI = "astrospace_galeri";
const FAVORI_ANAHTARI = "astrospace_favoriler";

// NASA Image and Video Library: ücretsiz, API anahtarı gerektirmez
const NASA_API = "https://images-api.nasa.gov/search";

const KALP_SVG =
    '<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" ' +
    'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
    '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg>';

/* ---------- localStorage yardımcıları ---------- */

function guvenliOku(anahtar) {
    try {
        return localStorage.getItem(anahtar);
    } catch (e) {
        return null;
    }
}

function guvenliYaz(anahtar, deger) {
    try {
        localStorage.setItem(anahtar, deger);
    } catch (e) {
        // localStorage kullanılamıyorsa uygulama yine çalışsın
    }
}

function jsonOku(anahtar) {
    try {
        return JSON.parse(guvenliOku(anahtar));
    } catch (e) {
        return null;
    }
}

/* ---------- Gözlem filtresi ---------- */

function filtreUygula(cisim) {
    const kayitlar = document.querySelectorAll("[data-cisim]");
    let gorunen = 0;

    kayitlar.forEach(function (kayit) {
        const goster = cisim === "" || kayit.dataset.cisim === cisim;
        kayit.hidden = !goster;
        if (goster) {
            gorunen++;
        }
    });

    const bosMesaj = document.getElementById("filtre-bos");
    if (!bosMesaj) {
        return;
    }
    bosMesaj.hidden = gorunen !== 0;

    // Filtre sonucu boşsa seçilen gök cismine göre mesaj, fotoğraf ve buton hazırla
    if (gorunen === 0) {
        const secenek = document.querySelector('#filtre option[value="' + cisim + '"]');
        const gorsel = secenek ? secenek.dataset.gorsel : "";
        const foto = document.getElementById("filtre-bos-foto");

        const digerMi = cisim === "Diğer";
        document.getElementById("filtre-bos-baslik").textContent =
            digerMi ? "Henüz bu kategoride gözlemin yok" : "Henüz " + cisim + " gözlemin yok";
        document.querySelector("#filtre-bos-link span").textContent =
            digerMi ? "Gözlem ekle" : cisim + " gözlemi ekle";
        document.getElementById("filtre-bos-link").href = "ekle.php?cisim=" + encodeURIComponent(cisim);

        if (gorsel) {
            foto.src = gorsel;
            foto.hidden = false;
        } else {
            foto.hidden = true;
        }
        bosMesaj.classList.toggle("fotolu", Boolean(gorsel));
    }
}

/* ---------- NASA galerisi ---------- */

// Bir NASA kaydından ekranda göstereceğimiz bilgileri çıkarır
function gorselBilgisi(oge) {
    const veri = oge.data && oge.data[0];
    const linkler = oge.links || [];
    if (!veri || linkler.length === 0) {
        return null;
    }

    const orta = linkler.find(function (l) { return /~medium\./.test(l.href); });
    const kucuk = linkler.find(function (l) { return /~small\./.test(l.href); });
    const onizleme = linkler.find(function (l) { return l.rel === "preview"; });
    const secilen = orta || kucuk || onizleme;
    if (!secilen) {
        return null;
    }

    return {
        id: veri.nasa_id,
        baslik: veri.title,
        resim: secilen.href,
        tarih: (veri.date_created || "").slice(0, 10)
    };
}

function karistir(dizi) {
    const kopya = dizi.slice();
    for (let i = kopya.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [kopya[i], kopya[j]] = [kopya[j], kopya[i]];
    }
    return kopya;
}

async function galeriYukle(sorgu) {
    const galeri = document.getElementById("galeri");
    const durum = document.getElementById("galeri-durum");
    if (!galeri) {
        return;
    }

    // Seçili çipi işaretle
    document.querySelectorAll("#galeri-cipler .cip").forEach(function (cip) {
        cip.classList.toggle("aktif", cip.dataset.sorgu === sorgu);
    });

    galeri.innerHTML = "";
    durum.hidden = false;
    durum.textContent = "Görüntüler yükleniyor...";

    try {
        // year_start=2010: Hubble'ın eski kamerasının (WFPC2) köşesi siyah, basamaklı görüntülerini eler
        const adres = NASA_API + "?media_type=image&page_size=60&year_start=2010&q=" + encodeURIComponent(sorgu);
        const cevap = await fetch(adres);
        if (!cevap.ok) {
            throw new Error("API hatası: " + cevap.status);
        }

        const json = await cevap.json();
        const ogeler = (json.collection && json.collection.items) || [];
        const gorseller = karistir(ogeler.map(gorselBilgisi).filter(Boolean)).slice(0, 9);

        if (gorseller.length === 0) {
            durum.textContent = "Bu konu için görüntü bulunamadı.";
            return;
        }

        durum.hidden = true;
        gorseller.forEach(function (g) {
            galeri.appendChild(gorselKarti(g));
        });
    } catch (e) {
        durum.textContent = "NASA görüntüleri şu an yüklenemedi. İnternet bağlantını kontrol edip tekrar dene.";
    }
}

function gorselKarti(g) {
    const kart = document.createElement("figure");
    kart.className = "gorsel";

    const link = document.createElement("a");
    link.href = g.resim;
    link.target = "_blank";
    link.rel = "noopener";

    const resim = document.createElement("img");
    resim.src = g.resim;
    resim.alt = g.baslik;
    resim.loading = "lazy";
    resim.addEventListener("error", function () {
        kart.remove();
    });
    link.appendChild(resim);

    const alt = document.createElement("figcaption");
    const baslik = document.createElement("span");
    baslik.textContent = g.baslik;
    alt.appendChild(baslik);

    const kalp = document.createElement("button");
    kalp.type = "button";
    kalp.className = "kalp";
    kalp.innerHTML = KALP_SVG;
    kalpGuncelle(kalp, g.id);
    kalp.addEventListener("click", function () {
        favoriDegistir(g);
        kalpGuncelle(kalp, g.id);
    });

    kart.appendChild(link);
    kart.appendChild(alt);
    kart.appendChild(kalp);
    return kart;
}

/* ---------- Favoriler ---------- */

function favorileriAl() {
    const liste = jsonOku(FAVORI_ANAHTARI);
    return Array.isArray(liste) ? liste : [];
}

function favorideMi(id) {
    return favorileriAl().some(function (f) { return f.id === id; });
}

function favoriDegistir(g) {
    let favoriler = favorileriAl();

    if (favorideMi(g.id)) {
        favoriler = favoriler.filter(function (f) { return f.id !== g.id; });
    } else {
        favoriler.push({ id: g.id, baslik: g.baslik, resim: g.resim });
    }

    guvenliYaz(FAVORI_ANAHTARI, JSON.stringify(favoriler));
    favorileriGoster();
}

function kalpGuncelle(buton, id) {
    const secili = favorideMi(id);
    buton.classList.toggle("secili", secili);
    const yazi = secili ? "Favorilerden çıkar" : "Favorilere ekle";
    buton.title = yazi;
    buton.setAttribute("aria-label", yazi);
}

function favorileriGoster() {
    const alan = document.getElementById("favori-alani");
    const liste = document.getElementById("favori-listesi");
    if (!alan || !liste) {
        return;
    }

    const favoriler = favorileriAl();
    liste.innerHTML = "";
    alan.hidden = favoriler.length === 0;

    favoriler.forEach(function (f) {
        const a = document.createElement("a");
        a.href = f.resim;
        a.target = "_blank";
        a.rel = "noopener";
        a.className = "favori";
        a.title = f.baslik;

        const resim = document.createElement("img");
        resim.src = f.resim;
        resim.alt = f.baslik;
        resim.loading = "lazy";
        a.appendChild(resim);

        liste.appendChild(a);
    });
}

/* ---------- Sayfa açılınca ---------- */

document.addEventListener("DOMContentLoaded", function () {
    // Gözlem filtresi
    const filtre = document.getElementById("filtre");
    if (filtre) {
        let kayitliFiltre = guvenliOku(FILTRE_ANAHTARI) || "";
        const gecerli = Array.from(filtre.options).some(function (o) {
            return o.value === kayitliFiltre;
        });
        if (!gecerli) {
            kayitliFiltre = "";
        }

        filtre.value = kayitliFiltre;
        filtreUygula(kayitliFiltre);

        filtre.addEventListener("change", function () {
            filtreUygula(filtre.value);
            guvenliYaz(FILTRE_ANAHTARI, filtre.value);
        });
    }

    // İstatistik kartları: tıklanınca filtreyi ayarla ve gözlem listesine kaydır
    document.querySelectorAll(".istatistik-link").forEach(function (kart) {
        kart.addEventListener("click", function (olay) {
            olay.preventDefault();
            if (filtre) {
                filtre.value = kart.dataset.filtre;
                filtreUygula(filtre.value);
                guvenliYaz(FILTRE_ANAHTARI, filtre.value);
            }
            document.getElementById("kayitlar").scrollIntoView({ behavior: "smooth" });
        });
    });

    // NASA galerisi
    const cipler = document.querySelectorAll("#galeri-cipler .cip");
    if (cipler.length > 0) {
        const gecerliSorgular = Array.from(cipler).map(function (c) { return c.dataset.sorgu; });
        let sorgu = guvenliOku(GALERI_ANAHTARI);
        if (!gecerliSorgular.includes(sorgu)) {
            sorgu = gecerliSorgular[0];
        }

        cipler.forEach(function (cip) {
            cip.addEventListener("click", function () {
                guvenliYaz(GALERI_ANAHTARI, cip.dataset.sorgu);
                galeriYukle(cip.dataset.sorgu);
            });
        });

        document.getElementById("galeri-yenile").addEventListener("click", function () {
            galeriYukle(guvenliOku(GALERI_ANAHTARI) || gecerliSorgular[0]);
        });

        galeriYukle(sorgu);
        favorileriGoster();
    }
});
