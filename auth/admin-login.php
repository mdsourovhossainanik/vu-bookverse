
<?php

session_start();

include("../config/db.php");

$message = "";

if(isset($_POST['login']))
{
    $admin_id = $_POST['admin_id'];
    $password = $_POST['password'];

    // Secure Prepared Statement
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM admins WHERE admin_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $admin_id);

    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($query) > 0)
    {
        $admin = mysqli_fetch_assoc($query);

        if(password_verify($password, $admin['password']))
        {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];

            $_SESSION['admin_name'] = $admin['admin_name'];

            header("Location: ../admin/dashboard.php");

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

include("../includes/header.php");

?>


<style>

/* Login Background */
.login-page {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 15px;
    overflow: hidden;
}

/* Background Image */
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

    background: rgba(0, 0, 0, 0.40);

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

/* Heading */
.login-card h3 {
    font-weight: 700;
    margin-bottom: 25px;
    color: #212529;
}

/* Input */
.login-card .form-control {
    padding: 11px;
    border-radius: 7px;
}

/* Button */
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
                            Admin Login
                        </h3>

                        <p class="text-danger text-center">
                            <?php echo htmlspecialchars($message); ?>
                        </p>

                        <form method="POST">

                            Admin ID:

                            <input
                                type="text"
                                name="admin_id"
                                class="form-control mb-3"
                                placeholder="Admin ID"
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
                                class="btn btn-danger w-100"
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
