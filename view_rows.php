<?php
require_once "config.php";

/* -------------------------
   Get file ID from query
------------------------- */
if (!isset($_GET['file_id']) || !is_numeric($_GET['file_id'])) {
    die("Invalid file ID.");
}

$fileId = (int)$_GET['file_id'];

/* -------------------------
   Fetch file info and pattern
------------------------- */
$stmt = $pdo->prepare("
    SELECT f.file_name, p.pattern_name
    FROM files f
    JOIN patterns p ON f.pattern_id = p.id
    WHERE f.id = ?
");
$stmt->execute([$fileId]);
$file = $stmt->fetch();

if (!$file) {
    die("File not found.");
}

/* -------------------------
   Fetch CSV rows
------------------------- */
$stmt = $pdo->prepare("
    SELECT row_data 
    FROM csv_rows 
    WHERE file_id = ? 
    ORDER BY id ASC
");
$stmt->execute([$fileId]);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CSV Rows - <?= htmlspecialchars($file['file_name']) ?></title>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 50px; }
.container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
h2 { color: #333; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
th { background: #007BFF; color: #fff; }
a.button { padding: 5px 10px; background: #007BFF; color: #fff; text-decoration: none; border-radius: 5px; }
a.button:hover { background: #0056b3; }
</style>
</head>
<body>
<div class="container">
<h2>CSV Rows for File: <?= htmlspecialchars($file['file_name']) ?></h2>
<p>Pattern: <?= htmlspecialchars($file['pattern_name']) ?></p>
<a class="button" href="view.php">Back to Files</a>

<?php if (count($rows) === 0): ?>
    <p>No rows found for this file.</p>
<?php else: ?>
    <table>
        <tr>
            <?php
            // Use the first row to determine the number of columns
            $firstRow = json_decode($rows[0]['row_data'], true);
            foreach ($firstRow as $idx => $col) {
                echo "<th>Column " . ($idx + 1) . "</th>";
            }
            ?>
        </tr>
        <?php foreach ($rows as $row): ?>
            <?php $data = json_decode($row['row_data'], true); ?>
            <tr>
                <?php foreach ($data as $cell): ?>
                    <td><?= htmlspecialchars($cell) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</div>
</body>
</html>