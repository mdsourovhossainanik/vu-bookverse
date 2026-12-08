
<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<style>

/* Sidebar */
.admin-sidebar {
    background: #212529;
    min-height: 100vh;
    padding: 20px 15px;
}

/* Sidebar Title */
.admin-sidebar h4 {
    color: #ffffff;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Sidebar Divider */
.admin-sidebar hr {
    border-color: #6c757d;
    margin-bottom: 20px;
}

/* Sidebar Links */
.admin-sidebar a {
    display: block;
    color: #ced4da;
    text-decoration: none;
    padding: 11px 15px;
    margin-bottom: 5px;
    border-radius: 6px;
    font-size: 15px;
    transition: 0.3s;
}

/* Hover */
.admin-sidebar a:hover {
    background: #343a40;
    color: #ffffff;
}

/* Active Menu */
.admin-sidebar a.active {
    background: #0d6efd;
    color: #ffffff;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-sidebar {
        min-height: auto;
    }
}

</style>


<div class="admin-sidebar">

    <h4>
        Admin Panel
    </h4>

    <hr>

    <a href="dashboard.php"
       class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
        Dashboard
    </a>

    <a href="students.php"
       class="<?= ($current_page == 'students.php') ? 'active' : '' ?>">
        Students
    </a>

    <a href="books.php"
       class="<?= ($current_page == 'books.php') ? 'active' : '' ?>">
        Books
    </a>

    <a href="departments.php"
       class="<?= ($current_page == 'departments.php') ? 'active' : '' ?>">
        Departments
    </a>

    <a href="semesters.php"
       class="<?= ($current_page == 'semesters.php') ? 'active' : '' ?>">
        Semesters
    </a>

    <a href="courses.php"
       class="<?= ($current_page == 'courses.php') ? 'active' : '' ?>">
        Courses
    </a>

    <a href="categories.php"
       class="<?= ($current_page == 'categories.php') ? 'active' : '' ?>">
        Categories
    </a>

    <a href="reset-password.php"
       class="<?= ($current_page == 'reset-password.php') ? 'active' : '' ?>">
        Reset Password
    </a>

    <a href="../auth/logout.php">
        Logout
    </a>

</div>
