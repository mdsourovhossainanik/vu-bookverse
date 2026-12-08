
<?php

// Admin Authentication
include("../includes/admin-auth.php");

// Database Connection
include("../config/db.php");

// Error Message
$error = "";

// Add Semester
if (isset($_POST['save'])) {

    $semester_name = trim($_POST['semester_name']);

    // Validation
    if (empty($semester_name)) {

        $error = "Semester name is required.";

    } else {

        // Check Duplicate Semester
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM semesters WHERE semester_name = ?"
        );

        mysqli_stmt_bind_param($check, "s", $semester_name);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "This semester already exists.";

        } else {

            // Insert Semester
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO semesters (semester_name) VALUES (?)"
            );

            mysqli_stmt_bind_param($stmt, "s", $semester_name);

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['success'] = "Semester added successfully.";

                header("Location: semesters.php");
                exit();

            } else {

                $error = "Failed to add semester.";

            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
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

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Add New Semester</h2>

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

            <!-- Add Semester Form -->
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
                                placeholder="Enter semester name"
                                value="<?= htmlspecialchars($_POST['semester_name'] ?? '') ?>"
                                required
                            >

                        </div>

                        <button type="submit"
                                name="save"
                                class="btn btn-success">
                            Save Semester
                        </button>

                        <a href="semesters.php"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
