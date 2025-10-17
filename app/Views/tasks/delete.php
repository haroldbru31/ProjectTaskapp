<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Delete task<?= $this->endSection() ?>

<?= $this->section('content') ?>
<hl>Delete task</hl>
<p>Are you sure?</p>

<form action="<?= site_url('tasks/delete/' . $task->id) ?>" method="post">
    <?= csrf_field() ?>
    <button type="submit">Yes</button>
    <a href="<?= site_url('tasks') ?>">Cancel</a>
</form>

<?= $this->endSection() ?>