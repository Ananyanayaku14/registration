<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $age = htmlspecialchars($_POST['age']);
    $gender = htmlspecialchars($_POST['gender']);
    $event_type = htmlspecialchars($_POST['event_type']);
    $comments = htmlspecialchars($_POST['comments']);

    // File to store data
    $file = 'registrations.html';

    // Create table headers if file doesn’t exist
    if (!file_exists($file)) {
        $header = "<table border='1' cellpadding='8' cellspacing='0'>
                    <tr>
                      <th>Name</th><th>Email</th><th>Phone</th><th>Age</th>
                      <th>Gender</th><th>Event Type</th><th>Comments</th>
                    </tr>";
        file_put_contents($file, $header);
    }

    // Append new row
    $row = "<tr>
              <td>$name</td>
              <td>$email</td>
              <td>$phone</td>
              <td>$age</td>
              <td>$gender</td>
              <td>$event_type</td>
              <td>$comments</td>
            </tr>";

    file_put_contents($file, $row, FILE_APPEND);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Successful</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="registration-card">
    <h1>Registration Successful!</h1>
    <p>Thank you, <b><?php echo $name; ?></b>. Your details have been recorded successfully.</p>
    <form action="view_data.php" method="GET">
      <button type="submit" class="view-btn">View All Registrations</button>
    </form>
    <form action="index.html" method="GET">
      <button type="submit" class="back-btn">Register Another</button>
    </form>
  </div>
</body>
</html>
