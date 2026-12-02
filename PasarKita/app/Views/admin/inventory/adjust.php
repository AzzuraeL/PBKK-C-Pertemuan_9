<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Sesuaikan Stok: <?= esc($product['name']) ?></h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= esc(url_to('admin.inventory'), 'attr') ?>">Kembali</a>
</div>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<div class="card pk-card p-4" style="max-width:540px">
    <p class="mb-3">Stok saat ini: <strong><?= esc($product['stock']) ?> unit</strong></p>
    <form method="post" action="<?= esc(url_to('admin.inventory.submit', $product['id']), 'attr') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="delta">Perubahan Jumlah (+/-)</label>
            <input class="form-control" id="delta" type="number" name="delta" value="5" required>
            <div class="form-text">Gunakan angka positif untuk menambah stok, negatif untuk mengurangi.</div>
        </div>
        <div class="mb-4">
            <label class="form-label" for="note">Alasan Penyesuaian</label>
            <input class="form-control" id="note" name="note" placeholder="Contoh: Restok pemasok mingguan" required>
        </div>
        <button class="btn btn-primary" type="submit">Simpan Penyesuaian</button>
    </form>
</div>
<?= $this->endSection() ?>
