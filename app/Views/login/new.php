<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('content') ?>

<hl>Login</hl>

<?php if (session()->has('error')): ?>
    <p style="color:red;"><?= session('error') ?></p>
<?php endif; ?>

<?= form_open('/login/create') ?>
    <?= csrf_field() ?>

    <div>
        <label for="email">Email</label>
        <input type="text" name="email" id="email" value="<?= old('email') ?>" required>
    </div>

    <div>
        <label for="password">Password</label>
        <input type="password" name="password" required>
    </div>

    <button>Log in</button>

<?= form_close() ?>

<?= $this->endSection() ?>