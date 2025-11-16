<?php
require_once '../conexion/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'];
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $n3 = $_POST['n3'];
    $promedio = ($n1 + $n2 + $n3) / 3;

    $sql = "UPDATE notas SET n1 = :n1, n2 = :n2, n3 = :n3, promedio = :promedio WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    if($stmt->execute([':n1'=>$n1, ':n2'=>$n2, ':n3'=>$n3, ':promedio'=>$promedio, ':id'=>$id])){
        echo json_encode(['status'=>'success', 'message'=>'Notas actualizadas correctamente.']);
    } else {
        echo json_encode(['status'=>'error', 'message'=>'Error al actualizar las notas.']);
    }
}
?>
