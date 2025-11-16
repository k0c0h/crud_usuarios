<?php
require_once '../conexion/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'];
    $sql = "DELETE FROM notas WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    if($stmt->execute([':id'=>$id])){
        echo json_encode(['status'=>'success', 'message'=>'Nota eliminada correctamente.']);
    } else {
        echo json_encode(['status'=>'error', 'message'=>'Error al eliminar la nota.']);
    }
}
?>
