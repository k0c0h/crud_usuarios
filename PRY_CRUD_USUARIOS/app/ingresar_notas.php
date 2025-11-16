<?php
require_once '../conexion/db.php';
//consultar usuarios de base de datos
//consulta de usuarios con pdo
$query = "SELECT * FROM usuarios";
$stmt = $pdo->prepare($query);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

//consulta de materias con pdo
$queryMaterias = "SELECT * FROM materias";
$stmtMaterias = $pdo->prepare($queryMaterias);
$stmtMaterias->execute();
$materias = $stmtMaterias->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/@magicbruno/swalstrap5@1.0.8/dist/js/swalstrap5_all.min.js"></script>

    <title>INGRESAR NOTAS</title>
    <style>
        body {
            background-color: #e5eba19b;
        }

        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;

        }

        .card-title {
            font-weight: 600;
            font-size: 3.5rem;
        }

        .button {
            margin-top: 20px;
            border-radius: 20px;
            background-color: yellow;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="card">
            <div class="card-body pt-2">
                <h1 class="text-center card-title ">Ingresar notas</h1>
                <hr>
                <form id="formIngresarNotas">
                    <!-- usuarios -->
                    <div class="mb-3">
                        <label for="usuario_id" class="form-label">Seleccionar Usuario:</label>
                        <select name="usuario_id" id="usuario_id" class="form-select" required>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?= $usuario['id'] ?>"><?= $usuario['nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- materias -->
                    <div class="mb-3">
                        <label for="materia_id" class="form-label">Seleccionar la materia: </label>
                        <select name="materia_id" id="materia_id" class="form-select mt-3" required>
                            <?php foreach ($materias as $materia): ?>
                                <option value="<?= $materia['id'] ?>"><?= $materia['nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- notas -->
                    <br>
                    <div class="row">
                        <h4>Notas</h4>
                        <hr>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="nota_1">Ingrese nota parcial 1: </label>
                                <input type="number" name="nota_1" id="nota_1" min="0.01" max="20" step="0.01"
                                    class="form-control mt-3" placeholder="Ingrese la nota 1" required>

                            </div>

                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="nota_2">Ingrese nota parcial 2: </label>
                                <input type="number" name="nota_2" id="nota_2" min="0.01" max="20" step="0.01"
                                    class="form-control mt-3" placeholder="Ingrese la nota 2" required>

                            </div>

                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="nota_3">Ingrese nota parcial 3: </label>
                                <input type="number" name="nota_3" id="nota_3" min="0.01" max="20" step="0.01"
                                    class="form-control mt-3" placeholder="Ingrese la nota 3" required>
                            </div>
                        </div>
                    </div>
                    <div class="d-grid gap-2 pt-2">
                        <button type="submit" class=" button">Guardar Notas</button>
                    </div>
                </form>


            </div>
            <div class="card-footer">
                <a href="../index.html" class="btn btn-secondary">Volver al inicio</a>
                <a href="./listar_notas.php" class="btn btn-info text-white">Listar Notas</a>
            </div>
        </div>
    </div>
    <script src="../public/lib/bootstrap-5.3.5-dist/js/bootstrap.min.js"></script>

    <script>
        const formIngresarNotas = document.getElementById('formIngresarNotas');
        formIngresarNotas.addEventListener('submit', function (event) {
            event.preventDefault();

            const formData = new FormData(formIngresarNotas);

            fetch('guardar_notas.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: data.message,
                            icon: 'success',
                            timer: 2500,
                            showConfirmButton: false
                        });
                        formIngresarNotas.reset();
                    } else if (data.status === 'error') {
                        Swal.fire({
                            title: 'Atención',
                            text: data.message,
                            icon: 'error',
                            showCancelButton: true,
                            confirmButtonText: 'Ir a Listar Notas',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = './listar_notas.php';
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error al guardar las notas:', error);
                });
        });
    </script>

</body>

</html>