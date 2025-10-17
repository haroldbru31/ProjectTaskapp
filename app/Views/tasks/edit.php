<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Edit task<?= $this->endSection() ?>

<?= $this->section('content') ?>

<hl>Edit task</hl>

<?php if (session()->has('errors')): ?>
    <ul>
        <?php foreach(session('errors')as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?= form_open("/tasks/update/" . $task->id, ['method' => 'post']) ?>
    <?= csrf_field() ?>

    <label for="description">Task Description</label>
    <input type="text" name="description" value="<?= esc($task->description) ?>" required>

    <button>Save</button>
    <a href="<?= site_url("tasks/show/" . $task->id) ?>">Cancel</a>

</form>

<?= $this->endSection() ?>