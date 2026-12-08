<?php

session_start();

if(!isset($_SESSION['student_id']))
{
    header(
    "Location: ../auth/student-login.php"
    );

    exit();
}

?>