<?php
if (!isset($_POST['age']) || $_POST['age'] === "" || !is_numeric($_POST['age'])) {
    die("Missing or invalid age.");
}
$age = $_POST['age'];

// WRONG: wrong variable name
// $sql = "SELECT * FROM students WHERE age = $aeg";

$sql = "SELECT * FROM students WHERE age = $age";
?>

/*
This took me forever to figure out! The code kept breaking because I had a typo and wrote `$aeg` instead of `$age`. I fixed the spelling.
*/
