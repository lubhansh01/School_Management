<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Management</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Student Management System</h1>
</header>

<main class="container">

<!-- FORM -->
<form method="POST">
  <input type="text" name="name" placeholder="Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="text" name="course" placeholder="Course" required>
  <button type="submit" name="add">Add Student</button>
</form>

<?php
if (isset($_POST['add'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];

  $sql = "INSERT INTO students(name,email,course)
          VALUES ('$name','$email','$course')";
  mysqli_query($conn, $sql);
}
?>

<!-- TABLE -->
<table>
  <tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
  </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
  echo "<tr>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['course']}</td>
    <td>
      <a href='edit.php?id={$row['id']}'>Edit</a> |
      <a href='delete.php?id={$row['id']}'>Delete</a>
    </td>
  </tr>";
}
?>
</table>

</main>

<script src="script.js"></script>
</body>
</html>
