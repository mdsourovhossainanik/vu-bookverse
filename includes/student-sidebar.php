
<?php

$current_page = basename($_SERVER['PHP_SELF']);

?>

<style>

/* Student Sidebar */
.student-sidebar {
    background: #212529;
    min-height: 100vh;
    padding: 20px 15px;
}

/* Sidebar Heading */
.student-sidebar h4 {
    color: #ffffff;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Divider */
.student-sidebar hr {
    border-color: #6c757d;
    margin-bottom: 20px;
}

/* Sidebar Links */
.student-sidebar a {
    display: block;
    color: #ced4da;
    text-decoration: none;
    padding: 11px 15px;
    margin-bottom: 5px;
    border-radius: 6px;
    
    font-size: 15px;
    transition: all 0.3s ease;
}

/* Hover Effect */
.student-sidebar a:hover {
    background: #343a40;
    color: #ffffff;
}

/* Active Menu */
.student-sidebar a.active {
    background: #0d6efd;
    color: #ffffff;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {

    .student-sidebar {
        min-height: auto;
    }

}

</style>


<div class="student-sidebar">

    <h4>
        Student Panel
    </h4>

    <hr>

    <a href="dashboard.php"
       class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
        Dashboard
    </a>

    <a href="books.php"
       class="<?= ($current_page == 'books.php') ? 'active' : '' ?>">
        Books
    </a>

    <a href="profile.php"
       class="<?= ($current_page == 'profile.php') ? 'active' : '' ?>">
        My Profile
    </a>

    <a href="change-password.php"
       class="<?= ($current_page == 'change-password.php') ? 'active' : '' ?>">
        Change Password
    </a>

    <a href="../auth/logout.php">
        Logout
    </a>

</div>
