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


<style>

/* Login Page Background */
.login-page {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 15px;
    overflow: hidden;
}

/* Background Image with Blur */
.login-page::before {
    content: "";
    position: absolute;
    inset: -10px;

    background-image: url("../assets/images/vu-bg.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    filter: blur(5px);
    transform: scale(1.03);

    z-index: 0;
}

/* Dark Overlay */
.login-page::after {
    content: "";
    position: absolute;
    inset: 0;
 

    z-index: 1;
}

/* Login Card */
.login-page .login-card {
    position: relative;
    z-index: 2;
    width: 100%;
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.20);
}

/* Card Body */
.login-card .card-body {
    padding: 30px;
}

/* Login Heading */
.login-card h3 {
    font-weight: 700;
    margin-bottom: 25px;
    color: #212529;
}

/* Input Fields */
.login-card .form-control {
    padding: 11px;
    border-radius: 7px;
}

/* Login Button */
.login-card .btn {
    padding: 11px;
    font-weight: 600;
    border-radius: 7px;
}

</style>


<div class="login-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-4">

                <div class="card login-card">

                    <div class="card-body">

                        <h3 class="text-center">
                            Student Login
                        </h3>

                        <p class="text-danger text-center">
                            <?php echo $message; ?>
                        </p>

                        <form method="POST">

                            Student ID:

                            <input
                                type="text"
                                name="student_id"
                                class="form-control mb-3"
                                placeholder="Student ID"
                                required
                            >

                            Password:

                            <input
                                type="password"
                                name="password"
                                class="form-control mb-3"
                                placeholder="Password"
                                required
                            >

                            <button
                                type="submit"
                                name="login"
                                class="btn btn-primary w-100"
                            >
                                Login
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<?php include("../includes/footer.php"); ?>