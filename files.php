<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Uploaded Files</title>
</head>
<body>

<h2>Uploaded Files</h2>

<?php
$result = $conn->query("SELECT * FROM files ORDER BY id DESC");

while ($row = $result->fetch_assoc()) {
    $file = $row['filename'];

    echo "<div style='margin-bottom:10px;'>";

    if (preg_match('/(jpg|jpeg|png)$/', $file)) {
        echo "<img src='uploads/$file' width='100'><br>";
    }

    echo "<a href='uploads/$file' target='_blank'>$file</a>";

    echo "</div>";
}
?>

<br>
<a href="index.php">Upload More</a>

</body>
</html>