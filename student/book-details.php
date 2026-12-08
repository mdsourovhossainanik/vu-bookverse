<?php

include("../includes/student-auth.php");
include("../config/db.php");

$id = $_GET['id'];

$query = mysqli_query(

$conn,

"SELECT books.*,

courses.course_code,
courses.course_name,

departments.department_name,

semesters.semester_name,

categories.category_name

FROM books

LEFT JOIN courses
ON books.course_id = courses.id

LEFT JOIN departments
ON books.department_id = departments.id

LEFT JOIN semesters
ON books.semester_id = semesters.id

LEFT JOIN categories
ON books.category_id = categories.id

WHERE books.id='$id'"

);

$book = mysqli_fetch_assoc($query);

include("../includes/header.php");

?>

<div class="container mt-5">

<div class="row">

<div class="col-md-4">

<img

src="../<?php echo $book['image_path']; ?>"

class="img-fluid border"

alt="Book Cover">

</div>

<div class="col-md-8">

<h2>

<?php echo $book['title']; ?>

</h2>

<hr>

<p>
<strong>Author:</strong>
<?php echo $book['author']; ?>
</p>

<p>
<strong>ISBN:</strong>
<?php echo $book['isbn']; ?>
</p>

<p>
<strong>Publisher:</strong>
<?php echo $book['publisher']; ?>
</p>

<p>
<strong>Edition:</strong>
<?php echo $book['edition']; ?>
</p>

<p>
<strong>Publication Year:</strong>
<?php echo $book['publication_year']; ?>
</p>

<p>
<strong>Department:</strong>
<?php echo $book['department_name']; ?>
</p>

<p>
<strong>Semester:</strong>
<?php echo $book['semester_name']; ?>
</p>

<p>
<strong>Course Code:</strong>
<?php echo $book['course_code']; ?>
</p>

<p>
<strong>Course Name:</strong>
<?php echo $book['course_name']; ?>
</p>

<p>
<strong>Category:</strong>
<?php echo $book['category_name']; ?>
</p>

<p>
<strong>Description:</strong>
</p>

<p>
<?php echo $book['description']; ?>
</p>

<a
href="books.php"
class="btn btn-secondary">

Back

</a>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>