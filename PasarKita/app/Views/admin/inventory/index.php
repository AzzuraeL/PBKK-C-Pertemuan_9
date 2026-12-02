<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Inventaris & Stok Barang</h1>
    <a class="btn btn-outline-primary" href="<?= esc(url_to('admin.inventory.history'), 'attr') ?>">Riwayat Pergerakan Stok</a>
</div>
<?php if (! empty($notice)): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>

<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= esc(url_to('admin.inventory'), 'attr') ?>">
    <select class="form-select" style="width:200px" name="category_id">
        <option value="">Semua Kategori</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= esc($c['id'], 'attr') ?>" <?= (string) ($categoryId ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
        <?php endforeach ?>
    </select>
    <select class="form-select" style="width:180px" name="condition">
        <option value="">Semua Kondisi</option>
        <option value="out" <?= ($condition ?? '') === 'out' ? 'selected' : '' ?>>Stok Habis (0)</option>
        <option value="low" <?= ($condition ?? '') === 'low' ? 'selected' : '' ?>>Stok Rendah (≤<?= esc($lowStock) ?>)</option>
        <option value="ok" <?= ($condition ?? '') === 'ok' ? 'selected' : '' ?>>Mencukupi</option>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Terapkan</button>
</form>

<div class="card pk-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Stok Saat Ini</th><th>Kondisi</th><th>Tindakan</th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <?php
                $stock = (int) $p['stock'];
                $badge = $stock === 0 ? ['text-bg-danger', 'Stok Habis'] : ($stock <= $lowStock ? ['text-bg-warning', 'Stok Rendah'] : ['text-bg-success', 'Mencukupi']);
                ?>
                <tr>
                    <td><strong><?= esc($p['name']) ?></strong></td>
                    <td><?= esc($p['category_name']) ?></td>
                    <td class="fw-bold"><?= esc($stock) ?></td>
                    <td><span class="badge <?= esc($badge[0], 'attr') ?>"><?= esc($badge[1]) ?></span></td>
                    <td><a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('admin.inventory.adjust', $p['id']), 'attr') ?>">Sesuaikan Stok</a></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
