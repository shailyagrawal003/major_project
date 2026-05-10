<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Mini YouTube</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Register Form</h2>

<form action="register_action.php" method="POST">
  
  <input type="text" name="name" placeholder="Enter Name" required><br><br>
  
  <input type="email" name="email" placeholder="Enter Email" required><br><br>

  <button type="submit">Register</button>

</form>

</body>
</html>