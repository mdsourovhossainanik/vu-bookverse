
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$error = "";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid Course ID!");
}

// Fetch Existing Course
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM courses WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$course = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$course) {
    die("Course Not Found!");
}

// Update Course
if (isset($_POST['update'])) {

    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    $department_id = (int) $_POST['department_id'];
    $semester_id = (int) $_POST['semester_id'];

    if (
        empty($course_code) ||
        empty($course_name) ||
        $department_id <= 0 ||
        $semester_id <= 0
    ) {

        $error = "All fields are required.";

    } else {

        // Check Duplicate Course Code
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM courses
             WHERE course_code = ? AND id != ?"
        );

        mysqli_stmt_bind_param(
            $check,
            "si",
            $course_code,
            $id
        );

        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "Course code already exists.";

        } else {

            $update_stmt = mysqli_prepare(
                $conn,
                "UPDATE courses
                 SET course_code = ?,
                     course_name = ?,
                     department_id = ?,
                     semester_id = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update_stmt,
                "ssiii",
                $course_code,
                $course_name,
                $department_id,
                $semester_id,
                $id
            );

            if (mysqli_stmt_execute($update_stmt)) {

                $_SESSION['success'] = "Course updated successfully.";

                header("Location: courses.php");
                exit();

            } else {

                $error = "Failed to update course.";

            }

            mysqli_stmt_close($update_stmt);
        }

        mysqli_stmt_close($check);
    }
}

// Fetch Departments
$departments = mysqli_query(
    $conn,
    "SELECT * FROM departments ORDER BY department_name ASC"
);

// Fetch Semesters
$semesters = mysqli_query(
    $conn,
    "SELECT * FROM semesters ORDER BY id ASC"
);

include("../includes/header.php");

?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 p-0">
            <?php include("../includes/admin-sidebar.php"); ?>
        </div>

        <div class="col-md-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Edit Course</h2>

                <a href="courses.php" class="btn btn-secondary">
                    Back to Courses
                </a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Course Code</label>

                            <input type="text"
                                   name="course_code"
                                   class="form-control"
                                   value="<?= htmlspecialchars($_POST['course_code'] ?? $course['course_code']) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Course Name</label>

                            <input type="text"
                                   name="course_name"
                                   class="form-control"
                                   value="<?= htmlspecialchars($_POST['course_name'] ?? $course['course_name']) ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Department</label>

                            <select name="department_id" class="form-select" required>
                                <option value="">Select Department</option>

                                <?php while ($department = mysqli_fetch_assoc($departments)): ?>

                                    <?php
                                    $selected_department =
                                        $_POST['department_id'] ?? $course['department_id'];
                                    ?>

                                    <option value="<?= $department['id'] ?>"
                                        <?= ($selected_department == $department['id']) ? 'selected' : '' ?>>

                                        <?= htmlspecialchars($department['department_name']) ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Semester</label>

                            <select name="semester_id" class="form-select" required>
                                <option value="">Select Semester</option>

                                <?php while ($semester = mysqli_fetch_assoc($semesters)): ?>

                                    <?php
                                    $selected_semester =
                                        $_POST['semester_id'] ?? $course['semester_id'];
                                    ?>

                                    <option value="<?= $semester['id'] ?>"
                                        <?= ($selected_semester == $semester['id']) ? 'selected' : '' ?>>

                                        <?= htmlspecialchars($semester['semester_name']) ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>
                        </div>

                        <button type="submit"
                                name="update"
                                class="btn btn-primary">
                            Update Course
                        </button>

                        <a href="courses.php" class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
