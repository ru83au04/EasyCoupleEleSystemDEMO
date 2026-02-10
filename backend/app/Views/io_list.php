<?= $this->extend('layouts/app') ?>

<?= $this->section('body') ?>
<?php foreach ($content as $line): ?>
    <?php foreach ($line as $row): ?>
        <span><?= esc($row) ?></span>
    <?php endforeach; ?>
    <br>
<?php endforeach; ?>
<?= $this->endSection() ?>