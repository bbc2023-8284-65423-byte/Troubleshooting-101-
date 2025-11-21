<?php
$conn = mysqli_connect("localhost","root","","class_db");
// Wrong: No validation for empty fields, can insert blank rows
// $first = $_POST['fname'];
// $last = $_POST['lname'];
// mysqli_query($conn, "INSERT INTO students (first_name, last_name) VALUES ('$first', '$last')");
// echo "Inserted!";
$first = trim($_POST['fname']);
$last = trim($_POST['lname']);
if (!empty($first) && !empty($last)) {
    $stmt = mysqli_prepare($conn, "INSERT INTO students (first_name, last_name) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $first, $last);
    mysqli_stmt_execute($stmt);
    echo "Inserted!";
    mysqli_stmt_close($stmt);
} else {
    echo "Please fill in all fields.";
}
mysqli_close($conn);
?>
/*
Uy mali yan kasi walang check kung empty ang fields, pwede mag-insert blank. Ginawa ko na validation with trim at prepared statements para clean at secure.
*/