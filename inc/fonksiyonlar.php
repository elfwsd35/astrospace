<?php
date_default_timezone_set("Europe/Istanbul");

require __DIR__ . "/ikonlar.php";

const CISIMLER = ["Ay", "Güneş", "Gezegen", "Yıldız", "Takımyıldız", "Meteor", "Diğer"];
const HAVA_DURUMLARI = ["Açık", "Parçalı bulutlu", "Bulutlu"];
function json_oku($dosya) {
    if (!file_exists($dosya)) {
        return [];
    }

    $icerik = file_get_contents($dosya);
    if ($icerik === false) {
        return null;
    }

    if (trim($icerik) === "") {
        return [];
    }

    $veri = json_decode($icerik, true);
    if (!is_array($veri)) {
        return null;
    }

    return $veri;
}
function giris_gerekli() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["kullanici"])) {
        header("Location: login.php");
        exit;
    }
}
function json_yaz($dosya, $veri) {
    $json = json_encode($veri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    return file_put_contents($dosya, $json, LOCK_EX) !== false;
}

function gozlem_dogrula($tarih, $cisim, $hava, $not) {
    $hatalar = [];

    if ($tarih === "") {
        $hatalar[] = "Tarih boş bırakılamaz.";
    } else {
        $d = DateTime::createFromFormat("Y-m-d", $tarih);
        if (!$d || $d->format("Y-m-d") !== $tarih) {
            $hatalar[] = "Tarih geçerli bir tarih olmalı.";
        } elseif ($tarih > date("Y-m-d")) {
            $hatalar[] = "Gözlem tarihi ileri bir tarih olamaz.";
        }
    }

    if (!in_array($cisim, CISIMLER, true)) {
        $hatalar[] = "Lütfen listeden bir gök cismi seçin.";
    }

    if (!in_array($hava, HAVA_DURUMLARI, true)) {
        $hatalar[] = "Lütfen listeden bir hava durumu seçin.";
    }

    if (mb_strlen($not) > 500) {
        $hatalar[] = "Not en fazla 500 karakter olabilir.";
    }

    return $hatalar;
}
function gozlem_sirasi_bul($gozlemler, $id) {
    foreach ($gozlemler as $sira => $g) {
        if ($g["id"] === $id) {
            return $sira;
        }
    }
    return -1;
}