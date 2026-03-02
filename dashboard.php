<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Course Portal</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Course Portal Dashboard</h2>

<a href="view_courses.php">View Courses</a>

<br><br>

<a href="analytics.php">Analytics</a>

<br><br>

<a href="logout.php">Logout</a>

</div>

</body>
</html>