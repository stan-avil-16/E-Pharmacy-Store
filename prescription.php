<?php
session_start();

if (!isset($_SESSION['id'])) {
  header('Location: authenticate.php');
  
}

if (isset($_POST['submit'])) {
  $user_id = $_SESSION['id'];
  
  // Get the file name and path
  $prescription = $_FILES['prescription']['name'];
  $prescription_path = "uploads/" . $prescription;
  
  // Move the file to the uploads directory
  move_uploaded_file($_FILES['prescription']['tmp_name'], $prescription_path);
  
  // Insert the prescription into the database
  $sql = "INSERT INTO prescriptions (id, prescription_path, status) VALUES ('$user_id', '$prescription_path', 'Pending')";
  mysqli_query($conn, $sql);
  
  // Redirect to the homepage
  header('Location: index.php');
  exit();
}
?>
