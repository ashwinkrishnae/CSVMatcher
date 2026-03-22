<?php
require_once "config.php";

/* -------------------------
   Get status message
------------------------- */
$status = $_GET['status'] ?? '';

/* -------------------------
   Fetch files grouped by pattern
------------------------- */
$stmt = $pdo->query("
    SELECT f.id AS file_id, f.file_name, p.pattern_name
    FROM files f
    JOIN patterns p ON f.pattern_id = p.id
    ORDER BY p.pattern_name ASC, f.id DESC
");
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Group files by pattern */
$groupedFiles = [];
foreach ($files as $file) {
    $groupedFiles[$file['pattern_name']][] = $file;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Uploaded Files</title>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f4f4;
    padding: 40px;
}

/* Top Bar */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

h2 {
    color: #333;
    margin: 0;
}

p.status {
    color: green;
    font-weight: bold;
    margin-bottom: 20px;
}

/* Small Home Button */
.home-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: #007BFF;
    color: #fff;
    text-decoration: none;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
    transition: 0.2s ease;
}

.home-btn:hover {
    background: #0056b3;
    transform: translateY(-2px);
}

/* Cards Layout */
.container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    width: 320px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

.card h3 {
    margin-top: 0;
    color: #007BFF;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

/* File Item */
.file-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    gap: 10px;
}

.file-name {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* View Button */
a.button {
    flex-shrink: 0;
    padding: 6px 12px;
    background: #007BFF;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.85em;
    transition: background 0.2s ease;
}

a.button:hover {
    background: #0056b3;
}

/* Responsive */
@media (max-width: 680px) {
    .card {
        width: 100%;
    }
}
</style>
</head>

<body>

<div class="top-bar">
    <h2>Uploaded Files</h2>
    <a href="index.html" class="home-btn" title="Back to Home">
        🏠 Home
    </a>
</div>

<?php if ($status): ?>
    <p class="status"><?= htmlspecialchars($status) ?></p>
<?php endif; ?>

<div class="container">
    <?php if (empty($groupedFiles)): ?>
        <p>No files uploaded yet.</p>
    <?php else: ?>
        <?php foreach ($groupedFiles as $patternName => $files): ?>
            <div class="card">
                <h3><?= htmlspecialchars($patternName) ?></h3>

                <?php foreach ($files as $file): ?>
                    <div class="file-item">
                        <span class="file-name"
                              title="<?= htmlspecialchars($file['file_name']) ?>">
                              <?= htmlspecialchars($file['file_name']) ?>
                        </span>

                        <a class="button"
                           href="view_rows.php?file_id=<?= $file['file_id'] ?>">
                           View Rows
                        </a>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>