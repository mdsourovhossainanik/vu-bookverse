
<?php

// ========================================
// 1. ADMIN AUTHENTICATION
// ========================================

include("../includes/admin-auth.php");
include("../config/db.php");


// ========================================
// 2. SESSION MESSAGE
// ========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";


// ========================================
// 3. FETCH DROPDOWN DATA
// ========================================

$departments = mysqli_query(
    $conn,
    "SELECT * FROM departments ORDER BY department_name"
);

$semesters = mysqli_query(
    $conn,
    "SELECT * FROM semesters ORDER BY id"
);

$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY category_name"
);

$courses = mysqli_query(
    $conn,
    "SELECT * FROM courses ORDER BY course_code"
);


// ========================================
// 4. FORM SUBMISSION
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get Form Values

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $edition = trim($_POST['edition'] ?? '');
    $year = trim($_POST['publication_year'] ?? '');

    $department_id = (int)($_POST['department_id'] ?? 0);
    $semester_id = (int)($_POST['semester_id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);

    $description = trim($_POST['description'] ?? '');


    // ====================================
    // 5. VALIDATE FORM DATA
    // ====================================

    if (
        $title === '' ||
        $author === '' ||
        $department_id <= 0 ||
        $semester_id <= 0 ||
        $course_id <= 0 ||
        $category_id <= 0
    ) {

        $error = "Please fill in all required fields.";

    } elseif (
        $year !== '' &&
        (
            !ctype_digit($year) ||
            (int)$year < 1901 ||
            (int)$year > 2155
        )
    ) {

        $error = "Please enter a valid publication year.";

    } elseif (
        !isset($_FILES['book_image']) ||
        $_FILES['book_image']['error'] !== UPLOAD_ERR_OK
    ) {

        $error = "Please select a book cover image.";

    } else {


        // ====================================
        // 6. VALIDATE IMAGE
        // ====================================

        $image = $_FILES['book_image'];

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        $maxSize = 2 * 1024 * 1024; // 2 MB

        $imageInfo = getimagesize($image['tmp_name']);

        $mimeType = $imageInfo
            ? $imageInfo['mime']
            : '';

        if ($image['size'] > $maxSize) {

            $error = "Image size must be maximum 2 MB.";

        } elseif (
            !$imageInfo ||
            !in_array($mimeType, $allowedTypes, true)
        ) {

            $error = "Only JPG, JPEG, PNG and WEBP images are allowed.";

        } else {


            // ====================================
            // 7. CREATE UPLOAD DIRECTORY
            // ====================================

            $uploadDirectory = "../uploads/book-covers/";

            if (!is_dir($uploadDirectory)) {

                mkdir($uploadDirectory, 0755, true);

            }


            // ====================================
            // 8. GENERATE UNIQUE IMAGE NAME
            // ====================================

            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $extension = $extensions[$mimeType];

            $imageName = bin2hex(random_bytes(16))
                . "." . $extension;

            $imagePath = $uploadDirectory . $imageName;

            $databaseImagePath =
                "uploads/book-covers/" . $imageName;


            // ====================================
            // 9. MOVE IMAGE TO UPLOAD FOLDER
            // ====================================

            if (move_uploaded_file(
                $image['tmp_name'],
                $imagePath
            )) {


                // ====================================
                // 10. INSERT BOOK INTO DATABASE
                // ====================================

                $sql = "

                INSERT INTO books (

                    title,
                    author,
                    isbn,
                    publisher,
                    edition,
                    publication_year,
                    department_id,
                    semester_id,
                    course_id,
                    category_id,
                    description,
                    image_path

                )

                VALUES (?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?, ?, ?, ?)

                ";


                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssssiiiiss",
                        $title,
                        $author,
                        $isbn,
                        $publisher,
                        $edition,
                        $year,
                        $department_id,
                        $semester_id,
                        $course_id,
                        $category_id,
                        $description,
                        $databaseImagePath
                    );


                    // Execute Query

                    if (mysqli_stmt_execute($stmt)) {

                        mysqli_stmt_close($stmt);

                        // Success Message

                        $_SESSION['success'] =
                            "Book added successfully!";

                        header("Location: books.php");
                        exit();

                    } else {

                        $error = "Database Error: "
                            . mysqli_stmt_error($stmt);

                        // Remove Uploaded Image

                        unlink($imagePath);

                        mysqli_stmt_close($stmt);

                    }

                } else {

                    $error = "Database query preparation failed.";

                    unlink($imagePath);

                }

            } else {

                $error = "Image upload failed.";

            }

        }

    }

}


// ========================================
// 11. INCLUDE HEADER
// ========================================

include("../includes/header.php");

?>


<div class="container-fluid">

    <div class="row">


        <!-- ADMIN SIDEBAR -->

        <div class="col-md-2 p-0">

            <?php
            include("../includes/admin-sidebar.php");
            ?>

        </div>


        <!-- MAIN CONTENT -->

        <div class="col-md-10 p-4">


            <!-- PAGE HEADER -->

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Add New Book</h2>

                <a
                    href="books.php"
                    class="btn btn-secondary"
                >

                    Back to Books

                </a>

            </div>


            <!-- ERROR MESSAGE -->

            <?php if ($error !== '') { ?>

                <div class="alert alert-danger">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <!-- ADD BOOK FORM -->

            <div class="card shadow-sm">

                <div class="card-body">

                    <form
                        method="POST"
                        enctype="multipart/form-data"
                    >


                        <div class="row">


                            <!-- BOOK TITLE -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Book Title *

                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    placeholder="Enter book title"
                                    value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                                    required
                                >

                            </div>


                            <!-- AUTHOR -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Author Name *

                                </label>

                                <input
                                    type="text"
                                    name="author"
                                    class="form-control"
                                    placeholder="Enter author name"
                                    value="<?php echo htmlspecialchars($_POST['author'] ?? ''); ?>"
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
                                    placeholder="Enter ISBN"
                                    value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>"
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
                                    placeholder="Enter publisher"
                                    value="<?php echo htmlspecialchars($_POST['publisher'] ?? ''); ?>"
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
                                    placeholder="Example: 3rd Edition"
                                    value="<?php echo htmlspecialchars($_POST['edition'] ?? ''); ?>"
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
                                    placeholder="Example: 2024"
                                    min="1901"
                                    max="2155"
                                    value="<?php echo htmlspecialchars($_POST['publication_year'] ?? ''); ?>"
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

                                    <?php while ($d = mysqli_fetch_assoc($departments)) { ?>

                                        <option
                                            value="<?php echo $d['id']; ?>"
                                            <?php echo (($_POST['department_id'] ?? '') == $d['id']) ? 'selected' : ''; ?>
                                        >

                                            <?php echo htmlspecialchars($d['department_name']); ?>

                                        </option>

                                    <?php } ?>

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

                                    <?php while ($s = mysqli_fetch_assoc($semesters)) { ?>

                                        <option
                                            value="<?php echo $s['id']; ?>"
                                            <?php echo (($_POST['semester_id'] ?? '') == $s['id']) ? 'selected' : ''; ?>
                                        >

                                            <?php echo htmlspecialchars($s['semester_name']); ?>

                                        </option>

                                    <?php } ?>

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

                                    <?php while ($c = mysqli_fetch_assoc($courses)) { ?>

                                        <option
                                            value="<?php echo $c['id']; ?>"
                                            <?php echo (($_POST['course_id'] ?? '') == $c['id']) ? 'selected' : ''; ?>
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $c['course_code'] . " - " . $c['course_name']
                                            );
                                            ?>

                                        </option>

                                    <?php } ?>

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

                                    <?php while ($c = mysqli_fetch_assoc($categories)) { ?>

                                        <option
                                            value="<?php echo $c['id']; ?>"
                                            <?php echo (($_POST['category_id'] ?? '') == $c['id']) ? 'selected' : ''; ?>
                                        >

                                            <?php echo htmlspecialchars($c['category_name']); ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </div>


                            <!-- DESCRIPTION -->

                            <div class="col-12 mb-3">

                                <label class="form-label">

                                    Book Description

                                </label>

                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Enter book description"
                                ><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

                            </div>


                            <!-- BOOK IMAGE -->

                            <div class="col-12 mb-4">

                                <label class="form-label">

                                    Book Cover Image *

                                </label>

                                <input
                                    type="file"
                                    name="book_image"
                                    id="book_image"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    required
                                >

                                <small class="text-muted">

                                    Allowed: JPG, JPEG, PNG, WEBP.
                                    Maximum size: 2 MB.

                                </small>


                                <!-- IMAGE PREVIEW -->

                                <div class="mt-3">

                                    <img
                                        id="image_preview"
                                        src=""
                                        alt="Image Preview"
                                        style="max-width:150px; display:none;"
                                        class="img-thumbnail"
                                    >

                                </div>

                            </div>


                            <!-- SUBMIT BUTTON -->

                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >

                                    Add Book

                                </button>

                                <a
                                    href="books.php"
                                    class="btn btn-secondary"
                                >

                                    Cancel

                                </a>

                            </div>


                        </div>

                    </form>

                </div>

            </div>


        </div>

    </div>

</div>


<!-- ======================================== -->
<!-- IMAGE PREVIEW JAVASCRIPT -->
<!-- ======================================== -->

<script>

const imageInput = document.getElementById("book_image");

const imagePreview = document.getElementById("image_preview");

imageInput.addEventListener("change", function() {

    const file = this.files[0];

    if (file) {

        imagePreview.src = URL.createObjectURL(file);

        imagePreview.style.display = "block";

    } else {

        imagePreview.style.display = "none";

    }

});

</script>


<?php

include("../includes/footer.php");

?>
