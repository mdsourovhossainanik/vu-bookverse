<?php

include("../includes/student-auth.php");
include("../config/db.php");

$books = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total FROM books"
));

?>

<?php include("../includes/header.php"); ?>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 p-0">

<?php
include("../includes/student-sidebar.php");
?>

</div>

<div class="col-md-10 p-4">

<h2>
Welcome,
<?php echo $_SESSION['student_name']; ?>
</h2>

<div class="dashboard-box mt-4">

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

<?php include("../includes/footer.php"); ?>