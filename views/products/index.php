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
<div class="col-12 mb-3">
    <form action="<?= BASE_URL ?>" method="get">
        <input type="hidden" name="action" value="products/search">
        <input type="text" name="name" class="form-control" style="width: 300px; display: inline-block; margin-right: 10px;" placeholder="Search by name" value="<?= htmlspecialchars($searchName ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-primary" style="display: inline-block; margin-right: 10px;">Search</button>
        <?php if (!empty($searchName)) : ?>
            <a href="<?= BASE_URL ?>?action=products" class="btn btn-secondary" style="display: inline-block;">Clear</a>
        <?php endif; ?>
    </form>
</div>
<div class="col-12">
    <a href="<?= BASE_URL ?>?action=products/create" class="btn btn-primary mb-3">Create Product</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Image</th>
                <th>Description</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)) : ?>
                <tr>
                    <td colspan="8" class="text-center">Không có sản phẩm nào</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($products as $key => $product) : ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= $product['name'] ?></td>
                    <td><?= $product['price'] ?></td>
                    <td><?= $product['stock'] ?></td>
                    <td>
                        <img
                            src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>"
                            alt="<?= $product['name'] ?>"
                            class="img-fluid"
                            style="width: 100px; height: 100px;"
                        >
                    </td>
                    <td><?= $product['description'] ?></td>
                    <td><?= $product['category_name'] ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>?action=products/edit&id=<?= $product['id'] ?>" class="btn btn-primary">Edit</a>
                        <form action="<?= BASE_URL ?>?action=products/delete&id=<?= $product['id'] ?>" method="post" class="d-inline">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa <?= $product['name'] ?>?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>