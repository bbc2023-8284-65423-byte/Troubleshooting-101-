<?php
$conn = mysqli_connect("localhost","root","","class_db");
$newEmail = isset($_POST['email']) ? $_POST['email'] : null;

// WRONG: NO WHERE CLAUSE!
// $sql = "UPDATE students SET email='$newEmail'";

if (empty($newEmail)) {
    die("Email must be provided.");
}
$sql = "UPDATE students SET email='$newEmail' WHERE student_id=1";
mysqli_query($conn,$sql);
?>
/*
OMG I almost updated every single student's email! I forgot to add a WHERE part to my SQL. I added `WHERE student_id=1` to only change the first student for now.
*/