<?php
$conn = mysqli_connect("localhost","root","","class_db");

// WRONG: unsafe direct GET → vulnerable
// $sql = "DELETE FROM students WHERE id = " . $_GET['id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Error: No valid id provided.");
}
$id = intval($_GET['id']);
$sql = "DELETE FROM students WHERE student_id = $id";
mysqli_query($conn, $sql);

/*
I used intval() to make sure the id is a number.
Before, a hacker could type ?id=0 OR 1=1 in the URL and delete all the students! This stops that.
*/
?>