<?php

session_start();

include("../config/db.php");

$message="";

if(isset($_POST['login']))
{
    $student_id=$_POST['student_id'];

    $password=$_POST['password'];

    $query=mysqli_query(
        $conn,
        "SELECT * FROM students
        WHERE student_id='$student_id'
        AND status='Active'"
    );

    if(mysqli_num_rows($query)>0)
    {
        $student=mysqli_fetch_assoc($query);

        if(password_verify(
            $password,
            $student['password']
        ))
        {
            session_regenerate_id(true);

            $_SESSION['student_id']
            = $student['id'];

            $_SESSION['student_name']
            = $student['student_name'];

            header(
                "Location: ../student/dashboard.php"
            );

            exit();
        }
        else
        {
            $message="Wrong Password";
        }
    }
    else
    {
        $message="Student Not Found";
    }
}

include("../includes/header.php");
?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h3 class="text-center">
Student Login
</h3>

<p class="text-danger">
<?php echo $message; ?>
</p>

<form method="POST">

Student ID:<input
type="text"
name="student_id"
class="form-control mb-3"
placeholder="Student ID"
required>

Password:<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>