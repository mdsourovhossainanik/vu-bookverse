
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$message = "";
$error = "";

// Get Student ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid Student ID!");
}


// Fetch Student Information
$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Student Not Found!");
}

$student = $result->fetch_assoc();
$stmt->close();


// Update Student
if (isset($_POST['save'])) {

    $student_id = trim($_POST['student_id']);
    $student_name = trim($_POST['student_name']);
    $department = (int)$_POST['department'];
    $semester = (int)$_POST['semester'];
    $status = strtolower($_POST['status']);
    $password = $_POST['password'] ?? "";

    if (
        $student_id === "" ||
        $student_name === "" ||
        $department <= 0 ||
        $semester <= 0 ||
        !in_array($status, ['active', 'inactive'], true)
    ) {
        $error = "Please provide valid student information.";
    }

    // Check Duplicate Student ID
    if ($error === "") {

        $check = $conn->prepare(
            "SELECT id FROM students
             WHERE student_id = ? AND id != ?"
        );

        $check->bind_param("si", $student_id, $id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "This Student ID already exists.";
        }

        $check->close();
    }

    // Verify Department and Semester
    if ($error === "") {

        $check = $conn->prepare(
            "SELECT id FROM departments WHERE id = ?"
        );

        $check->bind_param("i", $department);
        $check->execute();

        if ($check->get_result()->num_rows === 0) {
            $error = "Invalid department selected.";
        }

        $check->close();
    }

    if ($error === "") {

        $check = $conn->prepare(
            "SELECT id FROM semesters WHERE id = ?"
        );

        $check->bind_param("i", $semester);
        $check->execute();

        if ($check->get_result()->num_rows === 0) {
            $error = "Invalid semester selected.";
        }

        $check->close();
    }


    // Update Student Information
    if ($error === "") {

        if ($password !== "") {

            if (strlen($password) < 8) {
                $error = "Password must be at least 8 characters.";
            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $update = $conn->prepare(
                    "UPDATE students SET
                    student_id = ?,
                    student_name = ?,
                    password = ?,
                    department_id = ?,
                    semester_id = ?,
                    status = ?
                    WHERE id = ?"
                );

                $update->bind_param(
                    "sssiisi",
                    $student_id,
                    $student_name,
                    $hashedPassword,
                    $department,
                    $semester,
                    $status,
                    $id
                );

            }

        } else {

            $update = $conn->prepare(
                "UPDATE students SET
                student_id = ?,
                student_name = ?,
                department_id = ?,
                semester_id = ?,
                status = ?
                WHERE id = ?"
            );

            $update->bind_param(
                "ssiisi",
                $student_id,
                $student_name,
                $department,
                $semester,
                $status,
                $id
            );
        }

        if ($error === "") {

            if ($update->execute()) {

                header("Location: students.php?updated=1");
                exit();

            } else {

                $error = "Failed to update student.";
            }

            $update->close();
        }
    }

    // Keep submitted values in the form
    $student['student_id'] = $student_id;
    $student['student_name'] = $student_name;
    $student['department_id'] = $department;
    $student['semester_id'] = $semester;
    $student['status'] = $status;
}


// Fetch Departments
$departments = mysqli_query(
    $conn,
    "SELECT * FROM departments"
);

// Fetch Semesters
$semesters = mysqli_query(
    $conn,
    "SELECT * FROM semesters"
);

include("../includes/header.php");

?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Edit Student</h2>

        <a href="students.php" class="btn btn-secondary">
            Back to Students
        </a>

    </div>


    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <form method="POST">

        <!-- Student ID -->

        <label class="form-label">Student ID</label>

        <input
            type="text"
            name="student_id"
            class="form-control mb-3"
            value="<?= htmlspecialchars($student['student_id']) ?>"
            required
        >


        <!-- Student Name -->

        <label class="form-label">Student Name</label>

        <input
            type="text"
            name="student_name"
            class="form-control mb-3"
            value="<?= htmlspecialchars($student['student_name']) ?>"
            required
        >


        <!-- Password -->

        <label class="form-label">
            New Password
            <small class="text-muted">(Leave blank to keep current password)</small>
        </label>

        <input
            type="password"
            name="password"
            class="form-control mb-3"
            minlength="8"
            placeholder="Enter new password if changing"
        >


        <!-- Department -->

        <label class="form-label">Department</label>

        <select
            name="department"
            class="form-control mb-3"
            required
        >

            <?php while ($d = mysqli_fetch_assoc($departments)): ?>

                <option
                    value="<?= $d['id'] ?>"
                    <?= $student['department_id'] == $d['id'] ? 'selected' : '' ?>
                >

                    <?= htmlspecialchars($d['department_name']) ?>

                </option>

            <?php endwhile; ?>

        </select>


        <!-- Semester -->

        <label class="form-label">Semester</label>

        <select
            name="semester"
            class="form-control mb-3"
            required
        >

            <?php while ($s = mysqli_fetch_assoc($semesters)): ?>

                <option
                    value="<?= $s['id'] ?>"
                    <?= $student['semester_id'] == $s['id'] ? 'selected' : '' ?>
                >

                    <?= htmlspecialchars($s['semester_name']) ?>

                </option>

            <?php endwhile; ?>

        </select>


        <!-- Status -->

        <label class="form-label">Status</label>

        <select
            name="status"
            class="form-control mb-3"
            required
        >

            <option
                value="active"
                <?= $student['status'] === 'active' ? 'selected' : '' ?>
            >
                Active
            </option>

            <option
                value="inactive"
                <?= $student['status'] === 'inactive' ? 'selected' : '' ?>
            >
                Inactive
            </option>

        </select>


        <button
            type="submit"
            name="save"
            class="btn btn-success"
        >
            Update Student
        </button>

        <a href="students.php" class="btn btn-light">
            Cancel
        </a>

    </form>

</div>

<?php include("../includes/footer.php"); ?>
