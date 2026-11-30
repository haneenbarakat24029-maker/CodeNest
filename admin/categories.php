<?php

include '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';

if (isset($_POST['add_category'])) {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if (empty($name)) {
        $message = 'Category name is required!';
    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO categories (name, description) VALUES (?, ?)"
        );

        $stmt->execute([$name, $description]);
        $message = 'Category added successfully!';
    }
}

?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <section class="cn-showcase container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="cn-hero">

                    <div class="cn-hero-content">

                        <div class="cn-breadcrumb">
                            CATEGORIES
                            <i class="bi bi-chevron-right"></i>
                            LEARNING HUB
                        </div>

                        <h1>
                            Explore Your
                            <span>Creative Side.</span>
                        </h1>

                        <p>
                            Discover programming languages, explore
                            new technologies, and turn your ideas
                            into amazing digital experiences.
                        </p>

                        <div class="cn-badges">
                            <span>Beginner to Advanced</span>
                            <span>04 Learning Paths</span>
                        </div>

                    </div>

                    <div class="cn-hero-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>

                </div>

                <div class="cn-playlist">

                    <div class="cn-playlist-header">

                        <span>LEARNING PATHS</span>

                        <h3>Explore Our Categories</h3>

                        <p>
                            Discover different technologies and find
                            the perfect path to develop your skills.
                        </p>

                    </div>


                    <div class="cn-playlist-items">
                        <div class="cn-playlist-item">
                            <div class="cn-item-info">

                                <span>MODULE 01</span>

                                <h5>
                                    <i class="bi bi-filetype-html"></i>
                                    HTML Development
                                </h5>

                                <p>
                                    Learn the structure of modern websites.
                                </p>

                            </div>

                            <span class="cn-item-duration">
                                12 Lessons
                            </span>

                        </div>

                        <div class="cn-playlist-item">

                            <div class="cn-item-info">

                                <span>MODULE 02</span>

                                <h5>
                                    <i class="bi bi-filetype-css"></i>
                                    CSS & Design
                                </h5>

                                <p>
                                    Create beautiful and responsive interfaces.
                                </p>

                            </div>

                            <span class="cn-item-duration">
                                15 Lessons
                            </span>

                        </div>

                        <div class="cn-playlist-item">

                            <div class="cn-item-info">

                                <span>MODULE 03</span>

                                <h5>
                                    <i class="bi bi-filetype-js"></i>
                                    JavaScript
                                </h5>

                                <p>
                                    Build interactive and dynamic experiences.
                                </p>

                            </div>

                            <span class="cn-item-duration">
                                20 Lessons
                            </span>

                        </div>
                        <div class="cn-playlist-item">

                            <div class="cn-item-info">

                                <span>MODULE 04</span>

                                <h5>
                                    <i class="bi bi-filetype-php"></i>
                                    PHP Development
                                </h5>

                                <p>
                                    Understand backend development and databases.
                                </p>

                            </div>

                            <span class="cn-item-duration">
                                18 Lessons
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>

<div class="py-4">
    <h1 class="h2">
        <i class="bi bi-tags"></i>
        Categories Management
    </h1>

</div>



<div class="card mb-4">

    <div class="card-header">

        <h5 class="card-title mb-0">
            Add New Category
        </h5>

    </div>

    <div class="card-body">

        <form method="POST" class="row g-3">

            <div class="col-md-4">

                <label for="categoryName" class="form-label">
                    Category Name *
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="categoryName"
                    name="name"
                    required>

            </div>


            <div class="col-md-6">

                <label for="categoryDescription" class="form-label">
                    Description
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="categoryDescription"
                    name="description">

            </div>


            <div class="col-md-2">

                <label class="form-label">&nbsp;</label>

                <button
                    type="submit"
                    class="btn explore-btn w-100"
                    name="add_category">

                    <i class="bi bi-plus-circle"></i>
                    Add

                </button>

            </div>

        </form>

    </div>

</div>


<div class="card">

    <div class="card-header">

        <h5 class="card-title mb-0">
            All Categories
        </h5>

    </div>


    <div class="card-body">

        <div class="table-responsive">

            <table
                class="table table-striped table-hover"
                id="categoriesTable">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>

                </thead>


                <tbody>

                    <?php

                    $stmt = $pdo->prepare(
                        "SELECT * FROM categories ORDER BY created_at DESC"
                    );

                    $stmt->execute();

                    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($categories as $category):

                    ?>

                        <tr>
                            <td><?php echo $category['id']; ?></td>
                            <td><?php echo $category['name']; ?> </td>
                            <td><?php echo $category['description']; ?> </td>
                            <td><?php echo $category['created_at']; ?></td>
                            <td>
                                <a href="editcategories.php?id=<?php echo $category['id']; ?>"class="btn explore-btn btn-sm">
                                    <i class="bi bi-pencil"></i>Edit</a>

                                <a href="deletecategory.php?id=<?php echo $category['id']; ?>" class="btn explore-btn btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this category?')">
                                    <i class="bi bi-trash"></i>Delete</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>



<?php include 'includes/footer.php'; ?>