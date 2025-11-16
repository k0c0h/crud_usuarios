<?php
require_once '../conexion/db.php';

// Obtener el ID de la materia
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar_materias.php?msg=ID no válido");
    exit;
}

// Consultar datos actuales
$sql = "SELECT * FROM materias WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$materia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$materia) {
    header("Location: listar_materias.php?msg=Materia no encontrada");
    exit;
}

// Si se envía el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'] ?? '';
    $nrc = $_POST['nrc'] ?? '';

    $update = "UPDATE materias SET nombre = :nombre, nrc = :nrc WHERE id = :id";
    $stmt = $pdo->prepare($update);
    $stmt->execute([
        ':nombre' => $nombre,
        ':nrc' => $nrc,
        ':id' => $id
    ]);

    header("Location: listar_materias.php?msg=Materia actualizada correctamente");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Materia</title>
<link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-3">Editar Materia</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nombre de la Materia</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($materia['nombre']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">NRC</label>
                <input type="text" name="nrc" class="form-control" value="<?= htmlspecialchars($materia['nrc']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="listar_materias.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

</body>
</html>
