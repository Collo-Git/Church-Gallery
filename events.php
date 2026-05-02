<?php
include 'db.php';

// Fetch events + images
$query = "SELECT media.file_path, events.event_name, events.event_date
          FROM media
          JOIN events ON media.event_id = events.id
          WHERE media.category = 'event'
          ORDER BY events.event_date DESC";

$result = $conn->query($query);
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
    <h2 class="photography-title">View all current and upcoming events.</h2>
    <a href="logout.php" class="post">Post an Event</a>
  </div>

  <div class="events-container">

<?php while($row = $result->fetch_assoc()): ?>

  <div class="event-card">
    <img src="<?php echo $row['file_path']; ?>" alt="Event Image" class="event-image">

    <div class="event-info">
      <h3><?php echo $row['event_name']; ?></h3>
      <p><?php echo $row['event_date']; ?></p>
    </div>
  </div>

<?php endwhile; ?>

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