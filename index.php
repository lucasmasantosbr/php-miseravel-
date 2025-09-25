<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<h2>Home</h2>

<?php
$sql = "SELECT * FROM sobre ORDER BY created_at DESC LIMIT 1";
$stmt = $pdo->query($sql);
if ($row = $stmt->fetch()) {
    echo "<h3>{$row['titulo']}</h3>";
    echo "<p>{$row['descricao']}</p>";
    if ($row['foto_path']) {
        echo "<img src='uploads/{$row['foto_path']}' width='200'>";
    }
} else {
    echo "<p>Nenhum registro encontrado.</p>";
}
?>

<?php include 'footer.php'; ?>