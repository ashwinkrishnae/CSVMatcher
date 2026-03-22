<?php
require_once "config.php";

/* -------------------------
   Get Uploaded File
------------------------- */
if (!isset($_GET['file'])) {
    die("No file provided.");
}

$fileName = basename($_GET['file']);
$filePath = "uploads/" . $fileName;

if (!file_exists($filePath)) die("File not found.");

/* -------------------------
   Normalize Header
------------------------- */
function normalizeHeader($header) {
    // Trim spaces and convert to lowercase
    $header = trim($header);
    $header = preg_replace('/\s+/', ' ', $header); // replace multiple spaces with single
    return strtolower($header);
}

/* -------------------------
   Detect Pattern Based on Headers
------------------------- */
function detectHeaderPattern($filePath) {
    $handle = fopen($filePath, "r");
    if (!$handle) die("Cannot open file.");
    
    $headers = fgetcsv($handle);
    fclose($handle);

    if (empty($headers)) die("CSV has no header row.");

    // Normalize headers
    $normalized = array_map('normalizeHeader', $headers);

    $columnCount = count($normalized);
    $signature = implode("|", $normalized);

    return ["column_count" => $columnCount, "signature" => $signature];
}

/* -------------------------
   Generate Pattern
------------------------- */
$patternData = detectHeaderPattern($filePath);
$columnCount = $patternData["column_count"];
$signature   = $patternData["signature"];
$patternHash = md5($columnCount . "|" . $signature);

/* -------------------------
   Check Existing Pattern
------------------------- */
$stmt = $pdo->prepare("SELECT id, pattern_name FROM patterns WHERE pattern_hash = ?");
$stmt->execute([$patternHash]);
$pattern = $stmt->fetch();

if ($pattern) {
    // Existing pattern → insert file directly
    $patternId   = $pattern["id"];
    $patternName = $pattern["pattern_name"] ?? "Uncategorized";
    $status = "Mapped to Existing Pattern";

    // Insert file
    $stmt = $pdo->prepare("INSERT INTO files (file_name, pattern_id) VALUES (?, ?)");
    $stmt->execute([$fileName, $patternId]);
    $fileId = $pdo->lastInsertId();

    // Insert CSV rows
    $handle = fopen($filePath, "r");
    fgetcsv($handle); // skip header
    while (($row = fgetcsv($handle)) !== false) {
        if (empty($row)) continue;
        $stmt = $pdo->prepare("INSERT INTO csv_rows (file_id, row_data) VALUES (?, ?)");
        $stmt->execute([$fileId, json_encode($row)]);
    }
    fclose($handle);

    header("Location: view.php?status=" . urlencode($status));
    exit;
}

/* -------------------------
   New Pattern → Ask User for Name
------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pattern_name'])) {
    $patternName = trim($_POST['pattern_name']);
    if (empty($patternName)) $patternName = "Uncategorized";

    // Insert new pattern
    $stmt = $pdo->prepare("INSERT INTO patterns (column_count, signature, pattern_hash, pattern_name) VALUES (?, ?, ?, ?)");
    $stmt->execute([$columnCount, $signature, $patternHash, $patternName]);
    $patternId = $pdo->lastInsertId();

    // Insert file
    $stmt = $pdo->prepare("INSERT INTO files (file_name, pattern_id) VALUES (?, ?)");
    $stmt->execute([$fileName, $patternId]);
    $fileId = $pdo->lastInsertId();

    // Insert CSV rows
    $handle = fopen($filePath, "r");
    fgetcsv($handle); // skip header
    while (($row = fgetcsv($handle)) !== false) {
        if (empty($row)) continue;
        $stmt = $pdo->prepare("INSERT INTO csv_rows (file_id, row_data) VALUES (?, ?)");
        $stmt->execute([$fileId, json_encode($row)]);
    }
    fclose($handle);

    header("Location: view.php?status=" . urlencode("New Pattern Created: $patternName"));
    exit;
}

/* -------------------------
   Display form if new pattern detected
------------------------- */
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>New Pattern Detected</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 50px; text-align: center; }
.container { background: #fff; padding: 30px; display: inline-block; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
input[type=text] { padding: 10px; width: 300px; border-radius: 5px; border: 1px solid #ccc; }
button { padding: 10px 20px; border: none; background: #007BFF; color: #fff; border-radius: 5px; cursor: pointer; }
button:hover { background: #0056b3; }
</style>
</head>
<body>
<div class="container">
<h2>New Pattern Detected!</h2>
<p>Columns: <?= $columnCount ?> </p>
<form method="POST">
    <label>Enter Pattern Name:</label><br><br>
    <input type="text" name="pattern_name" placeholder="e.g., Animals, Products" required><br><br>
    <button type="submit">Save Pattern</button>
</form>
</div>
</body>
</html>