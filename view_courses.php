<?php
include "config.php";

$result=mysqli_query($conn,"SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>

<title>Courses</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Available Courses</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<p>

<?php echo $row['title']; ?>

<a href="enroll.php?id=<?php echo $row['id']; ?>">Enroll</a>

</p>

<?php } ?>

<a href="dashboard.php">Back</a>

</div>

</body>
</html>