
<?php

include("../includes/student-auth.php");
include("../config/db.php");


// ========================================
// 1. GET SEARCH AND FILTER VALUES
// ========================================

$search = trim($_GET['search'] ?? '');

$department = (int)($_GET['department'] ?? 0);

$semester = (int)($_GET['semester'] ?? 0);

$category = (int)($_GET['category'] ?? 0);


// ========================================
// 2. PAGINATION SETTINGS
// ========================================

$limit = 6;

$page = isset($_GET['page'])
    ? max(1, (int)$_GET['page'])
    : 1;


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


// ========================================
// 4. BUILD SEARCH AND FILTER CONDITIONS
// ========================================

$conditions = " WHERE 1=1 ";

$types = "";

$params = [];


// Search

if ($search !== "") {

    $conditions .= "

    AND (
        books.title LIKE ?
        OR books.author LIKE ?
        OR books.isbn LIKE ?
        OR courses.course_code LIKE ?
        OR courses.course_name LIKE ?
    )

    ";

    $searchTerm = "%" . $search . "%";

    $types .= "sssss";

    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;

}


// Department Filter

if ($department > 0) {

    $conditions .= " AND books.department_id = ? ";

    $types .= "i";

    $params[] = $department;

}


// Semester Filter

if ($semester > 0) {

    $conditions .= " AND books.semester_id = ? ";

    $types .= "i";

    $params[] = $semester;

}


// Category Filter

if ($category > 0) {

    $conditions .= " AND books.category_id = ? ";

    $types .= "i";

    $params[] = $category;

}


// ========================================
// 5. HELPER FUNCTION FOR PREPARED STATEMENT
// ========================================

function bindStatementParams($stmt, $types, $params)
{

    if (!empty($types)) {

        $bindParams = [];

        $bindParams[] = $types;

        foreach ($params as $key => $value) {

            $bindParams[] = &$params[$key];

        }

        call_user_func_array(
            [$stmt, 'bind_param'],
            $bindParams
        );

    }

}


// ========================================
// 6. COUNT TOTAL MATCHING BOOKS
// ========================================

$countSql = "

SELECT COUNT(*) AS total

FROM books

LEFT JOIN courses
ON books.course_id = courses.id

" . $conditions;


$countStmt = mysqli_prepare($conn, $countSql);

bindStatementParams(
    $countStmt,
    $types,
    $params
);

mysqli_stmt_execute($countStmt);

$countResult = mysqli_stmt_get_result($countStmt);

$countData = mysqli_fetch_assoc($countResult);

$totalBooks = (int)$countData['total'];

mysqli_stmt_close($countStmt);


// ========================================
// 7. CALCULATE TOTAL PAGES
// ========================================

$totalPages = max(
    1,
    ceil($totalBooks / $limit)
);


// Prevent Invalid Page Number

if ($page > $totalPages) {

    $page = $totalPages;

}


// Calculate Offset

$offset = ($page - 1) * $limit;


// ========================================
// 8. FETCH BOOKS WITH PAGINATION
// ========================================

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

" . $conditions . "

ORDER BY books.id DESC

LIMIT ? OFFSET ?

";


$stmt = mysqli_prepare($conn, $sql);


// Add LIMIT and OFFSET Parameters

$finalTypes = $types . "ii";

$finalParams = $params;

$finalParams[] = $limit;
$finalParams[] = $offset;


// Bind Parameters

bindStatementParams(
    $stmt,
    $finalTypes,
    $finalParams
);


// Execute Query

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


// ========================================
// 9. INCLUDE HEADER
// ========================================

include("../includes/header.php");

?>

<div class="container-fluid">

    <div class="row">

        <!-- Student Sidebar -->

        <div class="col-md-2 p-0">

            <?php
            include("../includes/student-sidebar.php");
            ?>

        </div>


        <!-- Main Content -->

        <div class="col-md-10 p-4">

            <h2 class="mb-4">Book Catalog</h2>


            <!-- ================================= -->
            <!-- SEARCH AND FILTER FORM -->
            <!-- ================================= -->

            <form method="GET" class="row g-3 mb-4">

                <!-- Search -->

                <div class="col-md-3">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search Book"
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>


                <!-- Department -->

                <div class="col-md-3">

                    <select
                        name="department"
                        class="form-select"
                    >

                        <option value="">All Departments</option>

                        <?php while ($d = mysqli_fetch_assoc($departments)) { ?>

                            <option
                                value="<?php echo $d['id']; ?>"
                                <?php echo ($department == $d['id']) ? 'selected' : ''; ?>
                            >

                                <?php echo htmlspecialchars($d['department_name']); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Semester -->

                <div class="col-md-2">

                    <select
                        name="semester"
                        class="form-select"
                    >

                        <option value="">All Semesters</option>

                        <?php while ($s = mysqli_fetch_assoc($semesters)) { ?>

                            <option
                                value="<?php echo $s['id']; ?>"
                                <?php echo ($semester == $s['id']) ? 'selected' : ''; ?>
                            >

                                <?php echo htmlspecialchars($s['semester_name']); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Category -->

                <div class="col-md-2">

                    <select
                        name="category"
                        class="form-select"
                    >

                        <option value="">All Categories</option>

                        <?php while ($c = mysqli_fetch_assoc($categories)) { ?>

                            <option
                                value="<?php echo $c['id']; ?>"
                                <?php echo ($category == $c['id']) ? 'selected' : ''; ?>
                            >

                                <?php echo htmlspecialchars($c['category_name']); ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Filter Button -->

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-success w-100"
                    >

                        Filter

                    </button>

                </div>

            </form>


            <!-- ================================= -->
            <!-- BOOK COUNT -->
            <!-- ================================= -->

            <p class="text-muted">

                Showing

                <?php
                echo $totalBooks > 0 ? $offset + 1 : 0;
                ?>

                -

                <?php
                echo min($offset + $limit, $totalBooks);
                ?>

                of

                <?php echo $totalBooks; ?>

                Books

            </p>


            <!-- ================================= -->
            <!-- NO BOOK FOUND -->
            <!-- ================================= -->

            <?php if ($totalBooks == 0) { ?>

                <div class="alert alert-warning">

                    No Books Found.

                </div>

            <?php } ?>


            <!-- ================================= -->
            <!-- BOOK CARDS -->
            <!-- ================================= -->

            <div class="row">

                <?php while ($book = mysqli_fetch_assoc($result)) { ?>

                    <div class="col-md-4 col-lg-4 mb-4">

                        <div class="card h-100 shadow-sm">


                            <!-- Book Cover -->

                            <?php

                            $image = "../" . $book['image_path'];

                            if (
                                !empty($book['image_path']) &&
                                file_exists(__DIR__ . "/../" . $book['image_path'])
                            ) {

                            ?>

                                <img
                                    src="<?php echo htmlspecialchars($image); ?>"
                                    class="card-img-top"
                                    alt="Book Cover"
                                    style="height:250px; object-fit:contain;"
                                >

                            <?php } else { ?>

                                <div
                                    class="bg-light d-flex align-items-center justify-content-center"
                                    style="height:250px;"
                                >

                                    <span class="text-muted">
                                        No Cover Available
                                    </span>

                                </div>

                            <?php } ?>


                            <!-- Book Information -->

                            <div class="card-body">

                                <h5 class="card-title">

                                    <?php
                                    echo htmlspecialchars($book['title']);
                                    ?>

                                </h5>


                                <p class="card-text">

                                    <strong>Author:</strong>

                                    <?php
                                    echo htmlspecialchars($book['author']);
                                    ?>

                                </p>


                                <p class="card-text">

                                    <strong>Course:</strong>

                                    <?php
                                    echo htmlspecialchars($book['course_code'] ?? '');
                                    ?>

                                </p>


                                <p class="card-text">

                                    <strong>Department:</strong>

                                    <?php
                                    echo htmlspecialchars($book['department_name'] ?? '');
                                    ?>

                                </p>


                                <a
                                    href="book-details.php?id=<?php echo $book['id']; ?>"
                                    class="btn btn-primary"
                                >

                                    View Details

                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>


            <!-- ================================= -->
            <!-- PAGINATION -->
            <!-- ================================= -->

            <?php if ($totalBooks > 0 && $totalPages > 1) { ?>

                <?php

                // Preserve Search and Filter Values

                $queryParams = [];

                if ($search !== "") {
                    $queryParams['search'] = $search;
                }

                if ($department > 0) {
                    $queryParams['department'] = $department;
                }

                if ($semester > 0) {
                    $queryParams['semester'] = $semester;
                }

                if ($category > 0) {
                    $queryParams['category'] = $category;
                }

                ?>


                <nav aria-label="Book pagination">

                    <ul class="pagination justify-content-center mt-4">


                        <!-- Previous Button -->

                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">

                            <?php

                            $queryParams['page'] = $page - 1;

                            ?>

                            <a
                                class="page-link"
                                href="?<?php echo htmlspecialchars(http_build_query($queryParams)); ?>"
                            >

                                Previous

                            </a>

                        </li>


                        <!-- Page Numbers -->

                        <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

                            <?php

                            $queryParams['page'] = $i;

                            ?>

                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">

                                <a
                                    class="page-link"
                                    href="?<?php echo htmlspecialchars(http_build_query($queryParams)); ?>"
                                >

                                    <?php echo $i; ?>

                                </a>

                            </li>

                        <?php } ?>


                        <!-- Next Button -->

                        <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">

                            <?php

                            $queryParams['page'] = $page + 1;

                            ?>

                            <a
                                class="page-link"
                                href="?<?php echo htmlspecialchars(http_build_query($queryParams)); ?>"
                            >

                                Next

                            </a>

                        </li>


                    </ul>

                </nav>

            <?php } ?>


        </div>

    </div>

</div>


<?php

mysqli_stmt_close($stmt);

include("../includes/footer.php");

?>
