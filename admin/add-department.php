
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$message = "";
$error = "";

$department_name = "";


// Handle Form Submission
if (isset($_POST['save'])) {

    $department_name = trim($_POST['department_name'] ?? "");

    // Validation
    if ($department_name === "") {

        $error = "Department name is required.";

    } else {

        // Check Duplicate Department
        $check = $conn->prepare(
            "SELECT id FROM departments WHERE department_name = ?"
        );

        $check->bind_param("s", $department_name);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $error = "This department already exists.";

        } else {

            // Insert Department
            $stmt = $conn->prepare(
                "INSERT INTO departments (department_name) VALUES (?)"
            );

            $stmt->bind_param("s", $department_name);

            if ($stmt->execute()) {

                $_SESSION['success'] = "Department added successfully.";

                header("Location: departments.php");
                exit();

            } else {

                $error = "Failed to add department.";
            }

            $stmt->close();
        }

        $check->close();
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

                <h2>Add Department</h2>

                <a href="departments.php" class="btn btn-secondary">
                    Back to Departments
                </a>

            </div>


            <!-- Error Message -->

            <?php if ($error !== ""): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <!-- Add Department Form -->

            <div class="card shadow-sm">

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Department Name
                            </label>

                            <input
                                type="text"
                                name="department_name"
                                class="form-control"
                                placeholder="Enter Department Name"
                                value="<?= htmlspecialchars($department_name) ?>"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            name="save"
                            class="btn btn-success">

                            Save Department

                        </button>

                        <a href="departments.php" class="btn btn-light">
                            Cancel
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
