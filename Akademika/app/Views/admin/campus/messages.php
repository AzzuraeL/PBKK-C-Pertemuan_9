<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (! empty($success)): ?><div class="alert alert-success" role="status"><?= esc($success) ?></div><?php endif ?>
<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Pengirim</th><th>Subjek & Pesan</th><th>Status</th><th>Tindakan</th></tr></thead>
        <tbody>
        <?php if ($records === []): ?>
            <tr><td colspan="4" style="text-align:center;color:#64748b">Belum ada pesan masuk.</td></tr>
        <?php else: ?>
            <?php foreach ($records as $r): ?>
                <tr>
                    <td><strong><?= esc($r['sender_name']) ?></strong><br><small style="color:#64748b"><?= esc($r['sender_email']) ?></small></td>
                    <td><strong><?= esc($r['subject']) ?></strong><br><small><?= esc($r['message']) ?></small></td>
                    <td><span class="badge badge-<?= esc($r['status'], 'attr') ?>"><?= esc($r['status']) ?></span></td>
                    <td style="display:flex;gap:8px">
                        <form method="post" action="<?= esc(site_url('admin/contact-messages/' . $r['id'] . '/status'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-secondary btn-sm" type="submit"><?= $r['status'] === 'unread' ? 'Tandai Dibaca' : 'Tandai Baru' ?></button></form>
                        <form method="post" action="<?= esc(site_url('admin/contact-messages/' . $r['id'] . '/delete'), 'attr') ?>"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Hapus</button></form>
                    </td>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
