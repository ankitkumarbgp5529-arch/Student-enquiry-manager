<!-- Registered Email: ankitkumarbgp5529 -->

<!DOCTYPE html>
<html>
<head>
<title>Student Enquiry Form</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>

<h1>Student Enquiry Form</h1>

<nav>

<a href="index.php">Home</a>
<a href="dashboard.php">Dashboard</a>

</nav>

</header>

<div class="about">

<form action="save.php" method="POST">

<label>Name</label><br>
<input type="text" name="name" required><br><br>

<label>Email</label><br>
<input type="email" name="email" required><br><br>

<label>Phone</label><br>
<input type="text" name="phone" required><br><br>

<label>Course</label><br>

<select name="course">

<option>Computer Engineering</option>

<option>Mechanical Engineering</option>

<option>Electrical Engineering</option>

<option>Civil Engineering</option>

</select>

<br><br>

<label>Message</label><br>

<textarea name="message" rows="5"></textarea>

<br><br>

<input class="btn" type="submit" value="Submit">

</form>

</div>

</body>

</html>