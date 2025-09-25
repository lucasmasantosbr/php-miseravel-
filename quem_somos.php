<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<h2>Quem somos(CRUD)</h2>

<form method="post" enctype="multipart/form-data">
  <input type="text" name="titulo" placeholder="Título"><br>
  <textarea name="descricao" placeholder="Descrição"></textarea><br>
  <input type="file" name="foto"><br>
  <button type="submit" name="salvar">Salvar</button>
</form>

<?php
if (isset($_POST['salvar'])) {
    $titulo = $_POST['titulo'];
    $desc   = $_POST['descricao'];

    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }

    $sql = "INSERT INTO sobre (titulo, descricao, foto_path) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $desc, $foto]);

    echo "<p>Registro inserido!</p>";
}
$stmt = $pdo->query("SELECT * FROM sobre ORDER BY created_at DESC");
while ($row = $stmt->fetch()) {
    echo "<div style='border:1px solid #000; margin:10px; padding:10px;'>";
    echo "<h3>{$row['titulo']}</h3>";
    echo "<p>{$row['descricao']}</p>";
    if ($row['foto_path']) {
        echo "<img src='uploads/{$row['foto_path']}' width='100'><br>";
    }
    echo "<a href='sobre.php?del={$row['id']}'>Excluir</a>";
    echo "</div>";
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $pdo->prepare("DELETE FROM sobre WHERE id=?")->execute([$id]);
    header("Location: sobre.php");
}
?>

<?php include 'footer.php'; ?>