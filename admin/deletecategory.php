
<?php

include '../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: categories.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: categories.php");
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = ?");
$stmt->execute([$id]);

$postsCount = $stmt->fetchColumn();

if ($postsCount > 0) {
    header("Location: categories.php?error=category_used");
    exit;
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$id]);

header("Location: categories.php?deleted=1");
exit;

