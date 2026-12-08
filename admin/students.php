<?php

include("../includes/admin-auth.php");
include("../config/db.php");

$result = mysqli_query(
$conn,
"SELECT students.*,
departments.department_name,
semesters.semester_name

FROM students

LEFT JOIN departments
ON students.department_id = departments.id

LEFT JOIN semesters
ON students.semester_id = semesters.id

ORDER BY students.id DESC"
);

include("../includes/header.php");
?>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 p-0">
<?php include("../includes/admin-sidebar.php"); ?>
</div>

<div class="col-md-10 p-4">

<h2>Students</h2>

<a href="add-student.php"
class="btn btn-success mb-3">
Add Student
</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Student ID</th>
<th>Name</th>
<th>Department</th>
<th>Semester</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['department_name']; ?></td>

<td><?php echo $row['semester_name']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="edit-student.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">
Edit
</a>

<form action="delete-student.php"
      method="POST"
      style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this student?');">

    <input type="hidden"
           name="id"
           value="<?php echo $row['id']; ?>">

    <button type="submit"
            class="btn btn-danger btn-sm">
        Delete
    </button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>