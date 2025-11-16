<?php
require_once '../conexion/db.php';

// Obtener lista de materias
$stmt = $pdo->query("SELECT id, nombre FROM materias ORDER BY nombre");
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);

$usuarios = [];
$materia_id = $_POST['materia_id'] ?? '';

if ($materia_id) {
    $sql = "SELECT u.id, u.nombre, u.email, u.edad, m.nombre AS materia
            FROM usuarios u
            JOIN notas n ON u.id = n.usuario_id
            JOIN materias m ON n.materia_id = m.id
            WHERE m.id = :materia_id
            ORDER BY u.nombre ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':materia_id', $materia_id, PDO::PARAM_INT);
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte por Materia</title>
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="text-center text-success">Reporte de Usuarios por Materia</h1>
    <form method="POST" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-10">
            <label class="form-label">Seleccionar Materia</label>
            <select name="materia_id" class="form-select" required>
                <option value="">-- Selecciona --</option>
                <?php foreach ($materias as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $m['id'] == $materia_id ? 'selected' : '' ?>>
                        <?= $m['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Buscar</button>
        </div>
    </form>
    <a href="../index.html" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Volver al Inicio
    </a>

    <?php if (!empty($usuarios)): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Edad</th>
                            <th>Materia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= $u['nombre'] ?></td>
                                <td><?= $u['email'] ?></td>
                                <td><?= $u['edad'] ?></td>
                                <td><?= $u['materia'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="alert alert-warning">No se encontraron usuarios en esta materia.</div>
    <?php endif; ?>
</div>
</body>
</html>
