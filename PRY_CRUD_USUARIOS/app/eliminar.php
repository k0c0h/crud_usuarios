<?php
//incluir la conexion a la base de datos
require_once '../conexion/db.php';

//especificar que los datos se envían en formato JSON
$request = json_decode(file_get_contents('php://input'), true);
$id = $request["id"];
///preparar sql
$sql =  "DELETE FROM usuarios WHERE id=:id";
//ejecutar sql en mysql
$stmt = $pdo->prepare($sql);
//actualizar atributo con valor
$stmt->bindParam(':id', $id);
try {
    
    $stmt->execute();
    if( $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente']);
    } else {
        echo json_encode(["message" => "Usuario no encontrado"]);
    }
} catch (PDOException $e) {
    echo json_encode($e);
}

?>