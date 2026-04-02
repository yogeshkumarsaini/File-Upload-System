<?php
$conn = new mysqli("localhost", "root", "", "file_upload");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>