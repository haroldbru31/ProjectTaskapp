<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>New Task<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1>Create a New Task</h1>

<?= form_open('/tasks/create') ?>
    <div style="margin-bottom: 10px;">
        <label for="title">Title</label><br>
        <input type="text" name="title" id="title" value="<?= old('title') ?>" required
               style="width: 300px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 10px;">
        <label for="description">Description</label><br>
        <textarea name="description" id="description" rows="4" required
                  style="width: 300px; padding: 6px; border: 1px solid #ccc; border-radius: 4px;"><?= old('description') ?></textarea>
    </div>

    <button type="submit" style="background: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">
        Save Task
    </button>
<?= form_close() ?>

<?= $this->endSection() ?>
