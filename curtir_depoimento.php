<?php
$conn = new mysqli("localhost", "root", "", "flash_entrega");
if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "UPDATE contatos SET curtidas = curtidas + 1 WHERE id = $id";
    $conn->query($sql);
}

header("Location: index.php#depoimentos");
exit;
?>
