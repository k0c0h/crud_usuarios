<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../conexion/db.php';

$usuarios = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin = $_POST['fecha_fin'] ?? '';

    if ($fecha_inicio && $fecha_fin) {
        $sql = "SELECT id, nombre, email, edad , fecha_ingreso 
                FROM usuarios 
                WHERE fecha_ingreso BETWEEN :inicio AND :fin
                ORDER BY fecha_ingreso DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':inicio', $fecha_inicio);
        $stmt->bindParam(':fin', $fecha_fin);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte por Fecha de Ingreso</title>
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="text-center text-primary">Reporte de Usuarios por Fecha de Ingreso</h1>
    <form method="POST" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-5">
            <label class="form-label">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" required>
        </div>
        <div class="col-md-5">
            <label class="form-label">Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Buscar</button>
        </div>
    </form>
    <a href="../index.html" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Volver al Inicio
    </a>

    <?php if (!empty($usuarios)): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Edad</th>
                            <th>Fecha Ingreso</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= $u['nombre'] ?></td>
                                <td><?= $u['email'] ?></td>
                                <td><?= $u['edad'] ?></td>
                                <td><?= $u['fecha_ingreso'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="alert alert-warning">No se encontraron usuarios en ese rango de fechas.</div>
    <?php endif; ?>
</div>
</body>
</html>
