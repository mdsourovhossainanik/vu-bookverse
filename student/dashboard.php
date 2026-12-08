
<?php

include("../includes/student-auth.php");
include("../config/db.php");

// Fetch Total Books

$books = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM books"
    )
);

?>

<?php include("../includes/header.php"); ?>


<style>

/* Main Dashboard */
.student-dashboard {
    background: #f5f7fb;
    min-height: 100vh;
    padding: 35px !important;
}

/* Dashboard Header */
.dashboard-header {
    margin-bottom: 30px;
}

.dashboard-header h2 {
    font-size: 30px;
    font-weight: 700;
    color: #212529;
    margin-bottom: 8px;
}

.dashboard-header p {
    color: #6c757d;
    font-size: 15px;
}

/* Statistics Card */
.dashboard-box {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e9edf3;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    min-height: 150px;
}

/* Top Accent */
.dashboard-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #0d6efd;
}

/* Hover */
.dashboard-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.09);
}

/* Number */
.dashboard-box h3 {
    font-size: 36px;
    font-weight: 700;
    color: #0d6efd;
    margin-bottom: 12px;
}

/* Card Text */
.dashboard-box p {
    font-size: 16px;
    color: #6c757d;
    font-weight: 500;
    margin: 0;
}

/* Responsive */
@media (max-width: 768px) {

    .student-dashboard {
        padding: 20px !important;
    }

    .dashboard-header h2 {
        font-size: 24px;
    }

}

</style>


<div class="container-fluid">

    <div class="row">

        <!-- Student Sidebar -->

        <div class="col-md-2 p-0">

            <?php include("../includes/student-sidebar.php"); ?>

        </div>


        <!-- Main Content -->

        <div class="col-md-10 student-dashboard">

            <!-- Welcome Header -->

            <div class="dashboard-header">

                <h2>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION['student_name']); ?>
                </h2>

                <p>
                    Welcome to your BookVerse Student Dashboard.
                </p>

            </div>


            <!-- Dashboard Statistics -->

            <div class="row mt-4">

                <div class="col-md-4 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $books['total']; ?>
                        </h3>

                        <p>
                            Total Books Available
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<?php include("../includes/footer.php"); ?>
