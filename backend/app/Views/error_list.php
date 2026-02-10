<?= $this->extend('layouts/app') ?>

<?= $this->section('body') ?>
<?php foreach ($errorList as $error): ?>
    <span><?= esc($error) ?></span>
    <br>
<?php endforeach; ?>
<?php if ($page > 1): ?>
    <button onclick="location.href='<?= site_url('/error_list?page=' . ($page - 1)) ?>'">上一頁</button>
<?php endif; ?>
<button onclick="location.href='<?= site_url('/error_list?page=' . ($page + 1)) ?>'">下一頁</button>
<?= $this->endSection() ?>