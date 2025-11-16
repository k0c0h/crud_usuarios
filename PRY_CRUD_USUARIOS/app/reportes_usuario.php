<?php
require_once '../conexion/db.php';

// Obtener lista de usuarios
$stmt = $pdo->query("SELECT id, nombre FROM usuarios ORDER BY nombre");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$reporte = [];
$usuario_info = [];
$usuario_id = $_POST['usuario_id'] ?? '';

if ($usuario_id) {
    // Consulta para obtener las materias y notas del usuario
    $sql = "SELECT m.nombre AS materia, n.n1, n.n2, n.n3, n.promedio
            FROM notas n
            JOIN materias m ON n.materia_id = m.id
            WHERE n.usuario_id = :usuario_id
            ORDER BY m.nombre ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
    $stmt->execute();
    $reporte = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Obtener datos del usuario
    $stmt = $pdo->prepare("SELECT nombre, email, edad, fecha_ingreso FROM usuarios WHERE id = :id");
    $stmt->bindParam(':id', $usuario_id, PDO::PARAM_INT);
    $stmt->execute();
    $usuario_info = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte por Usuario</title>
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .usuario-info {
            margin-bottom: 20px;
        }

        .materia-card {
            transition: transform 0.2s;
        }

        .materia-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .nota {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .materia-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .list-group-item {
            font-size: 0.95rem;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <h1 class="text-center text-primary mb-4">Reporte por Usuario</h1>

        <form method="POST" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
            <div class="col-md-10">
                <label class="form-label">Seleccionar Usuario</label>
                <select name="usuario_id" class="form-select" required>
                    <option value="">-- Selecciona --</option>
                    <?php foreach ($usuarios as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= $u['id'] == $usuario_id ? 'selected' : '' ?>>
                            <?= $u['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Buscar</button>
            </div>
        </form>

        <a href="../index.html" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>

        <?php if (!empty($reporte) && !empty($usuario_info)): ?>
            <div class="card usuario-info shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-person-circle"></i> Información del Usuario
                </div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> <?= $usuario_info['nombre'] ?></p>
                    <p><strong>Email:</strong> <?= $usuario_info['email'] ?></p>
                    <p><strong>Edad:</strong> <?= $usuario_info['edad'] ?></p>
                    <p><strong>Fecha de Ingreso:</strong> <?= $usuario_info['fecha_ingreso'] ?></p>
                </div>
            </div>

            <div class="row">
                <?php foreach ($reporte as $r):
                    // Definir si aprobó o no
                    $aprobado = $r['promedio'] >= 14 ? true : false;
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-lg border-0 rounded-4 materia-card" style="transition: transform 0.3s;">
                            <div class="card-body text-center">
                                <h5 class="card-title mb-3"><?= $r['materia'] ?></h5>
                                <ul class="list-group list-group-flush mb-3">
                                    <li class="list-group-item"><strong>Parcial 1:</strong> <?= $r['n1'] ?></li>
                                    <li class="list-group-item"><strong>Parcial 2:</strong> <?= $r['n2'] ?></li>
                                    <li class="list-group-item"><strong>Parcial 3:</strong> <?= $r['n3'] ?></li>
                                </ul>
                                <p class="fs-5 fw-bold">Promedio: <span class="text-success"><?= $r['promedio'] ?></span></p>
                                <span class="badge <?= $aprobado ? 'bg-success' : 'bg-danger' ?> fs-6">
                                    <?= $aprobado ? 'Aprobado' : 'No Aprobado' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <div class="alert alert-warning">No se encontraron materias o notas para este usuario.</div>
        <?php endif; ?>
    </div>
    <script src="../public/lib/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>