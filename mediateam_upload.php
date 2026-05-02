<?php
session_start();

include 'db.php';

$events = $conn->query("SELECT id, event_name FROM events ORDER BY event_name ASC");

// If not logged in, redirect to login page
if (!isset($_SESSION["media_logged_in"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Media Team Upload</title>
    <link rel="stylesheet" href="mediaupload.css">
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

<form class="upload-hero" action="upload_handler.php" method="POST" enctype="multipart/form-data">
  <h2 class="upload-title">Upload our photos</h2>
    <label for="input-file" id="drop-area">
      <p class="upload-tagline">Click to upload or drag and drop</p>
      <input type="file" name="file" accept="image/*" required id="input-file"[>
    </label>
    <div id="upload-details">
      <label id="tag-label">Tag Event</label>
      <select name="event_id" required class="event-date">
        <option value="">Select Event</option>
          <?php while($event = $events->fetch_assoc()): ?>
        <option value="<?php echo $event['id']; ?>">
          <?php echo $event['event_name']; ?>
        </option>
        <?php endwhile; ?>
      </select>
      <label id="tag-label">Tag Date</label>
      <input type="date" name="upload_date" required class="event-date">
    </div>
    <input type="submit" name="submit" value="Upload" id="upload-btn">
</form>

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