<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 🔹 Check if file exists
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
        die("Error uploading file.");
    }

    $file_name = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    // 🔹 Validate file type (images only)
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

    if (!in_array($_FILES['file']['type'], $allowed_types)) {
        die("Only JPG and PNG images are allowed.");
    }

    // 🔹 Create unique file name (VERY IMPORTANT)
    $new_name = time() . "_" . $file_name;

    $upload_dir = "uploads/";
    $file_path = $upload_dir . $new_name;

    // 🔹 Move file
    if (!move_uploaded_file($tmp, $file_path)) {
        die("Failed to move uploaded file.");
    }

    // 🔹 Get form data
    $event_id = $_POST['event_id'];
    $upload_date = $_POST['upload_date'];

    $category = "photography"; // since this is media team upload

    // 🔹 Insert into DB
    $stmt = $conn->prepare("INSERT INTO media 
        (file_name, file_path, category, event_id, upload_date)
        VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssis", $file_name, $file_path, $category, $event_id, $upload_date);

    if ($stmt->execute()) {
        echo "Upload successful!";
    } else {
        echo "Database error.";
    }

}
?>