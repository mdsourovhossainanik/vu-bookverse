
<?php

// Admin Authentication
include("../includes/admin-auth.php");

// Database Connection
include("../config/db.php");


// ======================================
// 1. SEARCH
// ======================================

$search = trim($_GET['search'] ?? '');


// ======================================
// 2. FETCH BOOKS
// ======================================

$sql = "

SELECT

    books.*,

    courses.course_code,
    courses.course_name,

    departments.department_name,

    semesters.semester_name,

    categories.category_name

FROM books

LEFT JOIN courses
ON books.course_id = courses.id

LEFT JOIN departments
ON books.department_id = departments.id

LEFT JOIN semesters
ON books.semester_id = semesters.id

LEFT JOIN categories
ON books.category_id = categories.id

WHERE

    books.title LIKE ?
    OR books.author LIKE ?
    OR books.isbn LIKE ?
    OR courses.course_code LIKE ?
    OR courses.course_name LIKE ?

ORDER BY books.id DESC

";

$stmt = mysqli_prepare($conn, $sql);

$searchTerm = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $searchTerm,
    $searchTerm,
    $searchTerm,
    $searchTerm,
    $searchTerm
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


// ======================================
// 3. HEADER
// ======================================

include("../includes/header.php");

?>

<div class="container-fluid">

    <div class="row">

        <!-- Admin Sidebar -->

        <div class="col-md-2 p-0">

            <?php
            include("../includes/admin-sidebar.php");
            ?>

        </div>


        <!-- Main Content -->

        <div class="col-md-10 p-4">


            <!-- ======================================
                 PAGE HEADER
            ====================================== -->

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Manage Books</h2>

                <a
                    href="add-book.php"
                    class="btn btn-success"
                >

                    + Add New Book

                </a>

            </div>


            <!-- ======================================
                 SUCCESS MESSAGE
            ====================================== -->

            <?php if (isset($_SESSION['success'])): ?>

                <div class="alert alert-success alert-dismissible fade show">

                    <?php
                    echo htmlspecialchars($_SESSION['success']);
                    ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

                <?php unset($_SESSION['success']); ?>

            <?php endif; ?>


            <!-- ======================================
                 ERROR MESSAGE
            ====================================== -->

            <?php if (isset($_SESSION['error'])): ?>

                <div class="alert alert-danger alert-dismissible fade show">

                    <?php
                    echo htmlspecialchars($_SESSION['error']);
                    ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>

                </div>

                <?php unset($_SESSION['error']); ?>

            <?php endif; ?>


            <!-- ======================================
                 SEARCH FORM
            ====================================== -->

            <form method="GET" class="row mb-4">

                <div class="col-md-5">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search title, author, ISBN or course..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        Search

                    </button>

                </div>

                <div class="col-md-2">

                    <a
                        href="books.php"
                        class="btn btn-secondary w-100"
                    >

                        Reset

                    </a>

                </div>

            </form>


            <!-- ======================================
                 BOOKS TABLE
            ====================================== -->

            <div class="card shadow-sm">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-dark">

                                <tr>

                                    <th>#</th>

                                    <th>Cover</th>

                                    <th>Book Title</th>

                                    <th>Author</th>

                                    <th>Course</th>

                                    <th>Department</th>

                                    <th>Category</th>

                                    <th>Actions</th>

                                </tr>

                            </thead>


                            <tbody>

                                <?php

                                $count = 1;

                                if (mysqli_num_rows($result) > 0) {

                                    while ($book = mysqli_fetch_assoc($result)) {

                                ?>

                                    <tr>

                                        <!-- ID -->

                                        <td>
                                            <?php echo $count++; ?>
                                        </td>


                                        <!-- Book Cover -->

                                        <td>

                                            <?php

                                            $imageFile = "../" . $book['image_path'];

                                            if (
                                                !empty($book['image_path']) &&
                                                file_exists(__DIR__ . "/../" . $book['image_path'])
                                            ) {

                                            ?>

                                                <img
                                                    src="<?php echo htmlspecialchars($imageFile); ?>"
                                                    width="55"
                                                    height="65"
                                                    style="object-fit:cover;"
                                                    alt="Book Cover"
                                                >

                                            <?php } else { ?>

                                                <span class="text-muted">
                                                    No Image
                                                </span>

                                            <?php } ?>

                                        </td>


                                        <!-- Title -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($book['title']);
                                            ?>

                                        </td>


                                        <!-- Author -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($book['author']);
                                            ?>

                                        </td>


                                        <!-- Course -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($book['course_code'] ?? '');
                                            ?>

                                        </td>


                                        <!-- Department -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($book['department_name'] ?? '');
                                            ?>

                                        </td>


                                        <!-- Category -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars($book['category_name'] ?? '');
                                            ?>

                                        </td>


                                        <!-- Actions -->

                                        <td>

                                            <div class="d-flex gap-2">

                                                <!-- Edit -->

                                                <a
                                                    href="edit-book.php?id=<?php echo (int)$book['id']; ?>"
                                                    class="btn btn-sm btn-primary"
                                                >

                                                    Edit

                                                </a>


                                                <!-- Delete -->

                                                <form
                                                    action="delete-book.php"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this book?');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?php echo (int)$book['id']; ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-danger"
                                                    >

                                                        Delete

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                <?php

                                    }

                                } else {

                                ?>

                                    <tr>

                                        <td colspan="8" class="text-center">

                                            No Books Found

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>


<?php

// Close database statement
mysqli_stmt_close($stmt);

// Footer
include("../includes/footer.php");

?>
