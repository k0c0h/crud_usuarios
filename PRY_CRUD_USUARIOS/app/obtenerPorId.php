<?php
//incluir la conexion a la base de datos
require_once '../conexion/db.php';

//especificar que los datos se envían en formato JSON
$request = json_decode(file_get_contents('php://input'), true);
$id = $request["id"];
///preparar sql
$sql = "SELECT * FROM usuarios WHERE id = :id";
//ejecutar sql en mysql
$stmt = $pdo->prepare($sql);
//actualizar atributo con valor
$stmt->bindParam(':id', $id);
try {
    $stmt->execute();
    $usuarios = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($usuarios) {
        echo json_encode($usuarios);
    } else {
        echo json_encode(["message" => "Usuario no encontrado"]);
    }
} catch (PDOException $e) {
    echo json_encode($e);
}


//para buscar por id

?>