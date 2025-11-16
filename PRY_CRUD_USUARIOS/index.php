<?php
session_start();

// Contraseña única para el profesor
$pass_correcta = "profesor2025";
$mensaje_error = "";

// Validar login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if ($password === $pass_correcta) {
        $_SESSION['profesor'] = $usuario;
        header("Location: index.html"); 
        exit;
    } else {
        $mensaje_error = "Contraseña incorrecta. Intente nuevamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma Educativa</title>
    <link rel="stylesheet" href="public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <style>
        body {
            background: linear-gradient(120deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        .btn-custom {
            background: #1cc88a;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover {
            background: #17a673;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4 bg-light">
                <div class="text-center mb-4">
                    <i class="bi bi-mortarboard-fill text-primary" style="font-size: 4rem;"></i>
                    <h2 class="mt-2">EduPlataforma</h2>
                    <p class="text-muted">Gestión de usuarios, materias y notas</p>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" placeholder="Nombre de usuario" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="Contraseña única" required>
                    </div>
                    <button type="submit" class="btn btn-custom w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Ingresar
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">© <?= date("Y") ?> EduPlataforma - Todos los derechos reservados</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="public/lib/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>

<!-- Toastify JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<?php if (!empty($mensaje_error)): ?>
<script>
Toastify({
    text: "<?= $mensaje_error ?>",
    duration: 3000,
    gravity: "top",
    position: "right",
    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
    stopOnFocus: true
}).showToast();
</script>
<?php endif; ?>

</body>
</html>
