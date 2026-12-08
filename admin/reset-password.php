
<?php

require_once("../includes/admin-auth.php");
require_once("../config/db.php");

$error = "";
$success = "";

// ======================================
// 1. GET LOGGED-IN ADMIN
// ======================================

$admin_name = $_SESSION['admin_name'] ?? '';

if (empty($admin_name)) {
    header("Location: ../auth/admin-login.php");
    exit();
}


// ======================================
// 2. PASSWORD UPDATE
// ======================================

if (isset($_POST['update_password'])) {

    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (
        empty($current_password) ||
        empty($new_password) ||
        empty($confirm_password)
    ) {

        $error = "All fields are required.";

    } elseif (strlen($new_password) < 8) {

        $error = "New password must be at least 8 characters.";

    } elseif ($new_password !== $confirm_password) {

        $error = "New password and confirm password do not match.";

    } else {

        // Fetch Admin Password

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, password FROM admins WHERE admin_name = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $admin_name);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($result);


        if (!$admin) {

            $error = "Admin account not found.";

        } elseif (!password_verify($current_password, $admin['password'])) {

            $error = "Current password is incorrect.";

        } else {

            // Hash New Password

            $hashed_password = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            // Update Password

            $update = mysqli_prepare(
                $conn,
                "UPDATE admins SET password = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "si",
                $hashed_password,
                $admin['id']
            );

            if (mysqli_stmt_execute($update)) {

                $_SESSION['success'] = "Password changed successfully.";

                header("Location: reset-password.php");
                exit();

            } else {

                $error = "Failed to update password.";

            }

        }

    }

}

include("../includes/header.php");

?>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->

        <div class="col-md-2 p-0">

            <?php
            include("../includes/admin-sidebar.php");
            ?>

        </div>


        <!-- Main Content -->

        <div class="col-md-10 p-4">

            <h3 class="mb-4">Reset Admin Password</h3>


            <!-- Success Message -->

            <?php if (isset($_SESSION['success'])) { ?>

                <div class="alert alert-success">

                    <?php

                    echo htmlspecialchars($_SESSION['success']);

                    unset($_SESSION['success']);

                    ?>

                </div>

            <?php } ?>


            <!-- Error Message -->

            <?php if (!empty($error)) { ?>

                <div class="alert alert-danger">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php } ?>


            <!-- Password Form -->

            <div class="card shadow-sm">

                <div class="card-body">

                    <form method="POST">

                        <!-- Current Password -->

                        <div class="mb-3">

                            <label class="form-label">
                                Current Password
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                placeholder="Enter current password"
                                required>

                        </div>


                        <!-- New Password -->

                        <div class="mb-3">

                            <label class="form-label">
                                New Password
                            </label>

                            <input
                                type="password"
                                name="new_password"
                                class="form-control"
                                placeholder="Enter new password"
                                minlength="8"
                                required>

                        </div>


                        <!-- Confirm Password -->

                        <div class="mb-3">

                            <label class="form-label">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Confirm new password"
                                minlength="8"
                                required>

                        </div>


                        <!-- Buttons -->

                        <button
                            type="submit"
                            name="update_password"
                            class="btn btn-primary">

                            Update Password

                        </button>

                        <a
                            href="dashboard.php"
                            class="btn btn-secondary">

                            Back to Dashboard

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
