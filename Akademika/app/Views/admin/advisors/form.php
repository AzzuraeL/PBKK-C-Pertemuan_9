<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if ($e = service('session')->getFlashdata('error')): ?><div class="alert alert-error"><?= esc($e) ?></div><?php endif ?>
<div class="card">
    <form method="post" action="<?= esc(site_url('admin/advisors'), 'attr') ?>" class="form-grid">
        <?= csrf_field() ?>
        <div class="field">
            <label for="student_id">Mahasiswa</label>
            <select class="control" id="student_id" name="student_id" required>
                <?php foreach ($students as $s): ?>
                    <option value="<?= esc($s['id'], 'attr') ?>"><?= esc($s['student_number'] . ' — ' . $s['full_name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field">
            <label for="lecturer_id">Dosen Wali</label>
            <select class="control" id="lecturer_id" name="lecturer_id" required>
                <?php foreach ($lecturers as $l): ?>
                    <option value="<?= esc($l['id'], 'attr') ?>"><?= esc($l['lecturer_number'] . ' — ' . $l['full_name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field">
            <label for="academic_period_id">Periode Akademik (opsional)</label>
            <select class="control" id="academic_period_id" name="academic_period_id">
                <option value="">Berlaku untuk semua periode</option>
                <?php foreach ($periods as $p): ?>
                    <option value="<?= esc($p['id'], 'attr') ?>"><?= esc($p['code'] . ' — ' . $p['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="field"><label for="effective_from">Efektif Mulai</label><input class="control" id="effective_from" type="date" name="effective_from" value="<?= esc(date('Y-m-d'), 'attr') ?>" required></div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-secondary" href="<?= esc(site_url('admin/advisors'), 'attr') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
