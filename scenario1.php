<?php
$conn = mysqli_connect("localhost", "root", "", "class_db");
// Wrong: Using $_POST instead of $_GET for URL parameter
// $id = $_POST['id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE student_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $r = mysqli_fetch_assoc($res);
    echo $r['first_name'];
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
/*
OMG, the old code was so busted. It was using $_POST for a URL thingy (?id=3), which is like, so wrong. You're supposed to use $_GET for that, duh! That's why it kept crashing with an "Undefined index" error. So I totally fixed it. I also added some security stuff like prepared statements to keep the hackers out. You know, basic stuff to keep it safe.
*/