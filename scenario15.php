<?php
$page = isset($_GET['page']) ? $_GET['page'] : 0;
$limit = 5;

// WRONG: no validation
// user can enter huge page number

$page = max(0, intval($page));
if ($page > 1000) {
    die("Page number too large for performance reasons.");
}
$offset = $page * $limit;

$sql = "SELECT * FROM students LIMIT $offset, $limit";

/*
Someone could put a crazy high number in the URL like `?page=99999999` and it would totally freeze the database. I used `intval()` to make sure it's a number and added a check so the page can't be too high.
*/
?>