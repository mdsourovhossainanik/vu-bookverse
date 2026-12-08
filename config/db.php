<?php

// $conn = mysqli_connect(
//     "sql203.infinityfree.com",
//     "if0_43516709",
//     "K5qIzo7vsg",
//     "if0_43516709_vu_bookberse"
// );
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "vu_bookverse"
);

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
} 

?>