<?php
include "config.php";

$users=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$courses=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM courses"));
$enrollments=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM enrollments"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Analytics</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Analytics Dashboard</h2>

<p>Total Users: <?php echo $users; ?></p>

<p>Total Courses: <?php echo $courses; ?></p>

<p>Total Enrollments: <?php echo $enrollments; ?></p>

<a href="dashboard.php">Back</a>

</div>

</body>
</html>