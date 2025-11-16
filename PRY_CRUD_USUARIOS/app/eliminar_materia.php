<?php
require_once '../conexion/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar_materias.php?msg=ID no válido");
    exit;
}

$sql = "DELETE FROM materias WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: listar_materias.php?msg=Materia eliminada correctamente");
exit;
