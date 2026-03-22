<?php
require_once "config.php";

/* -------------------------
   Only allow POST requests
------------------------- */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

/* -------------------------
   Check if file was uploaded
------------------------- */
if (!isset($_FILES["csvf"])) {
    die("No file uploaded.");
}

$file = $_FILES["csvf"];

/* -------------------------
   Check upload errors
------------------------- */
if ($file["error"] !== UPLOAD_ERR_OK) {
    die("Upload error code: " . $file["error"]);
}

/* -------------------------
   File details
------------------------- */
$filename    = $file["name"];
$fileTmpPath = $file["tmp_name"];
$fileSize    = $file["size"];
$extension   = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

/* -------------------------
   Validate extension
------------------------- */
if ($extension !== "csv") {
    die("Only CSV files are allowed.");
}

/* -------------------------
   Validate file size (5MB max)
------------------------- */
if ($fileSize > 5 * 1024 * 1024) {
    die("File too large! Maximum allowed size is 5MB.");
}

/* -------------------------
   Create upload directory if not exists
------------------------- */
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

/* -------------------------
   Generate unique, safe filename
------------------------- */
$cleanName = preg_replace("/[^a-zA-Z0-9\-_\.]/", "", pathinfo($filename, PATHINFO_FILENAME));
$newFileName = time() . "_" . $cleanName . ".csv";
$destination = $uploadDir . $newFileName;

/* -------------------------
   Move uploaded file
------------------------- */
if (!move_uploaded_file($fileTmpPath, $destination)) {
    die("Failed to save uploaded file.");
}

/* -------------------------
   Redirect to patternmatch.php
------------------------- */
header("Location: patternmatch.php?file=" . urlencode($newFileName));
exit;
?>