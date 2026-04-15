<?php
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>
<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger">
        <label for="errors">Errors</label>
        <button class="btn btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<div class="col-12">
    <form action="<?= BASE_URL ?>?action=categories/store" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" >
            <?php if (!empty($errors['name'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['name'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
            <label for="status">Status</label>
            <select name="status" class="form-control">
                <option value="" disabled>Select Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
            <?php if (!empty($errors['status'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['status'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>