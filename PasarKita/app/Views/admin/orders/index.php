<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Invoice Penjualan & Manajemen Pesanan</h1>
<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= esc(url_to('admin.orders'), 'attr') ?>">
    <input class="form-control" style="width:240px" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari nomor invoice atau pelanggan">
    <select class="form-select" style="width:200px" name="status">
        <option value="">Semua Status</option>
        <?php foreach (\App\Libraries\OrderLifecycle::ORDER_LABELS as $k => $lbl): ?>
            <option value="<?= esc($k, 'attr') ?>" <?= ($status ?? '') === $k ? 'selected' : '' ?>><?= esc($lbl) ?></option>
        <?php endforeach ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Filter</button>
</form>

<div class="card pk-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>No. Invoice</th><th>Pelanggan</th><th>Total</th><th>Status Pesanan</th><th>Pembayaran</th><th></th></tr></thead>
            <tbody>
            <?php if ($orders === []): ?>
                <tr><td colspan="6" class="text-muted py-4 text-center">Belum ada pesanan.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><strong><?= esc($o['order_number']) ?></strong></td>
                        <td><?= esc($o['customer_name']) ?><div class="small text-muted"><?= esc($o['customer_email']) ?></div></td>
                        <td class="fw-semibold"><?= esc(\App\Libraries\Rupiah::format($o['total_amount'])) ?></td>
                        <td><span class="badge text-bg-light border"><?= esc(\App\Libraries\OrderLifecycle::ORDER_LABELS[$o['status']] ?? $o['status']) ?></span></td>
                        <td><?= esc(\App\Libraries\OrderLifecycle::paymentLabel($o)) ?></td>
                        <td><a class="btn btn-primary btn-sm" href="<?= esc(url_to('admin.orders.detail', $o['order_number']), 'attr') ?>">Detail Invoice</a></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
