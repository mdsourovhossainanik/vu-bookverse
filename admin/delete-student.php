
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

// Only allow POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: students.php");
    exit();
}

// Get Student ID
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "Invalid Student ID!";
    header("Location: students.php");
    exit();
}

// Check whether student exists
$check = $conn->prepare(
    "SELECT id FROM students WHERE id = ?"
);

$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows === 0) {

    $_SESSION['error'] = "Student not found!";

    $check->close();

    header("Location: students.php");
    exit();
}

$check->close();

// Delete Student
$stmt = $conn->prepare(
    "DELETE FROM students WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['success'] = "Student deleted successfully.";

} else {

    $_SESSION['error'] = "Failed to delete student. This student may have related records.";
}

$stmt->close();

header("Location: students.php");
exit();

?>
