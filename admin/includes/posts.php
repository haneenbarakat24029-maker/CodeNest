<?php

include '../../config/database.php';
include '../includes/header.php';
include '../includes/sidebar.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$delete_id]);
    echo "<script>window.location.href = 'posts.php';</script>";
    exit();
}
$stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="posts-page">
            <div class="posts-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <span class="page-label">CONTENT MANAGEMENT</span>
                    <h2 class="fw-bold mt-2 mb-1">Posts</h2>
                    <p class="text-muted mb-0">
                        Manage your content and keep your learning hub organized.
                    </p>
                </div>

                <a href="../addpost.php" class="btn add-post-btn">
                    <i class="bi bi-plus-lg me-2"></i>
                    Create New Post
                </a>

            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="post-stat-card">
                        <div class="stat-icon purple-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>

                        <div>
                            <p>Total Posts</p>
                            <h3>24</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="post-stat-card">
                        <div class="stat-icon green-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <div>
                            <p>Published</p>
                            <h3>18</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="post-stat-card">
                        <div class="stat-icon orange-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>

                        <div>
                            <p>Drafts</p>
                            <h3>06</h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="posts-toolbar mb-4">

                <div class="row g-3">

                    <div class="col-lg-6">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text"
                                class="form-control"
                                placeholder="Search for a post...">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <select class="form-select">
                            <option selected>All Categories</option>
                            <option>Programming</option>
                            <option>Web Development</option>
                            <option>Design</option>
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <select class="form-select">
                            <option selected>All Status</option>
                            <option>Published</option>
                            <option>Draft</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h5 class="fw-bold mb-1">All Posts</h5>
                    <p class="text-muted small mb-0">Explore your latest content</p>
                </div>

                <button class="btn view-toggle">
                    <i class="bi bi-grid-fill"></i>
                </button>

            </div>

            <div class="row g-4">
                <div class="col-xl-4 col-md-6">

                    <div class="post-card">

                        <div class="post-image">
                            <img src="../../images/javascript.png" alt="JavaScript">

                        </div>

                        <div class="post-content">

                            <span class="category-tag">Programming</span>

                            <h5>Getting Started with JavaScript</h5>

                            <p class="post-description">
                                Discover the fundamentals of JavaScript and start
                                building interactive web experiences.
                            </p>

                            <div class="post-meta">
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    Nov 20, 2026
                                </span>

                                <span>
                                    <i class="bi bi-person"></i>
                                    Admin
                                </span>
                            </div>

                            <hr>

                            <div class="post-footer">
                                <span class="read-time">
                                    <i class="bi bi-clock"></i>
                                    5 min read
                                </span>

                                <div class="post-actions">
                                    <button class="edit-btn" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button class="delete-btn" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>

                                    <button class="view-btn" title="View">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="col-xl-4 col-md-6">

                    <div class="post-card">

                        <div class="post-image">
                            <img src="../../images/boostrap.png" alt="Bootstrap">
                        </div>

                        <div class="post-content">
                            <span class="category-tag">Web Development</span>
                            <h5>Mastering Bootstrap 5</h5>
                            <p class="post-description">
                                Learn how to create responsive and beautiful
                                websites using Bootstrap components.
                            </p>

                            <div class="post-meta">
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    Nov 18, 2026
                                </span>

                                <span>
                                    <i class="bi bi-person"></i>
                                    Admin
                                </span>
                            </div>

                            <hr>

                            <div class="post-footer">
                                <span class="read-time">
                                    <i class="bi bi-clock"></i>
                                    8 min read
                                </span>

                                <div class="post-actions">
                                    <button class="edit-btn">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button class="delete-btn">
                                        <i class="bi bi-trash3"></i>
                                    </button>

                                    <button class="view-btn">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="col-xl-4 col-md-6">

                    <div class="post-card">

                        <div class="post-image">
                            <img src="../../images/ui.png" alt="UI Design">
                        </div>

                        <div class="post-content">

                            <span class="category-tag">Design</span>

                            <h5>UI Design Principles</h5>

                            <p class="post-description">
                                Explore essential UI design principles to create
                                better and more enjoyable user experiences.
                            </p>

                            <div class="post-meta">
                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    Nov 15, 2026
                                </span>

                                <span>
                                    <i class="bi bi-person"></i>
                                    Admin
                                </span>
                            </div>

                            <hr>

                            <div class="post-footer">
                                <span class="read-time">
                                    <i class="bi bi-clock"></i>
                                    6 min read
                                </span>

                                <div class="post-actions">
                                    <button class="edit-btn">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <button class="delete-btn">
                                        <i class="bi bi-trash3"></i>
                                    </button>

                                    <button class="view-btn">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>



<div class="card mt-4 mb-5 p-5">

    <div class="card-header">
        <h5 class="card-title mb-0"> All Posts</h5>

    </div>

    <div class="card-body">
        <div class="table-responsive">
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success">
                    Post updated successfully!
                </div>
            <?php endif; ?>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category_ID</th>
                        <th>Image</th>
                        <th>Created_At</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= $post['id']; ?></td>
                        <td><?= $post['title']; ?></td>
                        <td><?= $post['category_id']; ?></td>
                        <td>
                            <img src="../uploads/<?= htmlspecialchars($post['image']); ?>"
                                width="60" height="60" style="object-fit: cover;">
                        </td>
                        <td><?= date('M j, Y', strtotime($post['created_at'])); ?></td>

                        <td><?= $post['status']; ?></td>
                        <td>
                            <a href="editpost.php?id=<?= $post['id'] ?>"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Edit</a>

                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                <input type="hidden" name="delete_id" value="<?= $post['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>




<?php include '../includes/footer.php'; ?>