<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-3">Riwayat Pesanan & Invoice</h1>
<div class="card pk-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>No. Invoice</th><th>Tanggal</th><th>Status Pesanan</th><th>Status Pembayaran</th><th>Total</th><th></th></tr></thead>
            <tbody>
            <?php if ($orders === []): ?>
                <tr><td colspan="6" class="text-muted py-4 text-center">Belum ada pesanan.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><strong><?= esc($o['order_number']) ?></strong></td>
                        <td><?= esc($o['created_at']) ?></td>
                        <td><span class="badge text-bg-light border"><?= esc(\App\Libraries\OrderLifecycle::ORDER_LABELS[$o['status']] ?? $o['status']) ?></span></td>
                        <td><?= esc(\App\Libraries\OrderLifecycle::paymentLabel($o)) ?></td>
                        <td class="fw-bold"><?= esc(\App\Libraries\Rupiah::format($o['total_amount'])) ?></td>
                        <td><a class="btn btn-outline-primary btn-sm" href="<?= esc(url_to('orders.detail', $o['order_number']), 'attr') ?>">Detail Invoice</a></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
