<?php
require_once '../conexion/db.php';

$request = json_decode(file_get_contents('php://input'), true);

$id = $request["id"] ?? '';
$nombre = $request["nombre"] ?? '';
$email = $request["email"] ?? '';
$edad = $request["edad"] ?? '';

$sql = "UPDATE usuarios SET nombre = :nombre, email = :email, edad = :edad WHERE id = :id";
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':id', $id);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':edad', $edad);

try {
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado o sin cambios']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
