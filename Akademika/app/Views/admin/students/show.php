<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if ($s = service('session')->getFlashdata('success')): ?><div class="alert alert-success"><?= esc($s) ?></div><?php endif ?>
<div class="card">
    <h2 style="margin-top:0"><?= esc($record['full_name']) ?> (<?= esc($record['student_number']) ?>)</h2>
    <p><strong>Program Studi:</strong> <?= esc($record['program_code'] . ' — ' . $record['program_name']) ?></p>
    <p><strong>Email:</strong> <?= esc($record['email']) ?></p>
    <p><strong>Telepon:</strong> <?= esc($record['phone'] ?? '—') ?></p>
    <p><strong>Alamat:</strong> <?= esc($record['address'] ?? '—') ?></p>
    <p><strong>Status:</strong> <span class="badge badge-<?= esc($record['status'], 'attr') ?>"><?= esc($record['status']) ?></span></p>
    <div style="display:flex;gap:10px;margin-top:16px">
        <a class="btn btn-primary" href="<?= esc(site_url('admin/students/' . $record['id'] . '/edit'), 'attr') ?>">Edit Mahasiswa</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/khs?student_id=' . $record['id']), 'attr') ?>">Lihat KHS</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/transcripts?student_id=' . $record['id']), 'attr') ?>">Lihat Transkrip</a>
        <a class="btn btn-secondary" href="<?= esc(site_url('admin/students'), 'attr') ?>">Kembali</a>
    </div>
</div>
<?= $this->endSection() ?>
