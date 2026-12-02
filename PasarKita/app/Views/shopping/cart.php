<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Keranjang Belanja</h1>
    <?php if ($summary['items'] !== []): ?>
        <form method="post" action="<?= esc(url_to('cart.clear'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Kosongkan Keranjang</button></form>
    <?php endif ?>
</div>
<?php if (! empty($notice)): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif ?>
<?php if (! empty($error)): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

<?php if ($summary['items'] === []): ?>
    <div class="card pk-card p-4 text-center">
        <p class="text-muted mb-3">Keranjang belanja Anda masih kosong.</p>
        <div><a class="btn btn-primary" href="<?= esc(url_to('products'), 'attr') ?>">Mulai Belanja</a></div>
    </div>
<?php else: ?>
    <div class="card pk-card mb-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Produk</th><th>Harga Satuan</th><th>Jumlah</th><th>Subtotal</th><th>Tindakan</th></tr></thead>
                <tbody>
                <?php foreach ($summary['items'] as $item): ?>
                    <tr>
                        <td>
                            <a class="fw-semibold text-decoration-none" href="<?= esc(url_to('products.detail', $item['slug']), 'attr') ?>"><?= esc($item['name']) ?></a>
                            <?php if ($item['problem'] !== null): ?><div class="small text-danger"><?= esc($item['problem']) ?></div><?php endif ?>
                        </td>
                        <td><?= esc(\App\Libraries\Rupiah::formatMinor($item['unit_minor'])) ?></td>
                        <td>
                            <form class="d-flex gap-2" method="post" action="<?= esc(url_to('cart.items.update', $item['id']), 'attr') ?>">
                                <?= csrf_field() ?>
                                <input class="form-control form-control-sm" style="width:76px" type="number" name="quantity" min="1" max="<?= esc($item['stock'], 'attr') ?>" value="<?= esc($item['quantity'], 'attr') ?>">
                                <button class="btn btn-outline-primary btn-sm" type="submit">Ubah</button>
                            </form>
                        </td>
                        <td class="fw-semibold"><?= esc(\App\Libraries\Rupiah::formatMinor($item['line_minor'])) ?></td>
                        <td>
                            <form method="post" action="<?= esc(url_to('cart.items.delete', $item['id']), 'attr') ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="fs-5">Total Belanja: <strong class="pk-price"><?= esc(\App\Libraries\Rupiah::formatMinor($summary['subtotal'])) ?></strong></div>
        <?php if ($summary['ready']): ?>
            <a class="btn btn-primary btn-lg" href="<?= esc(url_to('checkout'), 'attr') ?>">Lanjut ke Checkout</a>
        <?php endif ?>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
