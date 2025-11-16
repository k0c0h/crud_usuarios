<?php
require_once '../conexion/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'];
    $materia_id = $_POST['materia_id'];
    $nota_1 = $_POST['nota_1'];
    $nota_2 = $_POST['nota_2'];
    $nota_3 = $_POST['nota_3'];

    // Verificar si ya existen notas para este estudiante y materia
    $checkSql = "SELECT COUNT(*) FROM notas WHERE usuario_id = :usuario_id AND materia_id = :materia_id";
    $stmtCheck = $pdo->prepare($checkSql);
    $stmtCheck->execute([
        ':usuario_id' => $usuario_id,
        ':materia_id' => $materia_id
    ]);

    $count = $stmtCheck->fetchColumn();

    if ($count > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Las notas de este estudiante para esta materia ya fueron ingresadas. Solo puede editarlas desde Listar Notas.'
        ]);
        exit;
    }

    // Calcular promedio
    $promedio = ($nota_1 + $nota_2 + $nota_3) / 3;

    // Insertar notas
    $sql = "INSERT INTO notas (usuario_id, materia_id, n1, n2, n3, promedio) 
            VALUES (:usuario_id, :materia_id, :nota_1, :nota_2, :nota_3, :promedio)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario_id' => $usuario_id,
        ':materia_id' => $materia_id,
        ':nota_1' => $nota_1,
        ':nota_2' => $nota_2,
        ':nota_3' => $nota_3,
        ':promedio' => $promedio
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Notas guardadas correctamente.'
    ]);
}
?>
