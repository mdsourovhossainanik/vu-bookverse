
<?php

require_once("../includes/admin-auth.php");
require_once("../config/db.php");

// ======================================
// 1. GET BOOK ID
// ======================================

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "Invalid Book ID!";
    header("Location: books.php");
    exit();
}

// ======================================
// 2. FETCH BOOK
// ======================================

$stmt = $conn->prepare(
    "SELECT * FROM books WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$book = $result->fetch_assoc();

$stmt->close();

if (!$book) {
    $_SESSION['error'] = "Book Not Found!";
    header("Location: books.php");
    exit();
}

// ======================================
// 3. FETCH DROPDOWN DATA
// ======================================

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

// ======================================
// 4. FORM SUBMISSION
// ======================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $edition = trim($_POST['edition'] ?? '');

    $publication_year = trim(
        $_POST['publication_year'] ?? ''
    );

    $department_id = (int)($_POST['department_id'] ?? 0);
    $semester_id = (int)($_POST['semester_id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);

    $description = trim($_POST['description'] ?? '');

    // ======================================
    // 5. VALIDATION
    // ======================================

    if ($title === '') {
        $errors[] = "Book title is required.";
    }

    if ($author === '') {
        $errors[] = "Author name is required.";
    }

    if ($department_id <= 0) {
        $errors[] = "Select a department.";
    }

    if ($semester_id <= 0) {
        $errors[] = "Select a semester.";
    }

    if ($course_id <= 0) {
        $errors[] = "Select a course.";
    }

    if ($category_id <= 0) {
        $errors[] = "Select a category.";
    }

    if ($publication_year !== '') {

        if (
            !ctype_digit($publication_year) ||
            (int)$publication_year < 1901 ||
            (int)$publication_year > 2155
        ) {
            $errors[] = "Invalid publication year.";
        }
    }

    // ======================================
    // 6. VERIFY COURSE
    // ======================================

    if (
        $department_id > 0 &&
        $semester_id > 0 &&
        $course_id > 0
    ) {

        $check = $conn->prepare(
            "SELECT id FROM courses
             WHERE id = ?
             AND department_id = ?
             AND semester_id = ?"
        );

        $check->bind_param(
            "iii",
            $course_id,
            $department_id,
            $semester_id
        );

        $check->execute();

        if ($check->get_result()->num_rows === 0) {
            $errors[] = "Invalid course selection.";
        }

        $check->close();
    }

    // ======================================
    // 7. VERIFY CATEGORY
    // ======================================

    if ($category_id > 0) {

        $check = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );

        $check->bind_param("i", $category_id);
        $check->execute();

        if ($check->get_result()->num_rows === 0) {
            $errors[] = "Invalid category.";
        }

        $check->close();
    }

    // ======================================
    // 8. IMAGE UPLOAD
    // ======================================

    $image_path = $book['image_path'];
    $new_image_uploaded = false;
    $new_file_path = "";

    if (
        isset($_FILES['book_image']) &&
        $_FILES['book_image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        $image = $_FILES['book_image'];

        if ($image['error'] !== UPLOAD_ERR_OK) {

            $errors[] = "Image upload failed.";

        } elseif ($image['size'] > 2 * 1024 * 1024) {

            $errors[] = "Image must be less than 2MB.";

        } else {

            $image_info = @getimagesize($image['tmp_name']);

            $allowed_types = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $mime_type = $image_info
                ? $image_info['mime']
                : '';

            if (!isset($allowed_types[$mime_type])) {

                $errors[] = "Only JPG, PNG and WEBP images allowed.";

            } else {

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

                        $new_file_path = $destination;

                        $new_image_uploaded = true;

                    } else {

                        $errors[] = "Could not save image.";

                    }
                }
            }
        }
    }

    // ======================================
    // 9. UPDATE BOOK
    // ======================================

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

                $prefix = "uploads/book-covers/";

                $old_relative_path = $book['image_path'];

                if (
                    strpos($old_relative_path, $prefix) === 0 &&
                    basename($old_relative_path) ===
                    substr($old_relative_path, strlen($prefix))
                ) {

                    $old_image = realpath("../" . $old_relative_path);

                    $upload_root = realpath(
                        "../uploads/book-covers/"
                    );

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

            $_SESSION['success'] = "Book Updated Successfully!";

            header("Location: books.php");
            exit();

        } else {

            // Remove new image if update fails

            if ($new_image_uploaded && is_file($new_file_path)) {
                unlink($new_file_path);
            }

            $errors[] = "Something went wrong. Please try again.";

            $update->close();
        }
    }

    // ======================================
    // 10. PRESERVE FORM VALUES
    // ======================================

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

// ======================================
// 11. OUTPUT ESCAPE
// ======================================

function editBookEscape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

include("../includes/header.php");

?>

<style>

 

#edit-book-page {
    background: #f5f7fb;
    min-height: 100vh;
    padding: 30px 25px;
}

/* Header */

#edit-book-page .edit-heading {
    font-size: 28px;
    font-weight: 700;
    color: #212529;
}

#edit-book-page .edit-subtitle {
    color: #6c757d;
    font-size: 14px;
}

/* Form Card */

#edit-book-page .edit-card {
    background: #ffffff;
    border: 1px solid #e9edf3;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

#edit-book-page .edit-card-body {
    padding: 30px;
}

/* Labels */

#edit-book-page .form-label {
    font-weight: 600;
    color: #343a40;
    margin-bottom: 8px;
}

/* Inputs */

#edit-book-page .form-control,
#edit-book-page .form-select {
    min-height: 43px;
    border-radius: 7px;
    border: 1px solid #ced4da;
}

#edit-book-page .form-control:focus,
#edit-book-page .form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.12);
}

/* Description */

#edit-book-page textarea.form-control {
    min-height: 110px;
}

/* Image */

#edit-book-page .current-book-image,
#edit-book-page #imagePreview {
    width: 120px;
    height: 150px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid #dee2e6;
}

/* Buttons */

#edit-book-page .edit-btn {
    padding: 10px 25px;
    font-weight: 600;
    border-radius: 7px;
}

/* Responsive */

@media(max-width:768px) {

    #edit-book-page {
        padding: 20px 12px;
    }

    #edit-book-page .edit-card-body {
        padding: 18px;
    }

    #edit-book-page .edit-heading {
        font-size: 23px;
    }

}

</style>


<!-- =====================================
     PAGE LAYOUT
===================================== -->

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->

        <div class="col-md-2 p-0">

            <?php include("../includes/admin-sidebar.php"); ?>

        </div>


        <!-- MAIN CONTENT -->

        <div class="col-md-10 p-0">

            <main id="edit-book-page">

                <!-- Page Heading -->

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>

                        <h2 class="edit-heading mb-1">
                            Edit Book
                        </h2>

                        <p class="edit-subtitle mb-0">
                            Update book information and cover image.
                        </p>

                    </div>

                    <a href="books.php" class="btn btn-secondary">
                        Back to Books
                    </a>

                </div>


                <!-- ERROR MESSAGE -->

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= editBookEscape($error) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>


                <!-- EDIT FORM -->

                <div class="edit-card">

                    <div class="edit-card-body">

                        <form
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            <div class="row">

                                <!-- TITLE -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Book Title *
                                    </label>

                                    <input
                                        type="text"
                                        name="title"
                                        class="form-control"
                                        value="<?= editBookEscape($book['title']) ?>"
                                        required
                                    >

                                </div>


                                <!-- AUTHOR -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Author *
                                    </label>

                                    <input
                                        type="text"
                                        name="author"
                                        class="form-control"
                                        value="<?= editBookEscape($book['author']) ?>"
                                        required
                                    >

                                </div>


                                <!-- ISBN -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        ISBN
                                    </label>

                                    <input
                                        type="text"
                                        name="isbn"
                                        class="form-control"
                                        value="<?= editBookEscape($book['isbn']) ?>"
                                    >

                                </div>


                                <!-- PUBLISHER -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Publisher
                                    </label>

                                    <input
                                        type="text"
                                        name="publisher"
                                        class="form-control"
                                        value="<?= editBookEscape($book['publisher']) ?>"
                                    >

                                </div>


                                <!-- EDITION -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Edition
                                    </label>

                                    <input
                                        type="text"
                                        name="edition"
                                        class="form-control"
                                        value="<?= editBookEscape($book['edition']) ?>"
                                    >

                                </div>


                                <!-- PUBLICATION YEAR -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Publication Year
                                    </label>

                                    <input
                                        type="number"
                                        name="publication_year"
                                        class="form-control"
                                        value="<?= editBookEscape($book['publication_year']) ?>"
                                        min="1901"
                                        max="2155"
                                    >

                                </div>


                                <!-- DEPARTMENT -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Department *
                                    </label>

                                    <select
                                        name="department_id"
                                        class="form-select"
                                        required
                                    >

                                        <option value="">
                                            Select Department
                                        </option>

                                        <?php while ($department = $departments->fetch_assoc()): ?>

                                            <option
                                                value="<?= $department['id'] ?>"
                                                <?= $book['department_id'] == $department['id'] ? 'selected' : '' ?>
                                            >

                                                <?= editBookEscape($department['department_name']) ?>

                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>


                                <!-- SEMESTER -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Semester *
                                    </label>

                                    <select
                                        name="semester_id"
                                        class="form-select"
                                        required
                                    >

                                        <option value="">
                                            Select Semester
                                        </option>

                                        <?php while ($semester = $semesters->fetch_assoc()): ?>

                                            <option
                                                value="<?= $semester['id'] ?>"
                                                <?= $book['semester_id'] == $semester['id'] ? 'selected' : '' ?>
                                            >

                                                <?= editBookEscape($semester['semester_name']) ?>

                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>


                                <!-- COURSE -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Course *
                                    </label>

                                    <select
                                        name="course_id"
                                        class="form-select"
                                        required
                                    >

                                        <option value="">
                                            Select Course
                                        </option>

                                        <?php while ($course = $courses->fetch_assoc()): ?>

                                            <option
                                                value="<?= $course['id'] ?>"
                                                <?= $book['course_id'] == $course['id'] ? 'selected' : '' ?>
                                            >

                                                <?= editBookEscape($course['course_code']) ?>
                                                -
                                                <?= editBookEscape($course['course_name']) ?>

                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>


                                <!-- CATEGORY -->

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Category *
                                    </label>

                                    <select
                                        name="category_id"
                                        class="form-select"
                                        required
                                    >

                                        <option value="">
                                            Select Category
                                        </option>

                                        <?php while ($category = $categories->fetch_assoc()): ?>

                                            <option
                                                value="<?= $category['id'] ?>"
                                                <?= $book['category_id'] == $category['id'] ? 'selected' : '' ?>
                                            >

                                                <?= editBookEscape($category['category_name']) ?>

                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>


                                <!-- DESCRIPTION -->

                                <div class="col-12 mb-3">

                                    <label class="form-label">
                                        Description
                                    </label>

                                    <textarea
                                        name="description"
                                        class="form-control"
                                        rows="4"
                                    ><?= editBookEscape($book['description']) ?></textarea>

                                </div>


                                <!-- CURRENT IMAGE -->

                                <div class="col-12 mb-3">

                                    <label class="form-label">
                                        Current Book Cover
                                    </label>

                                    <div>

                                        <?php if (!empty($book['image_path'])): ?>

                                            <img
                                                src="../<?= editBookEscape($book['image_path']) ?>"
                                                alt="Current Book Cover"
                                                class="current-book-image"
                                            >

                                        <?php else: ?>

                                            <p class="text-muted">
                                                No cover image available.
                                            </p>

                                        <?php endif; ?>

                                    </div>

                                </div>


                                <!-- NEW IMAGE -->

                                <div class="col-12 mb-4">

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
                                        JPG, PNG or WEBP. Maximum 2MB.
                                        Leave empty to keep current image.
                                    </small>

                                    <div class="mt-3">

                                        <img
                                            id="imagePreview"
                                            src=""
                                            alt="New Image Preview"
                                            style="display:none;"
                                        >

                                    </div>

                                </div>

                            </div>


                            <!-- ACTION BUTTONS -->

                            <div class="d-flex gap-2 flex-wrap">

                                <button
                                    type="submit"
                                    class="btn btn-primary edit-btn"
                                >
                                    Update Book
                                </button>

                                <a
                                    href="books.php"
                                    class="btn btn-secondary edit-btn"
                                >
                                    Cancel
                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </main>

        </div>

    </div>

</div>


<!-- IMAGE PREVIEW SCRIPT -->

<script>

(function () {

    const imageInput = document.getElementById("book_image");

    const imagePreview = document.getElementById("imagePreview");

    if (!imageInput || !imagePreview) {
        return;
    }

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

})();

</script>


<?php include("../includes/footer.php"); ?>
