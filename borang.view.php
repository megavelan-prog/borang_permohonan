
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti Sekolah</title>

    <!-- BOOTSTRAP 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-9 col-lg-7">

            <!-- BUTANG STORAN -->
            <form action="index.php" method="get" class="text-end mb-3">

                <button type="submit" name="papar" value="session"
                        class="btn btn-primary">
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

            <!-- BORANG PERMOHONAN -->
            <form action="proses.php" method="post">

                <div class="card shadow border-0">

                    <!-- HEADER -->
                    <div class="card-header bg-primary text-white text-center py-4">

                        <h3 class="mb-2">
                            Borang Permohonan Cuti Sekolah
                        </h3>

                        <p class="mb-0">
                            Sila lengkapkan semua maklumat
                        </p>

                    </div>

                    <div class="card-body p-4">

                        <!-- MESEJ BERJAYA -->
                        <?php if ($flash): ?>

                            <div class="alert alert-success">
                                <?= e($flash) ?>
                            </div>

                        <?php endif; ?>

                        <!-- NOTIS STORAN -->
                        <?php if ($notis): ?>

                            <div class="alert alert-<?= e($notis[0]) ?>">
                                <?= e($notis[1]) ?>
                            </div>

                        <?php endif; ?>

                        <!-- SEKSYEN 1: MAKLUMAT PELAJAR -->
                        <h5 class="text-primary mb-3">
                            1. Maklumat Pelajar
                        </h5>

                        <hr>

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label for="nama" class="form-label">
                                Nama Pelajar <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   id="nama"
                                   name="nama"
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

                            <input type="tel"
                                   id="telefon"
                                   name="telefon"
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

                            <input type="email"
                                   id="emel"
                                   name="emel"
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

                            <input type="number"
                                   id="umur"
                                   name="umur"
                                   class="form-control<?= cls($errors,'umur') ?>"
                                   value="<?= nilai($old,$prefill,'umur') ?>"
                                   placeholder="Masukkan umur"
                                   min="1"
                                   max="100"
                                   required>

                            <?= err($errors,'umur') ?>

                        </div>

                        <!-- KELAS -->
                        <div class="mb-3">

                            <label for="kelas" class="form-label">
                                Kelas <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   id="kelas"
                                   name="kelas"
                                   class="form-control<?= cls($errors,'kelas') ?>"
                                   value="<?= nilai($old,$prefill,'kelas') ?>"
                                   placeholder="Contoh: 5 Bestari"
                                   required>

                            <?= err($errors,'kelas') ?>

                        </div>


                        <!-- SEKSYEN 2: MAKLUMAT IBU BAPA -->
                        <h5 class="text-primary mt-4 mb-3">
                            2. Maklumat Ibu Bapa / Penjaga
                        </h5>

                        <hr>

                        <!-- NAMA IBU BAPA -->
                        <div class="mb-3">

                            <label for="nama_ibu_bapa" class="form-label">
                                Nama Ibu Bapa / Penjaga
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   id="nama_ibu_bapa"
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

                            <input type="tel"
                                   id="telefon_ibu_bapa"
                                   name="telefon_ibu_bapa"
                                   class="form-control<?= cls($errors,'telefon_ibu_bapa') ?>"
                                   value="<?= nilai($old,$prefill,'telefon_ibu_bapa') ?>"
                                   placeholder="Contoh: 012-3456789"
                                   required>

                            <?= err($errors,'telefon_ibu_bapa') ?>

                        </div>


                        <!-- SEKSYEN 3: TEMPOH CUTI -->
                        <h5 class="text-primary mt-4 mb-3">
                            3. Maklumat Permohonan Cuti
                        </h5>

                        <hr>

                        <!-- TARIKH MULA -->
                        <div class="mb-3">

                            <label for="tarikh_mula" class="form-label">
                                Tarikh Mula Cuti
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   id="tarikh_mula"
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

                            <input type="date"
                                   id="tarikh_akhir"
                                   name="tarikh_akhir"
                                   class="form-control<?= cls($errors,'tarikh_akhir') ?>"
                                   value="<?= nilai($old,$prefill,'tarikh_akhir') ?>"
                                   required>

                            <?= err($errors,'tarikh_akhir') ?>

                        </div>


                        <!-- BUTANG HANTAR -->
                        <button type="submit"
                                class="btn btn-primary w-100 mt-3">

                            Hantar Permohonan

                        </button>

                        <!-- PENERANGAN STORAN -->
                        <hr class="mt-4">

                        <h6 class="text-primary">
                            Penerangan Kaedah Penyimpanan Data
                        </h6>

                        <div class="small text-muted">

                            <div class="mb-1">
                                <strong>Session:</strong>
                                Data tamat selepas sesi browser berakhir.
                            </div>

                            <div class="mb-1">
                                <strong>Cookies:</strong>
                                Data tamat selepas 5 minit.
                            </div>

                            <div>
                                <strong>MySQL:</strong>
                                Data disimpan secara kekal. Rekod sedia ada akan dikemas kini.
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
