
<?php

require_once("../includes/admin-auth.php");
require_once("../config/db.php");

// Get book ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "Invalid book ID!";
    header("Location: books.php");
    exit();
}

// Fetch existing book
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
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

// Fetch dropdown data
$departments = $conn->query(
    "SELECT * FROM departments ORDER BY department_name ASC"
);

$semesters = $conn->query(
    "SELECT * FROM semesters ORDER BY id ASC"
);

$courses = $conn->query(
    "SELECT * FROM courses ORDER BY course_code ASC"
);

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name ASC"
);

$errors = [];

// Form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $edition = trim($_POST['edition'] ?? '');
    $publication_year = trim($_POST['publication_year'] ?? '');

    $department_id = (int)($_POST['department_id'] ?? 0);
    $semester_id = (int)($_POST['semester_id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);

    $description = trim($_POST['description'] ?? '');

    // Required field validation
    if ($title === '') {
        $errors[] = "Book title is required.";
    }

    if ($author === '') {
        $errors[] = "Author name is required.";
    }

    if ($department_id <= 0) {
        $errors[] = "Please select a department.";
    }

    if ($semester_id <= 0) {
        $errors[] = "Please select a semester.";
    }

    if ($course_id <= 0) {
        $errors[] = "Please select a course.";
    }

    if ($category_id <= 0) {
        $errors[] = "Please select a category.";
    }

    if ($publication_year !== '') {
        if (
            !ctype_digit($publication_year) ||
            (int)$publication_year < 1901 ||
            (int)$publication_year > 2155
        ) {
            $errors[] = "Please enter a valid publication year.";
        }
    }

    // Verify selected course belongs to selected department and semester
    if (
        $department_id > 0 &&
        $semester_id > 0 &&
        $course_id > 0
    ) {
        $check_course = $conn->prepare(
            "SELECT id FROM courses
             WHERE id = ? AND department_id = ? AND semester_id = ?"
        );

        $check_course->bind_param(
            "iii",
            $course_id,
            $department_id,
            $semester_id
        );

        $check_course->execute();
        $course_result = $check_course->get_result();

        if ($course_result->num_rows === 0) {
            $errors[] = "Selected course does not match the department and semester.";
        }

        $check_course->close();
    }

    // Verify category exists
    if ($category_id > 0) {
        $check_category = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );

        $check_category->bind_param("i", $category_id);
        $check_category->execute();

        if ($check_category->get_result()->num_rows === 0) {
            $errors[] = "Invalid category selected.";
        }

        $check_category->close();
    }

    // Keep current image if no new image is uploaded
    $image_path = $book['image_path'];
    $new_image_uploaded = false;

    // Handle new image upload
    if (
        isset($_FILES['book_image']) &&
        $_FILES['book_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['book_image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Image upload failed.";
        } else {

            $image = $_FILES['book_image'];

            if ($image['size'] > 2 * 1024 * 1024) {
                $errors[] = "Image must be less than 2MB.";
            }

            $image_info = getimagesize($image['tmp_name']);

            $allowed_types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $mime_type = $image_info
                ? $image_info['mime']
                : '';

            if (!isset($allowed_types[$mime_type])) {
                $errors[] = "Only JPG, PNG and WEBP images are allowed.";
            }

            if (empty($errors)) {

                $upload_directory = "../uploads/book-covers/";

                if (!is_dir($upload_directory)) {
                    mkdir($upload_directory, 0755, true);
                }

                $file_name = bin2hex(random_bytes(16))
                    . "." . $allowed_types[$mime_type];

                $destination = $upload_directory . $file_name;

                if (
                    move_uploaded_file(
                        $image['tmp_name'],
                        $destination
                    )
                ) {
                    $image_path = "uploads/book-covers/" . $file_name;
                    $new_image_uploaded = true;
                } else {
                    $errors[] = "Could not save uploaded image.";
                }
            }
        }
    }

    // Update book
    if (empty($errors)) {

        $update = $conn->prepare(
            "UPDATE books SET
                title = ?,
                author = ?,
                isbn = ?,
                publisher = ?,
                edition = ?,
                publication_year = NULLIF(?, ''),
                department_id = ?,
                semester_id = ?,
                course_id = ?,
                category_id = ?,
                description = ?,
                image_path = ?
            WHERE id = ?"
        );

        $update->bind_param(
            "ssssssiiiissi",
            $title,
            $author,
            $isbn,
            $publisher,
            $edition,
            $publication_year,
            $department_id,
            $semester_id,
            $course_id,
            $category_id,
            $description,
            $image_path,
            $id
        );

        if ($update->execute()) {

            // Delete old image after successful update
            if (
                $new_image_uploaded &&
                !empty($book['image_path'])
            ) {

                $old_relative_path = $book['image_path'];

                $prefix = "uploads/book-covers/";

                if (
                    strpos($old_relative_path, $prefix) === 0 &&
                    basename($old_relative_path) ===
                    substr($old_relative_path, strlen($prefix))
                ) {

                    $old_image = realpath("../" . $old_relative_path);
                    $upload_root = realpath("../uploads/book-covers/");

                    if (
                        $old_image &&
                        $upload_root &&
                        strpos(
                            $old_image,
                            $upload_root . DIRECTORY_SEPARATOR
                        ) === 0 &&
                        is_file($old_image)
                    ) {
                        unlink($old_image);
                    }
                }
            }

            $update->close();

            $_SESSION['success'] = "Book updated successfully!";

            header("Location: books.php");
            exit();

        } else {

            // Remove new image if database update fails
            if ($new_image_uploaded) {
                $new_file = "../" . $image_path;

                if (is_file($new_file)) {
                    unlink($new_file);
                }
            }

            $errors[] = "Something went wrong. Please try again.";
        }

        $update->close();
    }

    // Preserve submitted values
    $book = array_merge($book, [
        'title' => $title,
        'author' => $author,
        'isbn' => $isbn,
        'publisher' => $publisher,
        'edition' => $edition,
        'publication_year' => $publication_year,
        'department_id' => $department_id,
        'semester_id' => $semester_id,
        'course_id' => $course_id,
        'category_id' => $category_id,
        'description' => $description,
        'image_path' => $image_path
    ]);
}

// Escape output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

include("../includes/header.php");

?>

<div class="container-fluid">
    <div class="row">

        <?php include("../includes/admin-sidebar.php"); ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Edit Book</h2>

                <a href="books.php" class="btn btn-secondary">
                    Back to Books
                </a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">

                    <form method="POST" enctype="multipart/form-data">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Book Title *</label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    value="<?= e($book['title']) ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Author *</label>

                                <input
                                    type="text"
                                    name="author"
                                    class="form-control"
                                    value="<?= e($book['author']) ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">ISBN</label>

                                <input
                                    type="text"
                                    name="isbn"
                                    class="form-control"
                                    value="<?= e($book['isbn']) ?>"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Publisher</label>

                                <input
                                    type="text"
                                    name="publisher"
                                    class="form-control"
                                    value="<?= e($book['publisher']) ?>"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Edition</label>

                                <input
                                    type="text"
                                    name="edition"
                                    class="form-control"
                                    value="<?= e($book['edition']) ?>"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Publication Year</label>

                                <input
                                    type="number"
                                    name="publication_year"
                                    class="form-control"
                                    value="<?= e($book['publication_year']) ?>"
                                    min="1901"
                                    max="2155"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department *</label>

                                <select
                                    name="department_id"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Select Department</option>

                                    <?php while ($department = $departments->fetch_assoc()): ?>

                                        <option
                                            value="<?= e($department['id']) ?>"
                                            <?= $book['department_id'] == $department['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($department['department_name']) ?>
                                        </option>

                                    <?php endwhile; ?>

                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester *</label>

                                <select
                                    name="semester_id"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Select Semester</option>

                                    <?php while ($semester = $semesters->fetch_assoc()): ?>

                                        <option
                                            value="<?= e($semester['id']) ?>"
                                            <?= $book['semester_id'] == $semester['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($semester['semester_name']) ?>
                                        </option>

                                    <?php endwhile; ?>

                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course *</label>

                                <select
                                    name="course_id"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Select Course</option>

                                    <?php while ($course = $courses->fetch_assoc()): ?>

                                        <option
                                            value="<?= e($course['id']) ?>"
                                            <?= $book['course_id'] == $course['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($course['course_code']) ?>
                                            -
                                            <?= e($course['course_name']) ?>
                                        </option>

                                    <?php endwhile; ?>

                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category *</label>

                                <select
                                    name="category_id"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Select Category</option>

                                    <?php while ($category = $categories->fetch_assoc()): ?>

                                        <option
                                            value="<?= e($category['id']) ?>"
                                            <?= $book['category_id'] == $category['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($category['category_name']) ?>
                                        </option>

                                    <?php endwhile; ?>

                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Description</label>

                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                ><?= e($book['description']) ?></textarea>
                            </div>

                            <div class="col-12 mb-3">

                                <label class="form-label">Current Book Cover</label>

                                <div>
                                    <?php if (!empty($book['image_path'])): ?>

                                        <img
                                            src="../<?= e($book['image_path']) ?>"
                                            alt="Book Cover"
                                            style="width:120px;height:150px;object-fit:cover;"
                                            class="rounded border"
                                        >

                                    <?php else: ?>

                                        <p>No cover image available.</p>

                                    <?php endif; ?>
                                </div>

                            </div>

                            <div class="col-12 mb-3">

                                <label class="form-label">
                                    Replace Book Cover (Optional)
                                </label>

                                <input
                                    type="file"
                                    name="book_image"
                                    id="book_image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <small class="text-muted">
                                    JPG, PNG or WEBP. Maximum size 2MB.
                                    Leave empty to keep the current image.
                                </small>

                                <div class="mt-3">
                                    <img
                                        id="imagePreview"
                                        src=""
                                        alt="New Image Preview"
                                        style="width:120px;display:none;"
                                        class="rounded border"
                                    >
                                </div>

                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Update Book
                        </button>

                        <a href="books.php" class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

        </main>

    </div>
</div>

<script>
const imageInput = document.getElementById("book_image");
const imagePreview = document.getElementById("imagePreview");

imageInput.addEventListener("change", function () {

    const file = this.files[0];

    if (file) {
        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = "block";
    } else {
        imagePreview.src = "";
        imagePreview.style.display = "none";
    }

});
</script>

<?php include("../includes/footer.php"); ?>
