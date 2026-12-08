
<?php

include("../includes/student-auth.php");
include("../config/db.php");

$student_id = $_SESSION['student_id'];

$query = mysqli_prepare(
    $conn,
    "SELECT students.id,
            students.student_id,
            students.student_name,
            students.status,
            students.created_at,
            departments.department_name,
            semesters.semester_name
     FROM students
     LEFT JOIN departments
        ON students.department_id = departments.id
     LEFT JOIN semesters
        ON students.semester_id = semesters.id
     WHERE students.id = ?"
);

mysqli_stmt_bind_param($query, "i", $student_id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student profile not found.");
}

include("../includes/header.php");

?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Student Profile</h4>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th>Student ID</th>
                            <td>
                                <?php echo htmlspecialchars($student['student_id']); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Student Name</th>
                            <td>
                                <?php echo htmlspecialchars($student['student_name']); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Department</th>
                            <td>
                                <?php echo htmlspecialchars($student['department_name'] ?? 'Not Assigned'); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Semester</th>
                            <td>
                                <?php echo htmlspecialchars($student['semester_name'] ?? 'Not Assigned'); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                <?php echo htmlspecialchars($student['status']); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Registration Date</th>
                            <td>
                                <?php echo htmlspecialchars($student['created_at']); ?>
                            </td>
                        </tr>

                    </table>

                    <a href="change-password.php"
                       class="btn btn-warning">
                        Change Password
                    </a>

                    <a href="dashboard.php"
                       class="btn btn-secondary">
                        Back to Dashboard
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
