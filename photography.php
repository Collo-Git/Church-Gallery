<?php
include 'db.php';

// Get filter value
$event_filter = isset($_GET['event_id']) ? $_GET['event_id'] : '';

// Build the query with filter
$query = "SELECT media.file_path, events.event_name, media.upload_date, events.id as event_id
          FROM media
          JOIN events ON media.event_id = events.id
          WHERE media.category = 'photography'";

// Add filter if selected
if (!empty($event_filter)) {
    $query .= " AND media.event_id = " . intval($event_filter);
}

// Add ordering
$query .= " ORDER BY media.upload_date DESC";

// Execute the query
$result = $conn->query($query);

// Get events for filter dropdown
$events_list = $conn->query("SELECT id, event_name FROM events ORDER BY event_name ASC");

// Fetch all results into an array
$images = [];
while($row = $result->fetch_assoc()) {
    $images[] = $row;
}

// Group by event_name + upload_date
$grouped = [];
foreach($images as $row) {
    $key = $row['event_name'] . '|' . $row['upload_date'];
    if(!isset($grouped[$key])) {
        $grouped[$key] = [
            'event' => $row['event_name'],
            'date' => $row['upload_date'],
            'images' => []
        ];
    }
    $grouped[$key]['images'][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Media Photos</title>
    <link rel="stylesheet" href="photography.css">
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

<section class="photography-hero">
  <h2 class="photography-title">View photos taken by our media team.</h2>
    <form method="GET">
      <div class="filter-container">
          <div class="filter-section">
              <label class="filter-label" for="eventFilter">Filter by Event</label>
              <select class="form-select" id="eventFilter" name="event_id" onchange="this.form.submit()">
                  <option value="">All Events</option>
                  <?php while($event = $events_list->fetch_assoc()): ?>
                      <option value="<?php echo $event['id']; ?>"
                          <?php echo ($event_filter == $event['id']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($event['event_name']); ?>
                      </option>
                  <?php endwhile; ?>
              </select>
              
              <?php if(!empty($event_filter)): ?>
                  <a href="?" class="clear-filter">Clear Filter</a>
              <?php endif; ?>
          </div>
      </div>
  </form>
</section>

<div class="gallery">
    <?php if(empty($grouped)): ?>
        <p style="color: white; text-align: center;">No photos found.</p>
    <?php else: ?>
        <?php foreach($grouped as $group): ?>
            
            <!-- Each group is in its own row -->
            <div class="photo-group">
                <!-- Group Title -->
                <div class="group-header">
                    <h2 class="group-title">
                        <?php echo htmlspecialchars($group['event']); ?>
                    </h2>
                    <p class="group-date">
                        <?php echo date('F j, Y', strtotime($group['date'])); ?>
                    </p>
                </div>

                <!-- Images for this group (all in one row/grid) -->
                <div class="image-group">
                    <?php foreach($group['images'] as $row): ?>
                        <div class="photo-card">
                            <img src="<?php echo htmlspecialchars($row['file_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['event_name']); ?>" 
                                 class="media-photo">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php endforeach; ?>
    <?php endif; ?>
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

<script>
// Add scroll buttons to each image group
document.querySelectorAll('.image-group').forEach(group => {
    // Create wrapper for positioning
    const wrapper = group.parentElement;
    const header = wrapper.querySelector('.group-header');
    
    // Create buttons
    const scrollLeft = document.createElement('button');
    const scrollRight = document.createElement('button');
    scrollLeft.innerHTML = '‹';
    scrollRight.innerHTML = '›';
    scrollLeft.className = 'scroll-btn scroll-left';
    scrollRight.className = 'scroll-btn scroll-right';
    
    // Style buttons
    scrollLeft.style.cssText = `
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.7);
        color: white;
        border: none;
        font-size: 40px;
        padding: 20px 10px;
        cursor: pointer;
        z-index: 10;
        border-radius: 0 5px 5px 0;
        transition: all 0.3s ease;
    `;
    
    scrollRight.style.cssText = `
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.7);
        color: white;
        border: none;
        font-size: 40px;
        padding: 20px 10px;
        cursor: pointer;
        z-index: 10;
        border-radius: 5px 0 0 5px;
        transition: all 0.3s ease;
    `;
    
    // Add hover effects
    scrollLeft.onmouseenter = () => scrollLeft.style.background = 'rgba(0,0,0,0.9)';
    scrollLeft.onmouseleave = () => scrollLeft.style.background = 'rgba(0,0,0,0.7)';
    scrollRight.onmouseenter = () => scrollRight.style.background = 'rgba(0,0,0,0.9)';
    scrollRight.onmouseleave = () => scrollRight.style.background = 'rgba(0,0,0,0.7)';
    
    // Scroll functionality
    scrollLeft.onclick = () => group.scrollBy({ left: -300, behavior: 'smooth' });
    scrollRight.onclick = () => group.scrollBy({ left: 300, behavior: 'smooth' });
    
    // Position wrapper relative for buttons
    wrapper.style.position = 'relative';
    wrapper.appendChild(scrollLeft);
    wrapper.appendChild(scrollRight);
    
    // Hide buttons initially
    scrollLeft.style.opacity = '0';
    scrollRight.style.opacity = '0';
    
    // Show buttons on hover
    wrapper.onmouseenter = () => {
        scrollLeft.style.opacity = '1';
        scrollRight.style.opacity = '1';
    };
    wrapper.onmouseleave = () => {
        scrollLeft.style.opacity = '0';
        scrollRight.style.opacity = '0';
    };
});
</script>

</body>
</html>