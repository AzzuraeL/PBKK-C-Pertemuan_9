<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="<?= esc(url_to('admin.orders'), 'attr') ?>">← Daftar Invoice</a>
    <button class="btn btn-outline-secondary btn-sm" type="button" onclick="window.print()">Cetak Invoice</button>
</div>
<?php if (! empty($notice)): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card pk-card p-4">
            <h1 class="h4 mb-1">Invoice <?= esc($order['order_number']) ?></h1>
            <p class="text-muted mb-3">Pelanggan: <?= esc($order['customer_name']) ?> (<?= esc($order['customer_email']) ?>) · <?= esc($order['created_at']) ?></p>
            <p class="mb-1"><strong>Status Pesanan:</strong> <?= esc(\App\Libraries\OrderLifecycle::ORDER_LABELS[$order['status']] ?? $order['status']) ?></p>
            <p class="mb-1"><strong>Pembayaran:</strong> <?= esc(\App\Libraries\OrderLifecycle::paymentLabel($order)) ?></p>
            <p class="mb-3"><strong>Alamat Pengiriman:</strong> <?= esc($order['shipping_name']) ?> · <?= esc($order['shipping_phone']) ?> · <?= esc($order['shipping_address']) ?></p>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Harga Satuan</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= esc($item['product_name']) ?></td>
                            <td><?= esc(\App\Libraries\Rupiah::format($item['unit_price'])) ?></td>
                            <td><?= esc($item['quantity']) ?></td>
                            <td class="text-end fw-semibold"><?= esc(\App\Libraries\Rupiah::format($item['subtotal'])) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-end">Total</th><th class="text-end pk-price"><?= esc(\App\Libraries\Rupiah::format($order['total_amount'])) ?></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 no-print">
        <?php if (\App\Libraries\OrderLifecycle::canReview($order)): ?>
            <div class="card pk-card p-4 mb-3">
                <h2 class="h6 mb-3">Verifikasi Transfer Simulasi</h2>
                <div class="d-grid gap-2">
                    <form method="post" action="<?= esc(url_to('admin.orders.approve', $order['order_number']), 'attr') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="payment_id" value="<?= esc($order['payment_id'], 'attr') ?>">
                        <button class="btn btn-primary w-100" type="submit">Setujui Pembayaran</button>
                    </form>
                    <form method="post" action="<?= esc(url_to('admin.orders.reject', $order['order_number']), 'attr') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="payment_id" value="<?= esc($order['payment_id'], 'attr') ?>">
                        <button class="btn btn-outline-danger w-100" type="submit">Tolak Pengajuan</button>
                    </form>
                </div>
            </div>
        <?php endif ?>

        <?php if ($order['status'] === 'processing' && \App\Libraries\OrderLifecycle::canFulfill($order)): ?>
            <div class="card pk-card p-4 mb-3">
                <form method="post" action="<?= esc(url_to('admin.orders.ship', $order['order_number']), 'attr') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-primary w-100" type="submit">Tandai Dikirim</button>
                </form>
            </div>
        <?php elseif ($order['status'] === 'shipped' && \App\Libraries\OrderLifecycle::canFulfill($order)): ?>
            <div class="card pk-card p-4 mb-3">
                <form method="post" action="<?= esc(url_to('admin.orders.complete', $order['order_number']), 'attr') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-primary w-100" type="submit"><?= $order['payment_method'] === 'cod' ? 'Selesaikan dan Catat COD' : 'Tandai Selesai' ?></button>
                </form>
            </div>
        <?php endif ?>

        <?php if (\App\Libraries\OrderLifecycle::canCancel($order)): ?>
            <div class="card pk-card p-4">
                <form method="post" action="<?= esc(url_to('admin.orders.cancel', $order['order_number']), 'attr') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger w-100" type="submit">Batalkan Pesanan & Kembalikan Stok</button>
                </form>
            </div>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
