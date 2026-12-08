
<?php

// Admin Authentication
include("../includes/admin-auth.php");

// Database Connection
include("../config/db.php");

// Fetch Courses
$sql = "SELECT
            courses.*,
            departments.department_name,
            semesters.semester_name

        FROM courses

        LEFT JOIN departments
        ON courses.department_id = departments.id

        LEFT JOIN semesters
        ON courses.semester_id = semesters.id

        ORDER BY courses.id DESC";

$result = mysqli_query($conn, $sql);

// Check Query Error
if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

// Header
include("../includes/header.php");

?>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 p-0">
            <?php include("../includes/admin-sidebar.php"); ?>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">

            <!-- Page Heading -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Course Management</h2>

                <a href="add-course.php" class="btn btn-success">
                    Add Course
                </a>

            </div>

            <!-- Success Message -->
            <?php if (isset($_SESSION['success'])): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                </div>

                <?php unset($_SESSION['success']); ?>

            <?php endif; ?>

            <!-- Error Message -->
            <?php if (isset($_SESSION['error'])): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>

                <?php unset($_SESSION['error']); ?>

            <?php endif; ?>

            <!-- Course Table -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (mysqli_num_rows($result) > 0): ?>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($row['id']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['course_code']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['course_name']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['department_name'] ?? 'N/A') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['semester_name'] ?? 'N/A') ?>
                                    </td>

                                    <td>

                                        <!-- Edit Button -->
                                        <a href="edit-course.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">
                                            Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="delete-course.php"
                                              method="POST"
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this course?');">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= $row['id'] ?>">

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="6" class="text-center">
                                    No Courses Found.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
