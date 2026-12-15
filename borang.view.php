<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permohonan World Kite Festival</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- 3 button di kanan atas -->
    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="index.php?sumber=session" class="btn btn-primary">Session</a>
        <a href="index.php?sumber=cookies" class="btn btn-success">Cookies</a>
        <a href="index.php?sumber=mysql" class="btn btn-warning">MySQL</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Borang Permohonan World Kite Festival</h4>
        </div>
        <div class="card-body">
            <form action="proses.php" method="post" novalidate>

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= cls('nama') ?>" id="nama" name="nama" value="<?= v('nama') ?>">
                    <?= err('nama') ?>
                </div>

                <div class="mb-3">
                    <label for="no_kp" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= cls('no_kp') ?>" id="no_kp" name="no_kp" value="<?= v('no_kp') ?>">
                    <?= err('no_kp') ?>
                </div>

                <div class="mb-3">
                    <label for="emel" class="form-label">E-mel <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= cls('emel') ?>" id="emel" name="emel" value="<?= v('emel') ?>">
                    <?= err('emel') ?>
                </div>

                <div class="mb-3">
                    <label for="no_tel" class="form-label">Nombor Telefon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= cls('no_tel') ?>" id="no_tel" name="no_tel" value="<?= v('no_tel') ?>">
                    <?= err('no_tel') ?>
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori Penyertaan <span class="text-danger">*</span></label>
                    <select class="form-select<?= cls('kategori') ?>" id="kategori" name="kategori">
                        <option value="">-- Sila pilih --</option>
                        <?php foreach ($senaraiKategori as $k): ?>
                            <option value="<?= htmlspecialchars($k) ?>"<?= (($data['kategori'] ?? '') === $k) ? ' selected' : '' ?>>
                                <?= htmlspecialchars($k) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= err('kategori') ?>
                </div>

                <div class="mb-3">
                    <label for="nama_layang" class="form-label">Nama Layang-layang / Kumpulan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control<?= cls('nama_layang') ?>" id="nama_layang" name="nama_layang" value="<?= v('nama_layang') ?>">
                    <?= err('nama_layang') ?>
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label">Sebab Menyertai / Catatan <span class="text-danger">*</span></label>
                    <textarea class="form-control<?= cls('catatan') ?>" id="catatan" name="catatan" rows="3"><?= v('catatan') ?></textarea>
                    <?= err('catatan') ?>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>

</div>
</body>
</html>