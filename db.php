<?php
// Registered Email: ankitkumarbgp5529

include "db.php";

$result = mysqli_query($conn,"SELECT * FROM enquiries ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

<style>

table{
width:95%;
margin:30px auto;
border-collapse:collapse;
background:white;
}

table th,table td{
border:1px solid #ccc;
padding:10px;
text-align:center;
}

th{
background:#0d6efd;
color:white;
}

</style>

</head>

<body>

<header>

<h1>Student Enquiry Dashboard</h1>

<nav>

<a href="index.php">Home</a>

<a href="enquiry.php">Add Enquiry</a>

</nav>

</header>

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Course</th>

<th>Message</th>

<th>Date</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['course']; ?></td>

<td><?php echo $row['message']; ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php
}
?>

</table>

</body>

</html>