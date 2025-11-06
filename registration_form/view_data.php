<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Registered Participants</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="registration-card">
    <h2>All Registered Participants</h2>
    <?php
    $file = 'registrations.html';
    if (file_exists($file)) {
        // Close the table properly for display
        echo file_get_contents($file) . "</table>";
    } else {
        echo "<p>No registrations yet!</p>";
    }
    ?>
    <form action="index.html" method="GET">
      <button type="submit" class="back-btn">Back to Form</button>
    </form>
  </div>
</body>
</html>
