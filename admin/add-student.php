<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$message="";

if(isset($_POST['save']))
{
    $student_id=$_POST['student_id'];

    $student_name=$_POST['student_name'];

    $password=password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
    );

    $department=$_POST['department'];

    $semester=$_POST['semester'];

    $status=$_POST['status'];

    mysqli_query(
    $conn,

    "INSERT INTO students(

    student_id,
    student_name,
    password,
    department_id,
    semester_id,
    status

    )

    VALUES(

    '$student_id',
    '$student_name',
    '$password',
    '$department',
    '$semester',
    '$status'

    )"
    );

    $message="Student Added Successfully";
}

$departments=mysqli_query(
$conn,
"SELECT * FROM departments"
);

$semesters=mysqli_query(
$conn,
"SELECT * FROM semesters"
);

include("../includes/header.php");
?>

<div class="container mt-5">

<h2>Add Student</h2>

<p class="text-success">
<?php echo $message; ?>
</p>

<form method="POST">

<input
type="text"
name="student_id"
class="form-control mb-3"
placeholder="Student ID"
required>

<input
type="text"
name="student_name"
class="form-control mb-3"
placeholder="Student Name"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<select
name="department"
class="form-control mb-3">

<?php

while($d=mysqli_fetch_assoc($departments))
{
?>

<option value="<?php echo $d['id']; ?>">

<?php echo $d['department_name']; ?>

</option>

<?php
}
?>

</select>

<select
name="semester"
class="form-control mb-3">

<?php

while($s=mysqli_fetch_assoc($semesters))
{
?>

<option value="<?php echo $s['id']; ?>">

<?php echo $s['semester_name']; ?>

</option>

<?php
}
?>

</select>

<select
name="status"
class="form-control mb-3">

<option value="Active">
Active
</option>

<option value="Inactive">
Inactive
</option>

</select>

<button
type="submit"
name="save"
class="btn btn-success">

Save Student

</button>

</form>

</div>

<?php include("../includes/footer.php"); ?>