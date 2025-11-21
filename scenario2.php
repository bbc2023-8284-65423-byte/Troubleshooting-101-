<?php
$conn = mysqli_connect("localhost","root","","class_db");
$fname = $_POST['fname'];
// Wrong: Missing quotes around $fname in SQL, treating it as column name
// $res = mysqli_query($conn, "SELECT * FROM students WHERE first_name = $fname");
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE first_name = ?");
mysqli_stmt_bind_param($stmt, "i", $fname);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
/*
spotted ko walang quotes sa $fname sa SQL, thats why column name instead of value. i used prepared statements so no error for "Unknown column"
*/