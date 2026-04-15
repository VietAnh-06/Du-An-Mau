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
    <form action="<?= BASE_URL ?>?action=products/update" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>">
            <?php if (!empty($errors['name'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['name'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>">
            <?php if (!empty($errors['price'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['price'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>">
            <?php if (!empty($errors['stock'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['stock'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>" alt="<?= $product['name'] ?>" class="img-fluid" style="width: 100px; height: 100px;">
            <input type="file" name="image" class="form-control">
            <?php if (!empty($errors['image'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['image'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" class="form-control"><?= $product['description'] ?></textarea>
            <?php if (!empty($errors['description'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['description'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" class="form-control">
                <option value="" disabled>Select Category</option>
                <?php foreach ($categories as $category) : ?>
                    <option value="<?= $category['id'] ?>" <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>><?= $category['name'] ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['category_id'])) : ?>
                <small class="text-danger"><?= htmlspecialchars((string)$errors['category_id'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>