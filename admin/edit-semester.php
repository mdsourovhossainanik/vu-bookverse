
<?php

// Admin Authentication
include("../includes/admin-auth.php");

// Database Connection
include("../config/db.php");

$error = "";

// Get Semester ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid Semester ID!");
}

// Fetch Existing Semester
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM semesters WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$semester = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$semester) {
    die("Semester Not Found!");
}

// Update Semester
if (isset($_POST['update'])) {

    $semester_name = trim($_POST['semester_name']);

    if (empty($semester_name)) {

        $error = "Semester name is required.";

    } else {

        // Check Duplicate Semester
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM semesters
             WHERE semester_name = ? AND id != ?"
        );

        mysqli_stmt_bind_param(
            $check,
            "si",
            $semester_name,
            $id
        );

        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "This semester already exists.";

        } else {

            // Update Query
            $update_stmt = mysqli_prepare(
                $conn,
                "UPDATE semesters
                 SET semester_name = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update_stmt,
                "si",
                $semester_name,
                $id
            );

            if (mysqli_stmt_execute($update_stmt)) {

                $_SESSION['success'] = "Semester updated successfully.";

                header("Location: semesters.php");
                exit();

            } else {

                $error = "Failed to update semester.";

            }

            mysqli_stmt_close($update_stmt);
        }

        mysqli_stmt_close($check);
    }
}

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

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Edit Semester</h2>

                <a href="semesters.php" class="btn btn-secondary">
                    Back to Semesters
                </a>

            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <!-- Edit Semester Form -->
            <div class="card shadow-sm">

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Semester Name
                            </label>

                            <input
                                type="text"
                                name="semester_name"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $_POST['semester_name'] ?? $semester['semester_name']
                                ) ?>"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            name="update"
                            class="btn btn-primary"
                        >
                            Update Semester
                        </button>

                        <a href="semesters.php" class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
