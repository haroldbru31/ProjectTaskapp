<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>Tasks<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1 style="margin-bottom: 20px; color: #333;">Your Tasks</h1>

<div style="margin-bottom: 15px;">
    <a href="<?= site_url('tasks/new') ?>" 
       style="background: #007bff; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none;">
       Add New Task
    </a>
</div>

<?php if (!empty($tasks)): ?>
    <ul style="list-style: none; padding: 0;">
        <?php foreach ($tasks as $task): ?>
            <li style="margin-bottom: 10px; padding: 10px; background: #fff; border: 1px solid #ddd; border-radius: 5px;">
                <a href="<?= site_url('tasks/show/' . $task->id) ?>" 
                   style="color: #007bff; font-weight: bold; text-decoration: none;">
                    <?= esc($task->title) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p style="color: #555;">You have no tasks yet. Create your first one!</p>
<?php endif; ?>

<?= $this->endSection() ?>

<?php if (isset($pager)) : ?>
    <div style="margin-top: 16px;">
        <?= $pager->links() ?>
    </div>
<?php endif; ?>

<div class="pagination" style="margin_top: 20px;">
    <?= $pager->links() ?>
</div>