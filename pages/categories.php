<?php
include __DIR__ . '/../config/database.php';
include __DIR__ . '/../admin/includes/header.php'; 

$stmt = $pdo->query("SELECT categories.id,categories.name,COUNT(posts.id) AS courses_count FROM categories
    LEFT JOIN posts ON categories.id = posts.category_id
    GROUP BY categories.id, categories.name
    ORDER BY categories.name ASC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$icons = [
    'code' => 'bi-code-slash',
    'design' => 'bi-palette-fill',
    'database' => 'bi-database-fill',
    'web' => 'bi-globe',
    'programming' => 'bi-terminal-fill',
    'default' => 'bi-book-half'
];
?>

    <main class="categories-page">

        <div class="container">

            <div class="categories-heading">

                <span class="heading-label mt-4">
                    <i class="bi bi-stars"></i>
                    LEARN & EXPLORE
                </span>

                <h1>
                    Explore Our <span>Categories</span>
                </h1>

                <p>
                    Discover your interests and find the perfect
                    learning path to develop your skills.
                </p>

            </div>

            <?php if (!empty($categories)): ?>

                <div class="row g-4">

                    <?php foreach ($categories as $index => $category): ?>

                        <?php
                        $name = strtolower($category['name']);
                        $icon = $icons['default'];

                        foreach ($icons as $keyword => $iconName) {
                            if (
                                $keyword !== 'default' &&
                                str_contains($name, $keyword)
                            ) {
                                $icon = $iconName;
                                break;
                            }
                        }
                        ?>

                        <div class="col-md-6 col-lg-4">

                            <div class="category-card">

                                <div class="category-visual">

                                    <span class="visual-number">
                                        <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                                    </span>

                                    <div class="category-icon">
                                        <i class="bi <?= $icon ?>"></i>
                                    </div>

                                    <span class="visual-caption">
                                        LEARN SOMETHING NEW
                                    </span>

                                </div>

                                <div class="category-info">

                                    <span class="category-label">
                                        LEARNING PATH
                                    </span>

                                    <h5>
                                        <?= e($category['name']) ?>
                                    </h5>

                                    <p>
                                        Explore this learning path,
                                        discover new concepts and
                                        develop your knowledge.
                                    </p>

                                    <div class="category-bottom">

                                        <span class="category-count">
                                            <i class="bi bi-play-circle-fill"></i>
                                            <?= (int)$category['courses_count'] ?>
                                            Courses
                                        </span>

                                        <a href="/CodeNest/courses.php?category=<?= (int)$category['id'] ?>"
                                            class="category-link">

                                            View Courses
                                            <i class="bi bi-arrow-right"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-categories">

                    <i class="bi bi-folder2-open"></i>

                    <h3 class="mt-3">No Categories Found</h3>

                    <p class="opacity-75">
                        New learning categories will appear here soon.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </main>


    <?php include __DIR__ . '/../admin/includes/footer.php'; ?>