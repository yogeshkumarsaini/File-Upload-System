<?php
include "db.php";

if (isset($_POST['upload'])) {

    $file = $_FILES['file'];

    $filename = $file['name'];
    $tmp_name = $file['tmp_name'];
    $size = $file['size'];
    $error = $file['error'];

    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    // Validation
    if (!in_array($file_ext, $allowed)) {
        echo "Invalid file type!";
        exit;
    }

    if ($size > 2 * 1024 * 1024) {
        echo "File too large! Max 2MB";
        exit;
    }

    // Unique file name
    $new_name = uniqid("", true) . "." . $file_ext;

    $upload_path = "uploads/" . $new_name;

    if (move_uploaded_file($tmp_name, $upload_path)) {

        $stmt = $conn->prepare("INSERT INTO files (filename) VALUES (?)");
        $stmt->bind_param("s", $new_name);
        $stmt->execute();

        echo "File uploaded successfully!";
    } else {
        echo "Upload failed!";
    }
}
?>