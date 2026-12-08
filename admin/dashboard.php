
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
