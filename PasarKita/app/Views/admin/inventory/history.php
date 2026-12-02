<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Riwayat Pergerakan Stok</h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= esc(url_to('admin.inventory'), 'attr') ?>">Kembali ke Inventaris</a>
</div>
<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= esc(url_to('admin.inventory.history'), 'attr') ?>">
    <select class="form-select" style="width:240px" name="product_id">
        <option value="">Semua Produk</option>
        <?php foreach ($products as $p): ?>
            <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($productId ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['name']) ?></option>
        <?php endforeach ?>
    </select>
    <select class="form-select" style="width:160px" name="type">
        <option value="">Semua Arah</option>
        <option value="in" <?= ($type ?? '') === 'in' ? 'selected' : '' ?>>Masuk (in)</option>
        <option value="out" <?= ($type ?? '') === 'out' ? 'selected' : '' ?>>Keluar (out)</option>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
</form>

<div class="card pk-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Waktu</th><th>Produk</th><th>Arah</th><th>Jumlah</th><th>Catatan / Invoice</th></tr></thead>
            <tbody>
            <?php foreach ($movements as $m): ?>
                <tr>
                    <td class="small text-muted"><?= esc($m['created_at']) ?></td>
                    <td><strong><?= esc($m['product_name']) ?></strong></td>
                    <td><span class="badge <?= $m['movement_type'] === 'in' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= esc($m['movement_type']) ?></span></td>
                    <td class="fw-bold"><?= esc($m['quantity']) ?></td>
                    <td><?= esc($m['note']) ?><?= ! empty($m['order_number']) ? ' (' . esc($m['order_number']) . ')' : '' ?></td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
