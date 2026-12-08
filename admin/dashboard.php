
<?php

include("../includes/admin-auth.php");
include("../config/db.php");

// ======================================
// 1. FETCH TOTAL STUDENTS
// ======================================

$students = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM students"
    )
);

// ======================================
// 2. FETCH TOTAL BOOKS
// ======================================

$books = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM books"
    )
);

// ======================================
// 3. FETCH TOTAL DEPARTMENTS
// ======================================

$departments = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM departments"
    )
);

// ======================================
// 4. FETCH TOTAL COURSES
// ======================================

$courses = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM courses"
    )
);

// ======================================
// 5. FETCH TOTAL SEMESTERS
// ======================================

$semesters = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM semesters"
    )
);

// ======================================
// 6. FETCH TOTAL CATEGORIES
// ======================================

$categories = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM categories"
    )
);

?>

<?php include("../includes/header.php"); ?>

<style>

/* Dashboard Main Area */
.dashboard-content {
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

/* Dashboard Statistics Card */
.dashboard-box {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e9edf3;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    min-height: 140px;
}

/* Hover Effect */
.dashboard-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.09);
}

/* Top Color Line */
.dashboard-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
}

/* Card Colors */
.dashboard-box.students::before {
    background: #0d6efd;
}

.dashboard-box.books::before {
    background: #198754;
}

.dashboard-box.departments::before {
    background: #6f42c1;
}

.dashboard-box.courses::before {
    background: #fd7e14;
}

.dashboard-box.semesters::before {
    background: #0dcaf0;
}

.dashboard-box.categories::before {
    background: #dc3545;
}

/* Card Number */
.dashboard-box h3 {
    font-size: 34px;
    font-weight: 700;
    color: #212529;
    margin-bottom: 12px;
}

/* Card Title */
.dashboard-box p {
    font-size: 15px;
    color: #6c757d;
    margin: 0;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 768px) {

    .dashboard-content {
        padding: 20px !important;
    }

    .dashboard-header h2 {
        font-size: 24px;
    }

    .dashboard-box {
        padding: 20px;
    }

}

</style>

<div class="container-fluid">

    <div class="row">

        <!-- Sidebar -->

        <div class="col-md-2 p-0">

            <?php
            include("../includes/admin-sidebar.php");
            ?>

        </div>


        <!-- Main Content -->

        <div class="col-md-10 p-4">

            <h2>
                Welcome,
                <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
            </h2>

            <p class="text-muted">
                Admin Dashboard Overview
            </p>


            <!-- Dashboard Statistics -->

            <div class="row mt-4">

                <!-- Students -->

                <div class="col-md-3 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $students['total']; ?>
                        </h3>

                        <p>Students</p>

                    </div>

                </div>


                <!-- Books -->

                <div class="col-md-3 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $books['total']; ?>
                        </h3>

                        <p>Books</p>

                    </div>

                </div>


                <!-- Departments -->

                <div class="col-md-3 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $departments['total']; ?>
                        </h3>

                        <p>Departments</p>

                    </div>

                </div>


                <!-- Courses -->

                <div class="col-md-3 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $courses['total']; ?>
                        </h3>

                        <p>Courses</p>

                    </div>

                </div>


                <!-- Semesters -->

                <div class="col-md-3 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $semesters['total']; ?>
                        </h3>

                        <p>Semesters</p>

                    </div>

                </div>


                <!-- Categories -->

                <div class="col-md-3 mb-4">

                    <div class="dashboard-box">

                        <h3>
                            <?php echo $categories['total']; ?>
                        </h3>

                        <p>Categories</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
