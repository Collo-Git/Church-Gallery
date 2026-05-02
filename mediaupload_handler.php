<?php
include 'db.php';

if (isset($_POST['submit'])) {

    $event_id = $_POST['event_id'];
    $upload_date = $_POST['upload_date'];

    // File handling
    $file_name = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    $new_name = time() . "_" . $file_name;
    $file_path = "uploads/" . $new_name;

    move_uploaded_file($tmp, $file_path);

    $category = "photography";

    // Insert into media
    $stmt = $conn->prepare("INSERT INTO media 
        (file_name, file_path, category, event_id, upload_date)
        VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssis", $file_name, $file_path, $category, $event_id, $upload_date);
    $stmt->execute();

    header("Location: mediateam_upload.php?success=1");
    exit();
}
?>