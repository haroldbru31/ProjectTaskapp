<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Signup Success<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <div style="text-align:center; margin-top:50px;">
        <h1>Signup Successful!</h1>
        <p>Welcome, <strong><?= esc($name) ?></strong> — your account has been created successfully.</p>
        <a href="<?= site_url('/tasks') ?>">Go to your tasks</a>
    </div>
<?= $this->endSection() ?>
