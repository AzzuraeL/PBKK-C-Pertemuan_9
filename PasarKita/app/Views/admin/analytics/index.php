<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Analitik Penjualan (Simulasi)</h1>
    <form class="d-flex gap-2" method="get" action="<?= esc(url_to('admin.analytics'), 'attr') ?>">
        <select class="form-select" name="range">
            <option value="7" <?= $range === '7' ? 'selected' : '' ?>>7 Hari Terakhir</option>
            <option value="30" <?= $range === '30' ? 'selected' : '' ?>>30 Hari Terakhir</option>
            <option value="90" <?= $range === '90' ? 'selected' : '' ?>>90 Hari Terakhir</option>
            <option value="all" <?= $range === 'all' ? 'selected' : '' ?>>Sepanjang Waktu</option>
        </select>
        <button class="btn btn-outline-secondary" type="submit">Terapkan</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="pk-stat"><div class="small text-muted">Pendapatan Simulasi (Selesai & Dibayar)</div><div class="pk-stat-val"><?= esc(\App\Libraries\Rupiah::formatMinor($analytics['revenue_minor'])) ?></div></div></div>
    <div class="col-md-4"><div class="pk-stat"><div class="small text-muted">Unit Terjual</div><div class="pk-stat-val"><?= esc($analytics['units_sold']) ?></div></div></div>
    <div class="col-md-4"><div class="pk-stat"><div class="small text-muted">Pesanan Selesai Terverifikasi</div><div class="pk-stat-val"><?= esc($analytics['paid_orders']) ?></div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card pk-card p-4 h-100">
            <h2 class="h5 mb-3">Produk Terlaris</h2>
            <?php if ($analytics['top_products'] === []): ?>
                <p class="text-muted mb-0">Belum ada pesanan selesai pada rentang ini.</p>
            <?php else: ?>
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Unit</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                    <?php foreach ($analytics['top_products'] as $tp): ?>
                        <tr>
                            <td><?= esc($tp['name']) ?></td>
                            <td><?= esc($tp['units']) ?></td>
                            <td class="text-end fw-semibold"><?= esc(\App\Libraries\Rupiah::formatMinor($tp['revenue_minor'])) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card pk-card p-4 h-100">
            <h2 class="h5 mb-3">Ringkasan Status Pesanan</h2>
            <ul class="list-group list-group-flush">
                <?php foreach (\App\Libraries\OrderLifecycle::ORDER_LABELS as $code => $label): ?>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span><?= esc($label) ?></span>
                        <strong><?= esc($analytics['status_counts'][$code] ?? 0) ?></strong>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
