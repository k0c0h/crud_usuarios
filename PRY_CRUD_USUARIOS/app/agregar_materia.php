<?php
session_start();
require_once '../conexion/db.php';

if (!isset($_SESSION['director'])) {
    header("Location: agregar_materia_login.php");
    exit;
}

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'] ?? '';
    $nrc = $_POST['nrc'] ?? '';

    $sql = "INSERT INTO materias (nombre, nrc) VALUES (:nombre, :nrc)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([':nombre' => $nombre, ':nrc' => $nrc]);
        $mensaje = "Materia agregada correctamente";
        $tipo = "success";
    } catch (PDOException $e) {
        $mensaje = "Error al agregar la materia: " . $e->getMessage();
        $tipo = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Materia</title>
<link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-6 offset-md-3">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3 text-center">Agregar Nueva Materia</h4>

                <form method="POST">
                    <div class="mb-3">
                        <label>Nombre de la Materia</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>NRC</label>
                        <input type="text" name="nrc" class="form-control" required>
                    </div>
                    <button class="btn btn-success w-100">Guardar</button>
                </form>
                <a href="../index.html" class="btn btn-secondary w-100 mt-3">Cancelar</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
<?php if (!empty($mensaje)): ?>
    Toastify({
        text: "<?= $mensaje ?>",
        duration: 3000,
        gravity: "top",
        position: "right",
        backgroundColor: "<?= $tipo === 'success' ? '#4CAF50' : '#f44336' ?>",
    }).showToast();

    <?php if ($tipo === 'success'): ?>
        setTimeout(function() {
            window.location.href = "../index.html";
        }, 1500);
    <?php endif; ?>
<?php endif; ?>
</script>

</body>
</html>
