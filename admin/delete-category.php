<?php

include("../includes/admin-auth.php");
include("../config/db.php");

// Only POST Request Allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: categories.php");
    exit();

}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {

    $_SESSION['error'] = "Invalid category ID.";

    header("Location: categories.php");
    exit();

}

// Check Category Exists
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM categories WHERE id = ?"
);

mysqli_stmt_bind_param($check, "i", $id);
mysqli_stmt_execute($check);

$category_result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($category_result) === 0) {

    $_SESSION['error'] = "Category not found.";

    header("Location: categories.php");
    exit();

}

// Check Category Used in Books
$check_books = mysqli_prepare(
    $conn,
    "SELECT id FROM books WHERE category_id = ? LIMIT 1"
);

mysqli_stmt_bind_param($check_books, "i", $id);
mysqli_stmt_execute($check_books);

$books_result = mysqli_stmt_get_result($check_books);

if (mysqli_num_rows($books_result) > 0) {

    $_SESSION['error'] = "This category is assigned to books. You cannot delete it.";

} else {

    // Delete Category
    $delete = mysqli_prepare(
        $conn,
        "DELETE FROM categories WHERE id = ?"
    );

    mysqli_stmt_bind_param($delete, "i", $id);

    if (mysqli_stmt_execute($delete)) {

        $_SESSION['success'] = "Category deleted successfully.";

    } else {

        $_SESSION['error'] = "Failed to delete category.";

    }

}

header("Location: categories.php");
exit();

?>