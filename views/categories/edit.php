<?php
$errors = $_SESSION['errors'] ?? [];
$image = $_SESSION['image'] ?? [];
unset($_SESSION['errors']);
?>
<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger">
        <label for="errors">Errors</label>
        <button class="btn btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<div class="col-12">
    <form action="<?= BASE_URL ?>?action=categories/update" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $category['id'] ?>">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="<?= $category['name'] ?>">
            <?php if (!empty($errors['name'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['name'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" class="form-control">
                <option value="" disabled>Select Status</option>
                <option value="1" <?= (int)$category['status'] === 1 ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= (int)$category['status'] === 0 ? 'selected' : '' ?>>Inactive</option>
            </select>
            <?php if (!empty($errors['status'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['status'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>