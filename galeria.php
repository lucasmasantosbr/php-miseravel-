<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<h2>Galeria</h2>

<?php
$stmt = $pdo->query("SELECT foto_path FROM sobre WHERE foto_path IS NOT NULL");
while ($row = $stmt->fetch()) {
    echo "<img src='uploads/{$row['foto_path']}' width='100' style='margin:5px;'>";
}
?>

<?php include 'footer.php'; ?>