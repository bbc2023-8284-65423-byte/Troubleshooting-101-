<?php
$conn = mysqli_connect("localhost","root","","class_db");

$res = mysqli_query($conn,"SELECT * FROM students");

// WRONG: fetch only one row
// $row = mysqli_fetch_assoc($res);
// echo $row['email'];

if (!$res) {
    die("SQL Error: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($res)) {
    echo $row['email'] . "<br>";
}

/*
It was only showing the first email. `mysqli_fetch_assoc` only gets one row, so I had to put it in a `while` loop to get all the emails from the database.
*/
?>