<?php
$success = $_SESSION['success'] ?? NULL;
$error = $_SESSION['error'] ?? NULL;
unset($_SESSION['success'], $_SESSION['error']);
?>
<?php if ($success) : ?>
    <div class="alert alert-success">
        <?= $success ?>
        <button class="btn btn-close" data-bs-dismiss="alert"></button>
    </div>

<?php endif; ?>
<?php if ($error) : ?>
    <div class="alert alert-danger">
        <?= $error ?>
        <button class="btn btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<div class="col-12">
    <a href="<?= BASE_URL ?>?action=categories/create" class="btn btn-primary mb-3">Create Category</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)) : ?>
                <tr>
                    <td colspan="3" class="text-center">No categories found</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($categories as $key => $category) : ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= $category['name'] ?></td>
                    <td><?= $category['status']  ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>?action=categories/edit&id=<?= $category['id'] ?>" class="btn btn-primary">Edit</a>
                        <form action="<?= BASE_URL ?>?action=categories/delete&id=<?= $category['id'] ?>" method="post" class="d-inline">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa <?= $category['name'] ?>?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>