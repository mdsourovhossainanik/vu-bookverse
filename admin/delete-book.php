
<?php

require_once("../includes/admin-auth.php");
require_once("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: books.php");
    exit();
}

// Receive Book ID
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "Invalid book ID!";
    header("Location: books.php");
    exit();
}

// Check whether book exists
$stmt = $conn->prepare(
    "SELECT id, image_path FROM books WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$book = $result->fetch_assoc();
$stmt->close();

if (!$book) {
    $_SESSION['error'] = "Book not found!";
    header("Location: books.php");
    exit();
}

// Delete book from database
$delete = $conn->prepare(
    "DELETE FROM books WHERE id = ?"
);

$delete->bind_param("i", $id);

if ($delete->execute()) {

    // Delete associated cover image
    if (!empty($book['image_path'])) {

        $relative_path = $book['image_path'];
        $prefix = "uploads/book-covers/";

        // Only delete files inside the book-covers folder
        if (
            strpos($relative_path, $prefix) === 0 &&
            basename($relative_path) ===
            substr($relative_path, strlen($prefix))
        ) {

            $image_file = realpath("../" . $relative_path);
            $upload_folder = realpath("../uploads/book-covers/");

            if (
                $image_file &&
                $upload_folder &&
                strpos(
                    $image_file,
                    $upload_folder . DIRECTORY_SEPARATOR
                ) === 0 &&
                is_file($image_file)
            ) {
                unlink($image_file);
            }
        }
    }

    $_SESSION['success'] = "Book deleted successfully!";

} else {

    $_SESSION['error'] = "Failed to delete book!";
}

$delete->close();

header("Location: books.php");
exit();

?>
