<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Home<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <h1>Welcome to TaskApp</h1>

    <?php if (session()->get('user_id')): ?>
        <p>Welcome back, <?= esc(session()->get('user_name')) ?>!</p>
        <p><a href="<?= site_url('tasks') ?>">Go to your tasks</a></p>
    <?php else: ?>
        <p>Welcome to TaskApp! Please log in or sign up to get started.</p>
    <?php endif; ?>
<?= $this->endSection() ?>
