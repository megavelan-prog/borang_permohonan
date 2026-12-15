
<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/'
]);

session_start();

// AMBIL MESEJ DAN RALAT
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

// ESCAPE OUTPUT
function e($v) {
    return htmlspecialchars(
        (string)($v ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// SESSION
function dariSession() {
    return $_SESSION['data'] ?? [];
}

// COOKIES
function dariCookies() {

    if (!isset($_COOKIE['data'])) {
        return [];
    }

    return json_decode($_COOKIE['data'], true) ?: [];
}

// MYSQL
function dariMysql() {

    try {

        $pdo = new PDO(
            "mysql:host=localhost;dbname=permohonan_db;charset=utf8mb4",
            "root",
            ""
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo->query("
            SELECT nama, telefon, emel, umur, kelas,
                   nama_ibu_bapa, telefon_ibu_bapa,
                   tarikh_mula, tarikh_akhir
            FROM permohonan
            ORDER BY id ASC
            LIMIT 1
        ")->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $ex) {

        return [];
    }
}

// PILIH STORAN
$papar = $_GET['papar'] ?? '';

$prefill = [];
$notis = '';

$nama_papar = [
    'session' => 'Session',
    'cookies' => 'Cookies',
    'mysql' => 'MySQL'
];

if (isset($nama_papar[$papar])) {

    if ($papar === 'session') {
        $prefill = dariSession();

    } elseif ($papar === 'cookies') {
        $prefill = dariCookies();

    } elseif ($papar === 'mysql') {
        $prefill = dariMysql();
    }

    $notis = $prefill
        ? ['info', 'Data dipaparkan daripada ' . $nama_papar[$papar]]
        : ['warning', 'Tiada data dalam ' . $nama_papar[$papar]];

} else {

    $prefill = dariSession() ?: dariCookies();
}

// PAPAR NILAI
function nilai($old, $prefill, $k) {

    return e($old[$k] ?? $prefill[$k] ?? '');
}

// PAPAR RALAT
function err($errors, $k) {

    return isset($errors[$k])
        ? '<div class="invalid-feedback d-block">'
            . e($errors[$k]) .
          '</div>'
        : '';
}

// CLASS VALIDASI
function cls($errors, $k) {

    return isset($errors[$k])
        ? ' is-invalid'
        : '';
}

// PAPAR BORANG
require 'borang.view.php';

