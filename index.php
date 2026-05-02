<!DOCTYPE html>
<html>
<head>
    <title>TCT Media Gallery</title>
    <link rel="stylesheet" href="index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="navigation">
    <img class="logo" src="logo.png" alt="TCT Media Gallery">
    <nav class="header-links">
      <a class="nav-link" href="photography.php">Photography</a>
      <a class="nav-link" href="events.php">Events</a>
    </nav>
  </header>

<section class="hero">
  <h2>Trinity Chapel Thika Gallery</h2>
  <div class="tagline">
    <p>Welcome to our media gallery!<br>Explore our collection of photos from various events, and from your own lens.</p>
  </div>
  <div class="upload-section">
  <a href="logout.php" class="upload-button">Upload</a>
  </div>
</section>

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
  //loadmedia filters
async function loadMedia() {
    let event = document.getElementById('eventFilter').value;
    let date = document.getElementById('dateFilter').value;

    let url = `../api/media.php?event=${event}&date=${date}`;

    let res = await fetch(url);
    let data = await res.json();

    let gallery = document.getElementById('gallery');
    gallery.innerHTML = '';

    data.forEach(item => {
        let el = document.createElement('div');

        if (item.filetype === 'photo') {
            el.innerHTML = `<img src="${item.filepath}" width="200">`;
        } else {
            el.innerHTML = `<video width="200" controls src="${item.filepath}"></video>`;
        }

        el.innerHTML += `
            <p>${item.event_name}</p>
            <p>${item.upload_date}</p>
            <a href="../api/download.php?id=${item.id}">Download</a>
        `;

        gallery.appendChild(el);
    });
}

loadMedia();

//Load Events Dynamically

async function loadEvents() {
    let res = await fetch('../api/events.php');
    let events = await res.json();

    let dropdown = document.getElementById('eventFilter');

    events.forEach(event => {
        let option = document.createElement('option');
        option.value = event;
        option.textContent = event;
        dropdown.appendChild(option);
    });
}

//Reset Filters Function

function resetFilters() {
    document.getElementById('eventFilter').value = '';
    document.getElementById('dateFilter').value = '';
    loadMedia();
}

loadEvents();
loadMedia();

</script>

</body>
</html>