
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

// Only POST Request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: courses.php");
    exit();
}

// Get Course ID
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {

    $_SESSION['error'] = "Invalid Course ID!";
    header("Location: courses.php");
    exit();
}

// Check Course Exists
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM courses WHERE id = ?"
);

mysqli_stmt_bind_param($check, "i", $id);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);
$course = mysqli_fetch_assoc($result);

mysqli_stmt_close($check);

if (!$course) {

    $_SESSION['error'] = "Course not found!";
    header("Location: courses.php");
    exit();
}

// Check Related Books
$book_check = mysqli_prepare(
    $conn,
    "SELECT id FROM books WHERE course_id = ? LIMIT 1"
);

mysqli_stmt_bind_param($book_check, "i", $id);
mysqli_stmt_execute($book_check);

$book_result = mysqli_stmt_get_result($book_check);

$has_books = mysqli_num_rows($book_result) > 0;

mysqli_stmt_close($book_check);

// Prevent Deletion
if ($has_books) {

    $_SESSION['error'] =
        "Cannot delete this course! Books are associated with it.";

    header("Location: courses.php");
    exit();
}

// Delete Course
$delete = mysqli_prepare(
    $conn,
    "DELETE FROM courses WHERE id = ?"
);

mysqli_stmt_bind_param($delete, "i", $id);

if (mysqli_stmt_execute($delete)) {

    $_SESSION['success'] = "Course deleted successfully.";

} else {

    $_SESSION['error'] = "Failed to delete course.";

}

mysqli_stmt_close($delete);

header("Location: courses.php");
exit();

?>
