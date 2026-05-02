<?php
session_start();

// If not logged in, redirect to login page
if (!isset($_SESSION["events_logged_in"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <link rel="stylesheet" href="events.css">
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

  <div class="events-hero">
    <h2>Post an Event</h2>
  </div>
  <form action="eventsupload_handler.php" method="POST" enctype="multipart/form-data" class="upload-section">
    <label for="input-file" id="drop-area">
      <p class="upload-tagline">Click to upload or drag and drop</p>
      <input type="file" name="file" accept="image/*" id="input-file" name="image">
    </label>
    <div class="event-tags">
      <label for="event_name">Event Name:</label>
      <input type="text" name="event_name" placeholder="Event Name" class="event-name" required>
      <label for="event_date">Event Date:</label>
      <input type="date" name="event_date" class="event-date" required>
    </div>
    <input type="submit" name="submit" value="Post Event" id="post-btn">
</form>

<?php if (isset($_GET['success'])): ?>
  <p class="success-message">Event posted successfully!</p>
<?php endif; ?>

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