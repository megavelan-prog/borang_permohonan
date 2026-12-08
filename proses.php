
<?php

// ---------- SESSION ----------
session_set_cookie_params(['lifetime' => 0, 'path' => '/']);
session_start();

define('TEMPOH_COOKIES', 30);

// ---------- CLEAR SESSION ----------
if (isset($_GET['clear']) && $_GET['clear'] === 'session') {
    unset($_SESSION['data']);
    exit;
}

// ---------- CHECK POST ----------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// ---------- AMBIL DATA BORANG ----------
$data = [
    'nama'             => trim($_POST['nama'] ?? ''),
    'telefon'          => trim($_POST['telefon'] ?? ''),
    'emel'             => trim($_POST['emel'] ?? ''),
    'umur'             => trim($_POST['umur'] ?? ''),
    'kelas'            => trim($_POST['kelas'] ?? ''),
    'nama_ibu_bapa'    => trim($_POST['nama_ibu_bapa'] ?? ''),
    'telefon_ibu_bapa' => trim($_POST['telefon_ibu_bapa'] ?? ''),
    'tarikh_mula'      => trim($_POST['tarikh_mula'] ?? ''),
    'tarikh_akhir'     => trim($_POST['tarikh_akhir'] ?? '')
];

// ---------- VALIDASI ----------
$errors = [];

// Nama pelajar
if ($data['nama'] === '') {
    $errors['nama'] = 'Nama pelajar wajib diisi';
}

// Telefon pelajar
if ($data['telefon'] === '') {
    $errors['telefon'] = 'No. telefon wajib diisi';
} elseif (!preg_match('/^01\d-?\d{7,8}$/', $data['telefon'])) {
    $errors['telefon'] = 'No. telefon tidak sah. Contoh: 012-3456789';
}

// Emel
if ($data['emel'] === '') {
    $errors['emel'] = 'Emel wajib diisi';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = 'Format emel tidak sah';
}

// Umur
if ($data['umur'] === '') {
    $errors['umur'] = 'Umur wajib diisi';
} elseif (
    filter_var($data['umur'], FILTER_VALIDATE_INT) === false ||
    (int)$data['umur'] < 1 ||
    (int)$data['umur'] > 100
) {
    $errors['umur'] = 'Umur mestilah antara 1 hingga 100';
}

// Kelas
if ($data['kelas'] === '') {
    $errors['kelas'] = 'Kelas wajib diisi';
}

// Nama ibu bapa
if ($data['nama_ibu_bapa'] === '') {
    $errors['nama_ibu_bapa'] = 'Nama ibu bapa / penjaga wajib diisi';
}

// Telefon ibu bapa
if ($data['telefon_ibu_bapa'] === '') {
    $errors['telefon_ibu_bapa'] = 'No. telefon ibu bapa wajib diisi';
} elseif (!preg_match('/^01\d-?\d{7,8}$/', $data['telefon_ibu_bapa'])) {
    $errors['telefon_ibu_bapa'] = 'No. telefon ibu bapa tidak sah';
}

// Tarikh mula
$mula = DateTime::createFromFormat('!Y-m-d', $data['tarikh_mula']);

if (
    !$mula ||
    $mula->format('Y-m-d') !== $data['tarikh_mula']
) {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula yang sah';
}

// Tarikh akhir
$akhir = DateTime::createFromFormat('!Y-m-d', $data['tarikh_akhir']);

if (
    !$akhir ||
    $akhir->format('Y-m-d') !== $data['tarikh_akhir']
) {
    $errors['tarikh_akhir'] = 'Sila pilih tarikh akhir yang sah';
} elseif ($mula && $akhir < $mula) {
    $errors['tarikh_akhir'] =
        'Tarikh akhir tidak boleh lebih awal daripada tarikh mula';
}

// ---------- JIKA ADA RALAT ----------
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit;
}

// ---------- 1. SIMPAN SESSION ----------
$_SESSION['data'] = $data;

// ---------- 2. SIMPAN COOKIES ----------
setcookie(
    'data',
    json_encode($data),
    time() + TEMPOH_COOKIES,
    '/'
);

// ---------- 3. SIMPAN MYSQL ----------
try {

    // Sambungan MySQL
    $pdo = new PDO(
        "mysql:host=localhost;charset=utf8mb4",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cipta database
    $pdo->exec("
        CREATE DATABASE IF NOT EXISTS permohonan_db
    ");

    $pdo->exec("USE permohonan_db");

    // Cipta table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS permohonan (

            id INT AUTO_INCREMENT PRIMARY KEY,

            nama VARCHAR(100) NOT NULL,
            telefon VARCHAR(20) NOT NULL,
            emel VARCHAR(100) NOT NULL,

            umur INT NOT NULL,
            kelas VARCHAR(50) NOT NULL,

            nama_ibu_bapa VARCHAR(100) NOT NULL,
            telefon_ibu_bapa VARCHAR(20) NOT NULL,

            tarikh_mula DATE NOT NULL,
            tarikh_akhir DATE NOT NULL,

            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Semak column sedia ada
    $existingColumns = $pdo->query(
        "SHOW COLUMNS FROM permohonan"
    )->fetchAll(PDO::FETCH_COLUMN);

    // Tambah column jika table lama sudah wujud
    $columns = [

        'umur' => "
            ALTER TABLE permohonan
            ADD COLUMN umur INT NULL
        ",

        'kelas' => "
            ALTER TABLE permohonan
            ADD COLUMN kelas VARCHAR(50) NULL
        ",

        'nama_ibu_bapa' => "
            ALTER TABLE permohonan
            ADD COLUMN nama_ibu_bapa VARCHAR(100) NULL
        ",

        'telefon_ibu_bapa' => "
            ALTER TABLE permohonan
            ADD COLUMN telefon_ibu_bapa VARCHAR(20) NULL
        ",

        'tarikh_mula' => "
            ALTER TABLE permohonan
            ADD COLUMN tarikh_mula DATE NULL
        ",

        'tarikh_akhir' => "
            ALTER TABLE permohonan
            ADD COLUMN tarikh_akhir DATE NULL
        "
    ];

    foreach ($columns as $column => $sql) {

        if (!in_array($column, $existingColumns, true)) {
            $pdo->exec($sql);
        }

    }

    // Masukkan data ke dalam database
    $stmt = $pdo->prepare("

        INSERT INTO permohonan (

            nama,
            telefon,
            emel,
            umur,
            kelas,
            nama_ibu_bapa,
            telefon_ibu_bapa,
            tarikh_mula,
            tarikh_akhir

        ) VALUES (

            :nama,
            :telefon,
            :emel,
            :umur,
            :kelas,
            :nama_ibu_bapa,
            :telefon_ibu_bapa,
            :tarikh_mula,
            :tarikh_akhir

        )

    ");

    $stmt->execute([

        ':nama' => $data['nama'],
        ':telefon' => $data['telefon'],
        ':emel' => $data['emel'],
        ':umur' => $data['umur'],
        ':kelas' => $data['kelas'],
        ':nama_ibu_bapa' => $data['nama_ibu_bapa'],
        ':telefon_ibu_bapa' => $data['telefon_ibu_bapa'],
        ':tarikh_mula' => $data['tarikh_mula'],
        ':tarikh_akhir' => $data['tarikh_akhir']

    ]);

} catch (PDOException $e) {

    $_SESSION['errors'] = [
        'nama' => 'Ralat MySQL: ' . $e->getMessage()
    ];

    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit;
}

// ---------- BERJAYA ----------
$_SESSION['flash'] = 'Permohonan cuti berjaya dihantar!';

header("Location: index.php");
exit;

?>
