<?php
session_start();
include "config.php";

$user=$_SESSION['user'];
$course=$_GET['id'];

mysqli_query($conn,"INSERT INTO enrollments(user_id,course_id)
VALUES('$user','$course')");

header("Location:view_courses.php");

?>