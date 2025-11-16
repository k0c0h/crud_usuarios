<?php
session_start();

$pass_director = "director2025"; // Cambia por la real

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = trim($_POST['password']);

    if ($password === $pass_director) {
        $_SESSION['director'] = true;
        header("Location: agregar_materia.php"); 
        exit;
    } else {
        $error = "Contraseña incorrecta";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Acceso Director</title>
<link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 offset-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-3 text-center">Acceso Director</h4>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
