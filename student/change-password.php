
<?php

include("../includes/student-auth.php");
include("../config/db.php");

$message = "";
$message_type = "danger";

// Session থেকে numeric students.id নেওয়া
$student_db_id = (int) $_SESSION['student_id'];

if (isset($_POST['change_password'])) {

    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Student খুঁজে বের করা
    $query = mysqli_prepare(
        $conn,
        "SELECT id, password FROM students WHERE id = ?"
    );

    if (!$query) {
        die("Query Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($query, "i", $student_db_id);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $student = mysqli_fetch_assoc($result);

    if (!$student) {

        $message = "Student account not found. Please login again.";

    } elseif (!password_verify($current_password, $student['password'])) {

        $message = "Current password is incorrect.";

    } elseif (strlen($new_password) < 8) {

        $message = "New password must be at least 8 characters.";

    } elseif ($new_password !== $confirm_password) {

        $message = "New password and confirm password do not match.";

    } else {

        // নতুন Password Hash
        $hashed_password = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        // Database Update
        $update = mysqli_prepare(
            $conn,
            "UPDATE students SET password = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "si",
            $hashed_password,
            $student_db_id
        );

        if (mysqli_stmt_execute($update)) {

            $message = "Password changed successfully!";
            $message_type = "success";

        } else {

            $message = "Password update failed: " . mysqli_stmt_error($update);
        }

        mysqli_stmt_close($update);
    }

    mysqli_stmt_close($query);
}

include("../includes/header.php");

?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <h2 class="mb-4">Change Password</h2>

            <?php if ($message != "") { ?>

                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php } ?>

            <div class="card shadow">

                <div class="card-body">

                    <form method="POST">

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

                        <button
                            type="submit"
                            name="change_password"
                            class="btn btn-primary">

                            Update Password

                        </button>

                        <a href="profile.php"
                           class="btn btn-secondary">

                            Back to Profile

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
