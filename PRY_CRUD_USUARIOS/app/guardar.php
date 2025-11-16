<?php
require_once '../conexion/db.php';

header('Content-Type: application/json'); // Para devolver JSON

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $edad = trim($_POST['edad'] ?? '');

    try {
        // 1️⃣ Verificar si el usuario ya existe
        $checkSql = "SELECT COUNT(*) FROM usuarios WHERE nombre = :nombre";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([':nombre' => $nombre]);
        $existe = $checkStmt->fetchColumn();

        if ($existe > 0) {
            echo json_encode([
                'status' => 'exists',
                'message' => 'Ya existe un usuario con ese nombre'
            ]);
            exit;
        }

        // 2️⃣ Insertar si no existe
        $sql = "INSERT INTO usuarios (nombre, email, edad) VALUES (:nombre, :email, :edad)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':email' => $email,
            ':edad' => $edad
        ]);

        echo json_encode([
            'status' => 'success',
            'message' => 'Usuario creado correctamente'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error al crear el usuario: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Solicitud no válida'
    ]);
}
