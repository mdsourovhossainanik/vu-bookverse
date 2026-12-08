
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

// Only allow POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: departments.php");
    exit();
}


// Get Department ID
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {

    $_SESSION['error'] = "Invalid Department ID!";

    header("Location: departments.php");
    exit();
}


// Check Department Exists
$check = $conn->prepare(
    "SELECT id FROM departments WHERE id = ?"
);

$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows === 0) {

    $_SESSION['error'] = "Department not found!";

    $check->close();

    header("Location: departments.php");
    exit();
}

$check->close();


// Check Related Students
$studentCheck = $conn->prepare(
    "SELECT id FROM students WHERE department_id = ? LIMIT 1"
);

$studentCheck->bind_param("i", $id);
$studentCheck->execute();

$hasStudents = $studentCheck->get_result()->num_rows > 0;

$studentCheck->close();


// Check Related Books
$bookCheck = $conn->prepare(
    "SELECT id FROM books WHERE department_id = ? LIMIT 1"
);

$bookCheck->bind_param("i", $id);
$bookCheck->execute();

$hasBooks = $bookCheck->get_result()->num_rows > 0;

$bookCheck->close();


// Prevent Deletion
if ($hasStudents || $hasBooks) {

    $_SESSION['error'] =
        "Cannot delete this department. Students or books are associated with it.";

    header("Location: departments.php");
    exit();
}


// Delete Department
$stmt = $conn->prepare(
    "DELETE FROM departments WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['success'] =
        "Department deleted successfully.";

} else {

    $_SESSION['error'] =
        "Failed to delete department. It may have related records.";
}

$stmt->close();

header("Location: departments.php");
exit();

?>
