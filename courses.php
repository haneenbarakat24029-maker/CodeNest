<?php
include 'config/database.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$categoryId = $_GET['category'] ?? '';

if ($categoryId !== '') {
    $stmt = $pdo->prepare("
        SELECT posts.*, categories.name AS category_name
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id
        WHERE posts.category_id = ?
        ORDER BY posts.id DESC
    ");
    $stmt->execute([$categoryId]);
} else {
    $stmt = $pdo->query("
        SELECT posts.*, categories.name AS category_name
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id
        ORDER BY posts.id DESC
    ");
}

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>All Courses | CodeNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="/CodeNest/asset/css/style.css">

    
</head>

<body>

    <nav class="navbar navbar-expand-lg custom-nav">
        <div class="container">

            <a class="navbar-brand logo" href="/CodeNest/index.php">
                <i class="bi bi-code-slash"></i>
                Code<span>Nest</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#coursesNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="coursesNavbar">

                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="/CodeNest/index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="/CodeNest/courses.php">
                            Courses
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/CodeNest/pages/category.php">
                            Categories
                        </a>
                    </li>
                </ul>

                <a href="/CodeNest/index.php" class="course-link">
                    <i class="bi bi-house"></i> Back Home
                </a>

            </div>
        </div>
    </nav>

    <main class="courses-page">

        <div class="container">

            <div class="courses-heading">
                <span class="course-category">LEARN & EXPLORE</span>

                <h1>Explore Our <span>Courses</span></h1>

                <p>
                    Discover new skills and start your programming journey.
                </p>
            </div>

            <div class="course-filter">

                <a href="courses.php"
                    class="<?= $categoryId === '' ? 'active' : '' ?>">
                    All Courses
                </a>

                <?php foreach ($categories as $category): ?>
                    <a href="courses.php?category=<?= e($category['id']) ?>"
                        class="<?= (string)$categoryId === (string)$category['id'] ? 'active' : '' ?>">
                        <?= e($category['name']) ?>
                    </a>
                <?php endforeach; ?>

            </div>

            <?php if (count($courses) > 0): ?>

                <div class="row g-4">

                    <?php foreach ($courses as $course): ?>

                        <div class="col-md-6 col-lg-4">

                            <div class="course-card">

                                <div class="course-image">
                                    <?php if (!empty($course['image'])): ?>
                                        <img src="<?= e($course['image']) ?>"
                                            alt="<?= e($course['title']) ?>">
                                    <?php else: ?>
                                        <div class="h-100 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-code-slash text-white fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="p-4">

                                    <span class="course-category">
                                        <?= e($course['category_name'] ?? 'General') ?>
                                    </span>

                                    <h5><?= e($course['title']) ?></h5>

                                    <p>
                                        <?= e(mb_strimwidth($course['description'] ?? '', 0, 120, '...')) ?>
                                    </p>

                                    <a href="pages/details.php?id=<?= e($course['id']) ?>"
                                        class="course-link">
                                        View Course
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-courses">

                    <i class="bi bi-journal-code"></i>

                    <h3 class="mt-3">No Courses Found</h3>

                    <p class="opacity-75">
                        There are no courses in this category yet.
                    </p>

                    <a href="courses.php" class="btn explore-btn">
                        View All Courses
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </main>

    <footer class="py-4 text-center text-light bg-dark border-top border-4">
        Copyright &copy; 2027 | CodeNest Student Learning Hub
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/CodeNest/asset/js/main.js"></script>

</body>

</html>