<?php
// WRONG: expects POST but link sends GET
// $id = $_POST['id'];

if (!isset($_GET['id']) || $_GET['id'] === "" || !is_numeric($_GET['id'])) {
    die("Error: No valid id supplied in the URL.");
}
$id = $_GET['id'];
/*
The code was using $_POST and it wasn't working. I figured out that because the link puts the id in the URL, I have to use $_GET to read it.
*/
?>

<a href="view.php?id=3">View Student</a>