<?php
include "db.php";
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $course = $_POST['course'];

  mysqli_query($conn,
    "UPDATE students SET
     name='$name', email='$email', course='$course'
     WHERE id=$id");

  header("Location: index.php");
}
?>

<form method="POST">
  <input name="name" value="<?= $data['name'] ?>">
  <input name="email" value="<?= $data['email'] ?>">
  <input name="course" value="<?= $data['course'] ?>">
  <button name="update">Update</button>
</form>
