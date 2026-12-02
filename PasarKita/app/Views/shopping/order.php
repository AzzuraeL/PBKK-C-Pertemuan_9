<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="<?= esc(url_to('orders'), 'attr') ?>">← Riwayat Pesanan</a>
    <button class="btn btn-outline-secondary btn-sm" type="button" onclick="window.print()">Cetak Invoice</button>
</div>
<?php if (! empty($notice)): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card pk-card p-4 mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h1 class="h4 mb-1">Invoice <?= esc($order['order_number']) ?></h1>
                    <div class="small text-muted">Dibuat: <?= esc($order['created_at']) ?></div>
                </div>
                <div class="text-end">
                    <span class="badge text-bg-primary"><?= esc(\App\Libraries\OrderLifecycle::ORDER_LABELS[$order['status']] ?? $order['status']) ?></span>
                    <div class="small mt-1"><?= esc(\App\Libraries\OrderLifecycle::paymentLabel($order)) ?></div>
                </div>
            </div>
            <p class="mb-1"><strong>Penerima:</strong> <?= esc($order['shipping_name']) ?> (<?= esc($order['shipping_phone']) ?>)</p>
            <p class="mb-3"><strong>Alamat:</strong> <?= esc($order['shipping_address']) ?></p>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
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
                        <tr><th colspan="3" class="text-end">Total Tagihan</th><th class="text-end pk-price"><?= esc(\App\Libraries\Rupiah::format($order['total_amount'])) ?></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 no-print">
        <?php if (\App\Libraries\OrderLifecycle::canSubmit($order)): ?>
            <div class="card pk-card p-4 mb-3">
                <h2 class="h5 mb-2">Pembayaran Simulasi</h2>
                <p class="small text-muted"><?= esc(\App\Libraries\OrderLifecycle::DISCLOSURE ?? 'Pembayaran ini hanya simulasi pembelajaran.') ?></p>
                <form method="post" action="<?= esc(url_to('orders.payment', $order['order_number']), 'attr') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="previous_payment_id" value="<?= esc($order['payment_id'] ?? 0, 'attr') ?>">
                    <div class="mb-3">
                        <label class="form-label" for="method">Pilih Metode</label>
                        <select class="form-select" id="method" name="method">
                            <?php foreach (\App\Libraries\OrderLifecycle::METHODS as $k => $label): ?>
                                <option value="<?= esc($k, 'attr') ?>"><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Ajukan Pembayaran</button>
                </form>
            </div>
        <?php endif ?>

        <?php if (\App\Libraries\OrderLifecycle::canCancel($order)): ?>
            <div class="card pk-card p-4">
                <h2 class="h6 mb-2">Batalkan Pesanan</h2>
                <p class="small text-muted mb-3">Stok barang akan dikembalikan otomatis jika pesanan dibatalkan.</p>
                <form method="post" action="<?= esc(url_to('orders.cancel', $order['order_number']), 'attr') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger w-100" type="submit">Batalkan Pesanan</button>
                </form>
            </div>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
