<?php

include '../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: categories.php");
    exit;
}

$message = '';
if (isset($_POST['update_category'])) {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name === '') {

        $message = 'Category name is required!';
    } else {

        $stmt = $pdo->prepare(
            "UPDATE categories SET name = ?, description = ? WHERE id = ?"
        );

        $stmt->execute([$name, $description, $id]);

        header("Location: categories.php");
        exit;
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';

?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="container-fluid py-4">
        <h1 class="h2 mb-4"><i class="bi bi-pencil-square"></i>Edit Category</h1>

        <?php if ($message !== ''): ?>
            <div class="alert alert-danger">
                <?php echo $message; ?>
            </div>

        <?php endif; ?>

        <div class="card">
            <div class="card-header"> 
                <h5 class="mb-0">Update Category</h5>
         </div>

            <div class="card-body">

                <form method="POST">
                    <div class="mb-3">

                        <label for="name" class="form-label"> Category Name * </label>

                        <input type="text" name="name" id="name" class="form-control"
                            value="<?php echo htmlspecialchars($category['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label"> Description </label>

                        <textarea name="description" id="description" class="form-control"
                            rows="4"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" name="update_category" class="btn explore-btn">
                        <i class="bi bi-check-circle"></i> Update Category
                    </button>

                    <a href="categories.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>