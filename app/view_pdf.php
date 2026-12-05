<?php
if (!isset($_GET['file'])) {
    die("Invalid file access!");
}

$file = $_GET['file'];
$file_path = "progress_card/" . $file;

if (!file_exists($file_path)) {
    die("File not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Preview</title>
</head>
<body>
    <iframe src="<?= $file_path ?>" width="100%" height="600px"></iframe>
    <br>
    <a href="<?= $file_path ?>" download class="btn btn-primary">Download PDF</a>
</body>
</html>
