<?php
include '../../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$Post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$Post) {
    header("Location: /CodeNest/admin/includes/posts.php");
    exit;
}


$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$message = "";

if (isset($_POST['update_post'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $image = $Post['image'];

    if ($title == "" || $content == "" || empty($category_id)) {
        $message = "Please fill in all required fields!";
    }
    if ($message == "" && !empty($_FILES['image']['name'])) {
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $upload_path = "../../uploads/" . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image = $filename;
        } else {
            $message = "Image upload failed!";
        }
    }

    if ($message == "") {
        $update = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ?,category_id = ?, status = ? WHERE id = ?");
        $update->execute([$title,$content,$image,$category_id,$status,$id]);
        header("Location: posts.php?updated=1");
        exit;
    }

    $Post['title'] = $title;
    $Post['content'] = $content;
    $Post['category_id'] = $category_id;
    $Post['status'] = $status;
    $Post['image'] = $image;
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4 edit-page">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Edit Post</h3>
                <p class="text-secondary mb-0">
                    Update your Post Information
                </p>
            </div>
            <a href="../../admin/includes/posts.php" class="btn explore-btn">
                <i class="bi bi-arrow-left"></i> Back to Posts </a>
        </div>

        <?php if ($message != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?= $id ?>" enctype="multipart/form-data">

            <div class="mb-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Post Title</label>
                            <input type="text" name="title" class="form-control"value="<?= htmlspecialchars($Post['title']) ?>"
                                placeholder="Enter post title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Content</label>

                            <textarea name="content" class="form-control" rows="9" placeholder="Write your post..."
                                required><?= htmlspecialchars($Post['content']) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"> Featured Image</label>

                            <?php if (!empty($Post['image'])): ?>

                                <div class="mb-3">
                                    <img src="../../uploads/<?= htmlspecialchars($Post['image']) ?>"
                                        alt="Current image" style="width:120px;height:90px;object-fit:cover;"class="rounded-3">
                                </div>

                            <?php endif; ?>

                            <input
                                type="file"
                                name="image"
                                class="form-control"
                                accept="image/*">

                            <small class="text-secondary">
                                Leave empty to keep current image.
                            </small>

                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Post Settings</h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold"> Category</label>

                            <select name="category_id" class="form-select" required>
                                <option value="">Choose Category</option>

                                <?php foreach ($categories as $category): ?>
                                    <option
                                        value="<?= $category['id'] ?>"
                                        <?= $Post['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>

                            <select name="status" class="form-select">
                                <option
                                    value="draft"
                                    <?= $Post['status'] == 'draft' ? 'selected' : '' ?>>
                                    Draft
                                </option>

                                <option
                                    value="published"
                                    <?= $Post['status'] == 'published' ? 'selected' : '' ?>>
                                    Published
                                </option>

                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-7">
                        <a
                            href="./editpost.php?php echo $Post['id']; ?>"class="btn explore-btn w-50">
                            <i class="bi bi-pencil"></i>Edit
                        </a>
                    </div>

                    <div class="col-5">
                        <a href="../../admin/includes/posts.php" class="btn btn-outline-secondary w-100">Cancel</a>
                    </div>
                </div>


            </div>
    </div>
    </div>
    </div>
    </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>