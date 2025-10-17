<?= $this->extend('layouts/default') ?>
<?= $this->section('content') ?>

<h1><?= esc($task->title) ?></h1>
<p><?= esc($task->description) ?></p>

<small class="text-muted">Created: <?= esc($task->created_at) ?></small>

<div class="mt-3">
    <a href="/tasks" class="btn btn-secondary">Back to Tasks</a>
    <a href="/tasks/edit/<?= $task->id ?>" class="btn btn-warning">Edit</a>
    <a href="/tasks/delete/<?= $task->id ?>" class="btn btn-danger"
       onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
</div>

<?= $this->endSection() ?>
