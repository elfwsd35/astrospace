<?php
// Uygulamada kullanılan SVG ikonlar. Emoji yerine çizgi ikonlar kullanılıyor.

function ikon($ad, $sinif = "ikon") {
    $yollar = [
        "ay"          => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>',
        "gunes"       => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        "gezegen"     => '<circle cx="12" cy="12" r="5"/><ellipse cx="12" cy="12" rx="10.5" ry="3.2" transform="rotate(-20 12 12)"/>',
        "yildiz"      => '<path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6l-5.4 2.9 1.2-6-4.5-4.2 6.1-.7z"/>',
        "takimyildiz" => '<path d="M4 18l5-6 5 3 6-9"/><circle cx="4" cy="18" r="1.6"/><circle cx="9" cy="12" r="1.6"/><circle cx="14" cy="15" r="1.6"/><circle cx="20" cy="6" r="1.6"/>',
        "meteor"      => '<circle cx="16.5" cy="7.5" r="3"/><path d="M14 10L4 20M11.5 6.5L6 12M18 13l-5.5 5.5"/>',
        "diger"       => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6"/>',
        "arti"        => '<path d="M12 5v14M5 12h14"/>',
        "duzenle"     => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M13.5 6.5l4 4"/>',
        "sil"         => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
        "cikis"       => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
        "kalp"        => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
        "takvim"      => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
        "bulut"       => '<path d="M7 18h10a4 4 0 0 0 .5-8 6 6 0 0 0-11.4 1.6A3.3 3.3 0 0 0 7 18z"/>',
        "liste"       => '<path d="M9 6h11M9 12h11M9 18h11M4.5 6h.01M4.5 12h.01M4.5 18h.01"/>',
        "geri"        => '<path d="M15 6l-6 6 6 6"/>',
        "kilit"       => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        "kamera"      => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
    ];

    $ic = $yollar[$ad] ?? $yollar["diger"];

    return '<svg class="' . $sinif . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
         . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . $ic . '</svg>';
}

// Gök cismi adını CSS sınıfı ve ikon adı olarak kullanılacak koda çevirir.
function cisim_kodu($cisim) {
    $kodlar = [
        "Ay"          => "ay",
        "Güneş"       => "gunes",
        "Gezegen"     => "gezegen",
        "Yıldız"      => "yildiz",
        "Takımyıldız" => "takimyildiz",
        "Meteor"      => "meteor",
        "Diğer"       => "diger",
    ];
    return $kodlar[$cisim] ?? "diger";
}

// Her gök cismi için NASA arşivinden bir fotoğraf (NASA görüntüleri kamu malıdır).
// Fotoğraf yüklenemezse kartta ikon görünmeye devam eder.
function cisim_gorseli($cisim) {
    $gorseller = [
        "ay"          => "GSFC_20171208_Archive_e001861",
        "gunes"       => "PIA26681",
        "gezegen"     => "PIA06193",
        "yildiz"      => "GSFC_20171208_Archive_e000191",
        "takimyildiz" => "iss006e40544",
        "meteor"      => "NHQ202108110003",
        "diger"       => "PIA15252",
    ];
    return nasa_gorsel($gorseller[cisim_kodu($cisim)]);
}

// NASA görüntü arşivindeki bir görselin adresini verir
function nasa_gorsel($id, $boyut = "medium") {
    return "https://images-assets.nasa.gov/image/$id/$id~$boyut.jpg";
}
