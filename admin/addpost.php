<?php

include '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';


$message = "";
$messagetype = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $filename = time() . $_FILES['image']['name'];
        $upload_path = '../uploads/' . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image = $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO posts(title, content, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image, $category_id, $status]);
    $message = "Post added successfully!";
    $messagetype = "success";
    echo "<script>window.location.href = '../admin/includes/posts.php';</script>";
    exit();
}
?>


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">

        <div class="post-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span style="color:var(--editor-purple)">
                        <i class="bi bi-grid-1x2-fill"></i> Admin Dashboard</span>
                </div>

                <h2>
                    <i class="bi bi-file-earmark-plus" style="color:var(--editor-purple)"></i>Create New Post
                </h2>

            </div>


            <a href="../admin/includes/posts.php" class="btn explore-btn">
                <i class="bi bi-arrow-left"></i> Back to Posts </a>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?= $messagetype ?> alert-dismissible fade show"
                role="alert">

                <?= htmlspecialchars($message) ?>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>

            </div>

        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Post Title</label>
                <input type="text" class="form-control" name="title">
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea class="form-control" name="content" required></textarea>
            </div>

            <?php
            $categories_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
            $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Choose Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id']; ?>">
                            <?= htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Featured Image</label>
                <input type="file" class="form-control" name="image">
            </div>

            <button type="submit" class="btn explore-btn">
                <i class="bi bi-plus-circle"></i> Create Post
            </button>
        </form>
    </div>
</main>

<?php include 'includes/footer.php' ?>