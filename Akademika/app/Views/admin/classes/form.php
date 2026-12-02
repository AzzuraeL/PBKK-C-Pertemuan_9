<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $editing = isset($record['id']); ?>
<div class="card">
    <form method="post" action="<?= esc($editing ? site_url('admin/classes/' . $record['id']) : site_url('admin/classes'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="academic_period_id">Tahun Akademik</label>
            <select class="control" id="academic_period_id" name="academic_period_id" required>
                <?php foreach ($periods as $p): ?>
                    <option value="<?= esc($p['id'], 'attr') ?>" <?= (string) ($record['academic_period_id'] ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field">
            <label for="course_id">Mata Kuliah</label>
            <select class="control" id="course_id" name="course_id" required>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= esc($c['id'], 'attr') ?>" <?= (string) ($record['course_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['course_code'] . ' — ' . $c['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field"><label for="class_code">Kode Kelas</label><input class="control" id="class_code" name="class_code" value="<?= esc($record['class_code'] ?? 'A', 'attr') ?>" required><?php if (! empty($errors['class_code'])): ?><div class="field-error"><?= esc($errors['class_code']) ?></div><?php endif ?></div>
        <div class="field"><label for="capacity">Kapasitas</label><input class="control" id="capacity" type="number" name="capacity" value="<?= esc($record['capacity'] ?? '35', 'attr') ?>" required></div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/classes'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
