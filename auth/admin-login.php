<?php

session_start();

include("../config/db.php");

$message = "";

if(isset($_POST['login']))
{
    $admin_id = $_POST['admin_id'];

    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM admins
         WHERE admin_id='$admin_id'"
    );

    if(mysqli_num_rows($query) > 0)
    {
        $admin = mysqli_fetch_assoc($query);

        if(
            password_verify(
                $password,
                $admin['password']
            )
        )
        {
            session_regenerate_id(true);

            $_SESSION['admin_id']
            = $admin['id'];

            $_SESSION['admin_name']
            = $admin['admin_name'];

            header(
                "Location: ../admin/dashboard.php"
            );

            exit();
        }
        else
        {
            $message = "Wrong Password";
        }
    }
    else
    {
        $message = "Admin Not Found";
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h3 class="text-center">
Admin Login
</h3>

<p class="text-danger">
<?php echo $message; ?>
</p>

<form method="POST">

Admin ID:<input
type="text"
name="admin_id"
class="form-control mb-3"
placeholder="Admin ID"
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
class="btn btn-danger w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>