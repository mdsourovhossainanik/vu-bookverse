
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$error = "";

if (isset($_POST['save'])) {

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
            "SELECT id FROM courses WHERE course_code = ?"
        );

        mysqli_stmt_bind_param($check, "s", $course_code);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "Course code already exists.";

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO courses
                (course_code, course_name, department_id, semester_id)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssii",
                $course_code,
                $course_name,
                $department_id,
                $semester_id
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['success'] = "Course added successfully.";

                header("Location: courses.php");
                exit();

            } else {

                $error = "Failed to add course.";

            }

            mysqli_stmt_close($stmt);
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
                <h2>Add New Course</h2>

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
                                   placeholder="Example: CSE-1101"
                                   value="<?= htmlspecialchars($_POST['course_code'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Course Name</label>

                            <input type="text"
                                   name="course_name"
                                   class="form-control"
                                   placeholder="Enter course name"
                                   value="<?= htmlspecialchars($_POST['course_name'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Department</label>

                            <select name="department_id" class="form-select" required>
                                <option value="">Select Department</option>

                                <?php while ($department = mysqli_fetch_assoc($departments)): ?>
                                    <option value="<?= $department['id'] ?>"
                                        <?= (($_POST['department_id'] ?? '') == $department['id']) ? 'selected' : '' ?>>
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
                                    <option value="<?= $semester['id'] ?>"
                                        <?= (($_POST['semester_id'] ?? '') == $semester['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($semester['semester_name']) ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>
                        </div>

                        <button type="submit"
                                name="save"
                                class="btn btn-success">
                            Save Course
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
