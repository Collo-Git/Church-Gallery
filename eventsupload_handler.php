<?php
include 'db.php';

if (isset($_POST['submit'])) {

    // 🔹 Get form data
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];

    // 🔹 Handle file
    $file_name = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    $new_name = time() . "_" . $file_name;
    $file_path = "uploads/" . $new_name;

    move_uploaded_file($tmp, $file_path);

    // 🔹 STEP 1: Insert into events table
    $stmt = $conn->prepare("INSERT INTO events (event_name, event_date) VALUES (?, ?)");
    $stmt->bind_param("ss", $event_name, $event_date);
    $stmt->execute();

    $event_id = $stmt->insert_id; // 🔥 VERY IMPORTANT

    // 🔹 STEP 2: Insert into media table
    $category = "event";

    $stmt2 = $conn->prepare("INSERT INTO media 
        (file_name, file_path, category, event_id, upload_date)
        VALUES (?, ?, ?, ?, ?)");

    $stmt2->bind_param("sssis", $file_name, $file_path, $category, $event_id, $event_date);
    $stmt2->execute();

    // 🔹 Redirect after success
    header("Location: event_upload.php?success=1");
    exit();
}
?>