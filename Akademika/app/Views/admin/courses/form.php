<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/courses/' . $record['id']) : site_url('admin/courses'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="study_program_id">Program Studi</label>
            <select class="control" id="study_program_id" name="study_program_id">
                <option value="">-- Umum / Lintas Prodi --</option>
                <?php foreach ($programs as $p): ?>
                    <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($record['study_program_id'] ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field"><label for="course_code">Kode Mata Kuliah</label><input class="control" id="course_code" name="course_code" value="<?= esc($record['course_code'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="name">Nama Mata Kuliah</label><input class="control" id="name" name="name" value="<?= esc($record['name'] ?? '', 'attr') ?>" required></div>
        <div class="field"><label for="credit">SKS</label><input class="control" id="credit" type="number" name="credit" min="1" max="12" value="<?= esc($record['credit'] ?? '3', 'attr') ?>" required></div>
        <div class="field"><label for="semester">Semester</label><input class="control" id="semester" type="number" name="semester" min="1" max="14" value="<?= esc($record['semester'] ?? '1', 'attr') ?>" required></div>
        <div class="field"><label for="description">Deskripsi</label><textarea class="control" id="description" name="description" rows="3"><?= esc($record['description'] ?? '') ?></textarea></div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/courses'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
