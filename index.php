
<?php
session_set_cookie_params(['lifetime' => 0, 'path' => '/']);
session_start();

// Ambil mesej dan ralat
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$flash = $_SESSION['flash'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

// Escape output
function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

// ---------- SESSION ----------
function dariSession() {
    return $_SESSION['data'] ?? [];
}

// ---------- COOKIES ----------
function dariCookies() {
    return isset($_COOKIE['data'])
        ? (json_decode($_COOKIE['data'], true) ?: [])
        : [];
}

// ---------- MYSQL ----------
function dariMysql() {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=permohonan_db;charset=utf8mb4",
            "root",
            ""
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo->query("
            SELECT nama, telefon, emel, umur, kelas,
                   tarikh_mula, tarikh_akhir,
                   nama_ibu_bapa, telefon_ibu_bapa
            FROM permohonan
            ORDER BY id DESC
            LIMIT 1
        ")->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {
        return [];
    }
}

// ---------- PILIH STORAN ----------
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
    } else {
        $prefill = dariMysql();
    }

    $notis = $prefill
        ? ['info', 'Data dipaparkan daripada ' . $nama_papar[$papar]]
        : ['warning', 'Tiada data dalam ' . $nama_papar[$papar]];

} else {
    $prefill = dariSession() ?: dariCookies();
}

// ---------- PAPAR NILAI ----------
function nilai($old, $prefill, $k) {
    return e($old[$k] ?? $prefill[$k] ?? '');
}

// ---------- PAPAR RALAT ----------
function err($errors, $k) {
    return isset($errors[$k])
        ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>'
        : '';
}

function cls($errors, $k) {
    return isset($errors[$k]) ? ' is-invalid' : '';
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body style="background-color:#f3e8ff;">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-12 col-md-9 col-lg-7">

            <!-- BUTANG STORAN -->
            <form action="index.php" method="get"
                  class="text-end mb-3">

                <button type="submit" name="papar" value="session"
                        class="btn text-white"
                        style="background-color:#6f42c1;">
                    Session
                </button>

                <button type="submit" name="papar" value="cookies"
                        class="btn btn-warning">
                    Cookies
                </button>

                <button type="submit" name="papar" value="mysql"
                        class="btn btn-success">
                    MySQL
                </button>

            </form>

            <!-- BORANG -->
            <form action="proses.php" method="post" novalidate>

                <div class="card shadow border-0">

                    <!-- HEADER -->
                    <div class="card-header text-white text-center py-4"
                         style="background-color:#6f42c1;">

                        <h3 class="mb-1">
                            Borang Permohonan Cuti Sekolah
                        </h3>

                        <p class="mb-0">
                            Sila lengkapkan semua maklumat
                        </p>

                    </div>

                    <div class="card-body p-4">

                        <!-- MESEJ -->
                        <?php if ($flash): ?>
                            <div class="alert alert-success">
                                <?= e($flash) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($notis): ?>
                            <div class="alert alert-<?= e($notis[0]) ?>">
                                <?= e($notis[1]) ?>
                            </div>
                        <?php endif; ?>

                        <!-- MAKLUMAT PELAJAR -->
                        <h5 class="mb-3" style="color:#6f42c1;">
                            Maklumat Pelajar
                        </h5>

                        <!-- NAMA -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Pelajar <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="nama" name="nama"
                                   class="form-control<?= cls($errors,'nama') ?>"
                                   value="<?= nilai($old,$prefill,'nama') ?>"
                                   placeholder="Masukkan nama penuh"
                                   required>

                            <?= err($errors,'nama') ?>
                        </div>

                        <!-- TELEFON PELAJAR -->
                        <div class="mb-3">
                            <label for="telefon" class="form-label">
                                No. Telefon Pelajar <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="telefon" name="telefon"
                                   class="form-control<?= cls($errors,'telefon') ?>"
                                   value="<?= nilai($old,$prefill,'telefon') ?>"
                                   placeholder="Contoh: 012-3456789"
                                   required>

                            <?= err($errors,'telefon') ?>
                        </div>

                        <!-- EMEL -->
                        <div class="mb-3">
                            <label for="emel" class="form-label">
                                Emel <span class="text-danger">*</span>
                            </label>

                            <input type="email" id="emel" name="emel"
                                   class="form-control<?= cls($errors,'emel') ?>"
                                   value="<?= nilai($old,$prefill,'emel') ?>"
                                   placeholder="Contoh: pelajar@gmail.com"
                                   required>

                            <?= err($errors,'emel') ?>
                        </div>

                        <!-- UMUR -->
                        <div class="mb-3">
                            <label for="umur" class="form-label">
                                Umur <span class="text-danger">*</span>
                            </label>

                            <input type="number" id="umur" name="umur"
                                   class="form-control<?= cls($errors,'umur') ?>"
                                   value="<?= nilai($old,$prefill,'umur') ?>"
                                   placeholder="Masukkan umur"
                                   min="1" max="100" required>

                            <?= err($errors,'umur') ?>
                        </div>

                        <!-- KELAS -->
                        <div class="mb-3">
                            <label for="kelas" class="form-label">
                                Kelas <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="kelas" name="kelas"
                                   class="form-control<?= cls($errors,'kelas') ?>"
                                   value="<?= nilai($old,$prefill,'kelas') ?>"
                                   placeholder="Contoh: 5 Bestari"
                                   required>

                            <?= err($errors,'kelas') ?>
                        </div>

                        <hr>

                        <!-- MAKLUMAT IBU BAPA -->
                        <h5 class="mb-3" style="color:#6f42c1;">
                            Maklumat Ibu Bapa / Penjaga
                        </h5>

                        <!-- NAMA IBU BAPA -->
                        <div class="mb-3">
                            <label for="nama_ibu_bapa" class="form-label">
                                Nama Ibu Bapa / Penjaga
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="nama_ibu_bapa"
                                   name="nama_ibu_bapa"
                                   class="form-control<?= cls($errors,'nama_ibu_bapa') ?>"
                                   value="<?= nilai($old,$prefill,'nama_ibu_bapa') ?>"
                                   placeholder="Masukkan nama ibu bapa / penjaga"
                                   required>

                            <?= err($errors,'nama_ibu_bapa') ?>
                        </div>

                        <!-- TELEFON IBU BAPA -->
                        <div class="mb-3">
                            <label for="telefon_ibu_bapa" class="form-label">
                                No. Telefon Ibu Bapa / Penjaga
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="telefon_ibu_bapa"
                                   name="telefon_ibu_bapa"
                                   class="form-control<?= cls($errors,'telefon_ibu_bapa') ?>"
                                   value="<?= nilai($old,$prefill,'telefon_ibu_bapa') ?>"
                                   placeholder="Contoh: 012-3456789"
                                   required>

                            <?= err($errors,'telefon_ibu_bapa') ?>
                        </div>

                        <hr>

                        <!-- MAKLUMAT CUTI -->
                        <h5 class="mb-3" style="color:#6f42c1;">
                            Maklumat Permohonan Cuti
                        </h5>

                        <!-- TARIKH MULA -->
                        <div class="mb-3">
                            <label for="tarikh_mula" class="form-label">
                                Tarikh Mula Cuti
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" id="tarikh_mula"
                                   name="tarikh_mula"
                                   class="form-control<?= cls($errors,'tarikh_mula') ?>"
                                   value="<?= nilai($old,$prefill,'tarikh_mula') ?>"
                                   required>

                            <?= err($errors,'tarikh_mula') ?>
                        </div>

                        <!-- TARIKH AKHIR -->
                        <div class="mb-3">
                            <label for="tarikh_akhir" class="form-label">
                                Tarikh Akhir Cuti
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" id="tarikh_akhir"
                                   name="tarikh_akhir"
                                   class="form-control<?= cls($errors,'tarikh_akhir') ?>"
                                   value="<?= nilai($old,$prefill,'tarikh_akhir') ?>"
                                   required>

                            <?= err($errors,'tarikh_akhir') ?>
                        </div>

                        <!-- HANTAR -->
                        <button type="submit"
                                class="btn text-white w-100 mt-3"
                                style="background-color:#6f42c1;">
                            Hantar Permohonan
                        </button>

                        <hr>

                        <!-- PENERANGAN STORAN -->
                        <div class="small text-muted">
                            <div>
                                <b>Session:</b>
                                Data tamat selepas sesi browser berakhir.
                            </div>

                            <div>
                                <b>Cookies:</b>
                                Data tamat selepas 30 saat.
                            </div>

                            <div>
                                <b>MySQL:</b>
                                Data disimpan secara kekal.
                            </div>
                        </div>

                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
