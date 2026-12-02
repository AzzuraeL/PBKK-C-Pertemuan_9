<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if ($e = service('session')->getFlashdata('error')): ?><div class="alert alert-error"><?= esc($e) ?></div><?php endif ?>
<div class="card">
    <form method="post" action="<?= esc(site_url('admin/class-lecturers'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="class_id">Kelas</label>
            <select class="control" id="class_id" name="class_id" required>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= esc($c['id'], 'attr') ?>"><?= esc($c['period_code'] . ' · ' . $c['course_code'] . ' ' . $c['course_name'] . ' (' . $c['class_code'] . ')') ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field">
            <label for="lecturer_id">Dosen Pengampu</label>
            <select class="control" id="lecturer_id" name="lecturer_id" required>
                <?php foreach ($lecturers as $l): ?>
                    <option value="<?= esc($l['id'], 'attr') ?>"><?= esc($l['lecturer_number'] . ' — ' . $l['full_name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field"><label for="effective_from">Efektif Mulai</label><input class="control" id="effective_from" type="date" name="effective_from" value="<?= esc(date('Y-m-d'), 'attr') ?>" required></div>
        <div class="field"><label for="effective_to">Efektif Selesai (opsional)</label><input class="control" id="effective_to" type="date" name="effective_to"></div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/class-lecturers'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
