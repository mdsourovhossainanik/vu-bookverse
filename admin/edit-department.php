
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$error = "";

// Get Department ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid Department ID!");
}


// Fetch Department
$stmt = $conn->prepare(
    "SELECT * FROM departments WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Department Not Found!");
}

$department = $result->fetch_assoc();

$stmt->close();


// Update Department
if (isset($_POST['save'])) {

    $department_name = trim($_POST['department_name'] ?? "");

    if ($department_name === "") {

        $error = "Department name is required.";

    } else {

        // Check Duplicate Department
        $check = $conn->prepare(
            "SELECT id FROM departments
             WHERE department_name = ? AND id != ?"
        );

        $check->bind_param("si", $department_name, $id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "This department already exists.";

        }

        $check->close();
    }


    // Update Database
    if ($error === "") {

        $update = $conn->prepare(
            "UPDATE departments
             SET department_name = ?
             WHERE id = ?"
        );

        $update->bind_param("si", $department_name, $id);

        if ($update->execute()) {

            $_SESSION['success'] = "Department updated successfully.";

            header("Location: departments.php");
            exit();

        } else {

            $error = "Failed to update department.";
        }

        $update->close();
    }

    // Retain submitted value
    $department['department_name'] = $department_name;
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

                <h2>Edit Department</h2>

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


            <!-- Edit Form -->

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
                                value="<?= htmlspecialchars($department['department_name']) ?>"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            name="save"
                            class="btn btn-primary">

                            Update Department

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
