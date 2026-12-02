<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Dashboard Admin PasarKita</h1>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg"><div class="pk-stat"><div class="small text-muted">Total Produk</div><div class="pk-stat-val"><?= esc($productCount) ?></div></div></div>
    <div class="col-6 col-md-4 col-lg"><div class="pk-stat"><div class="small text-muted">Kategori</div><div class="pk-stat-val"><?= esc($categoryCount) ?></div></div></div>
    <div class="col-6 col-md-4 col-lg"><div class="pk-stat"><div class="small text-muted">Pelanggan</div><div class="pk-stat-val"><?= esc($customerCount) ?></div></div></div>
    <div class="col-6 col-md-6 col-lg"><div class="pk-stat"><div class="small text-muted">Pesanan Pending</div><div class="pk-stat-val"><?= esc($pendingOrders) ?></div></div></div>
    <div class="col-6 col-md-6 col-lg"><div class="pk-stat"><div class="small text-muted">Stok Rendah (≤5)</div><div class="pk-stat-val"><?= esc($lowStockCount) ?></div></div></div>
</div>

<div class="card pk-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Invoice Penjualan Terbaru</h2>
            <a href="<?= esc(url_to('admin.orders'), 'attr') ?>">Lihat semua pesanan</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>No. Invoice</th><th>Penerima</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php if ($recentOrders === []): ?>
                    <tr><td colspan="5" class="text-muted">Belum ada transaksi.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td><strong><?= esc($o['order_number']) ?></strong></td>
                            <td><?= esc($o['shipping_name']) ?></td>
                            <td><?= esc(\App\Libraries\Rupiah::format($o['total_amount'])) ?></td>
                            <td><span class="badge text-bg-light border"><?= esc(\App\Libraries\OrderLifecycle::ORDER_LABELS[$o['status']] ?? $o['status']) ?></span></td>
                            <td><a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('admin.orders.detail', $o['order_number']), 'attr') ?>">Detail</a></td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
