
<?php

// Admin Authentication
include("../includes/admin-auth.php");

// Database Connection
include("../config/db.php");

// Only POST Request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: semesters.php");
    exit();
}

// Get Semester ID
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {

    $_SESSION['error'] = "Invalid Semester ID!";
    header("Location: semesters.php");
    exit();
}

// Check Semester Exists
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM semesters WHERE id = ?"
);

mysqli_stmt_bind_param($check, "i", $id);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);
$semester = mysqli_fetch_assoc($result);

mysqli_stmt_close($check);

if (!$semester) {

    $_SESSION['error'] = "Semester not found!";
    header("Location: semesters.php");
    exit();
}

// Check Related Students
$student_check = mysqli_prepare(
    $conn,
    "SELECT id FROM students WHERE semester_id = ? LIMIT 1"
);

mysqli_stmt_bind_param($student_check, "i", $id);
mysqli_stmt_execute($student_check);

$student_result = mysqli_stmt_get_result($student_check);

$has_students = mysqli_num_rows($student_result) > 0;

mysqli_stmt_close($student_check);

// Check Related Books
$book_check = mysqli_prepare(
    $conn,
    "SELECT id FROM books WHERE semester_id = ? LIMIT 1"
);

mysqli_stmt_bind_param($book_check, "i", $id);
mysqli_stmt_execute($book_check);

$book_result = mysqli_stmt_get_result($book_check);

$has_books = mysqli_num_rows($book_result) > 0;

mysqli_stmt_close($book_check);

// Prevent Deletion If Related Data Exists
if ($has_students || $has_books) {

    $_SESSION['error'] =
        "Cannot delete this semester! Students or books are associated with it.";

    header("Location: semesters.php");
    exit();
}

// Delete Semester
$delete = mysqli_prepare(
    $conn,
    "DELETE FROM semesters WHERE id = ?"
);

mysqli_stmt_bind_param($delete, "i", $id);

if (mysqli_stmt_execute($delete)) {

    $_SESSION['success'] = "Semester deleted successfully.";

} else {

    $_SESSION['error'] = "Failed to delete semester.";

}

mysqli_stmt_close($delete);

header("Location: semesters.php");
exit();

?>
