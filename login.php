<?php
session_start();

$media_password = "MediaTeam123";
$events_password = "Events123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];

    if ($password === $media_password) {
        $_SESSION['media_logged_in'] = true;
        header("Location: mediateam_upload.php");
        exit();
    }

    elseif ($password === $events_password) {
        $_SESSION['events_logged_in'] = true;
        header("Location: event_upload.php");
        exit();
    }

    else {
        echo "Invalid password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="loginstyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="navigation">
    <a href="index.php"><img class="logo" src="logo.png" alt="TCT Media Gallery"></a>
    <nav class="header-links">
      <a class="nav-link" href="photography.php">Photography</a>
      <a class="nav-link" href="events.php">Events</a>
    </nav>
  </header>

  <div class="login-container">
    <form method="POST">
      <h2>Media Team Login</h2>
      <input type="password" name="password" placeholder="Enter password" required><br>
      <button type="submit">Login</button>
    </form>
  </div>

<footer>
  <div class="info">
    <div>
      <h3>Feva Events and Graphics</h3>
      <ul>
        <li><i class="fa-solid fa-phone"></i>254713783167</li>
        <li><i class="fa-solid fa-location-dot"></i>Thika</li>
      </ul>
    </div>
    <div>
      <h3>ColorMantle Graphics</h3>
      <ul>
        <li><i class="fa-solid fa-phone"></i>254741510058</li>
        <li><i class="fa-solid fa-location-dot"></i>Ruiru</li>
      </ul>
    </div>
    <div>
      <h3>K-Lens Photography</h3>
      <ul>
        <li><i class="fa-solid fa-phone"></i>254792830414</li>
        <li><i class="fa-solid fa-location-dot"></i>Thika, Jomoko</li>
      </ul>
    </div>
    <div>
      <h3>Trinity Chapel Thika</h3>
      <ul>
        <li><i class="fa-solid fa-location-dot"></i>St. David's Jr, Section 9, Thika</li>
      </ul>
    </div>
  </div>
</footer>

</body>
</html>