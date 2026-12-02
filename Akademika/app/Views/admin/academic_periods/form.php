<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/academic-periods/' . $record['id']) : site_url('admin/academic-periods'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field"><label for="code">Kode Periode</label><input class="control" id="code" name="code" value="<?= esc($record['code'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="name">Nama Tahun Akademik</label><input class="control" id="name" name="name" value="<?= esc($record['name'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="start_date">Tanggal Mulai</label><input class="control" id="start_date" type="date" name="start_date" value="<?= esc($record['start_date'] ?? '', 'attr') ?>"></div>
        <div class="field"><label for="end_date">Tanggal Selesai</label><input class="control" id="end_date" type="date" name="end_date" value="<?= esc($record['end_date'] ?? '', 'attr') ?>"></div>
        <div class="field">
            <label for="status">Status</label>
            <select class="control" id="status" name="status">
                <option value="active" <?= ($record['status'] ?? '') === 'active' ? 'selected' : '' ?>>active</option>
                <option value="inactive" <?= ($record['status'] ?? 'inactive') === 'inactive' ? 'selected' : '' ?>>inactive</option>
            </select>
        </div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/academic-periods'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
