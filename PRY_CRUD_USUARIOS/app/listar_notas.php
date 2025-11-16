<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../conexion/db.php';

// Consulta de notas con nombres de usuario y materia
try {
    $query = "SELECT usuarios.nombre AS usuario_nombre, materias.nombre AS materia_nombre, materias.nrc, notas.id, notas.n1, notas.n2, notas.n3, notas.promedio 
              FROM notas 
              JOIN usuarios ON notas.usuario_id = usuarios.id 
              JOIN materias ON notas.materia_id = materias.id";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $notas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTADO DE USUARIOS</title>
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@magicbruno/swalstrap5@1.0.8/dist/js/swalstrap5_all.min.js"></script>

</head>

<body>
    <div class="container py-5">
        <h1>LISTAR NOTAS</h1>
        <?php if (empty($notas)): ?>
            <p>No se encontraron registros.</p>
        <?php else: ?>
            <table class="table table-striped table-bordered" id="tablaNotas">
                <thead>
                    <tr class="table-primary">
                        <th>Estudiante</th>
                        <th>Materia</th>
                        <th>NRC</th>
                        <th>Nota 1</th>
                        <th>Nota 2</th>
                        <th>Nota 3</th>
                        <th>Promedio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notas as $nota): ?>
                        <tr id="fila-<?php echo htmlspecialchars($nota['id']); ?>">
                            <td><?php echo htmlspecialchars($nota['usuario_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($nota['materia_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($nota['nrc']); ?></td>
                            <td><?php echo htmlspecialchars($nota['n1']); ?></td>
                            <td><?php echo htmlspecialchars($nota['n2']); ?></td>
                            <td><?php echo htmlspecialchars($nota['n3']); ?></td>
                            <td><?php echo htmlspecialchars($nota['promedio']); ?></td>
                            <td class="<?php echo $nota['promedio'] > 14 ? 'text-success' : 'text-danger'; ?>">
                                <?php echo $nota['promedio'] > 14 ? 'Aprobado' : 'Reprobado'; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-editar"
                                    data-id="<?php echo $nota['id']; ?>">Editar</button>
                                <button class="btn btn-sm btn-danger btn-eliminar"
                                    data-id="<?php echo $nota['id']; ?>">Eliminar</button>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <div class="mt-4">
            <a href="../index.html" class="btn btn-secondary">Volver al inicio</a>
        </div>
    </div>

    <!-- Modal Editar Notas -->
    <div class="modal fade" id="modalEditarNotas" tabindex="-1" aria-labelledby="modalEditarNotasLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditarNotas">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarNotasLabel">Editar Notas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_n1" class="form-label">Nota 1</label>
                            <input type="number" id="edit_n1" name="n1" class="form-control" min="0" max="20"
                                step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_n2" class="form-label">Nota 2</label>
                            <input type="number" id="edit_n2" name="n2" class="form-control" min="0" max="20"
                                step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_n3" class="form-label">Nota 3</label>
                            <input type="number" id="edit_n3" name="n3" class="form-control" min="0" max="20"
                                step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../public/lib/bootstrap-5.3.5-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize DataTables
            $('#tablaNotas').DataTable();
        });
        $(document).ready(function () {
            var modalEditar = new bootstrap.Modal(document.getElementById('modalEditarNotas'));

            // Función para solicitar contraseña
            function pedirContrasena(callback) {
                Swal.fire({
                    title: 'Acceso restringido',
                    text: 'Solo el director puede editar o eliminar las notas. Ingrese la contraseña:',
                    input: 'password',
                    inputPlaceholder: 'Contraseña del director',
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar',
                    cancelButtonText: 'Cancelar',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Por favor ingrese la contraseña';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Verificar la contraseña aquí
                        const password = result.value;
                        // Para fines de ejemplo, la contraseña está encriptada o fija en JS (en producción, validar en servidor)
                        if (password === '1234') { // Cambia '1234' por la contraseña real o verifica en servidor
                            callback(true);
                        } else {
                            Swal.fire('Error', 'Contraseña incorrecta', 'error');
                            callback(false);
                        }
                    }
                });
            }

            // Editar
            $('.btn-editar').click(function () {
                const btn = $(this);
                pedirContrasena(function (accesoPermitido) {
                    if (accesoPermitido) {
                        const fila = btn.closest('tr');
                        const id = btn.data('id');
                        $('#edit_id').val(id);
                        $('#edit_n1').val(fila.find('td:eq(3)').text());
                        $('#edit_n2').val(fila.find('td:eq(4)').text());
                        $('#edit_n3').val(fila.find('td:eq(5)').text());
                        modalEditar.show();
                    }
                });
            });

            // Eliminar
            $('.btn-eliminar').click(function () {
                const btn = $(this);
                pedirContrasena(function (accesoPermitido) {
                    if (accesoPermitido) {
                        const id = btn.data('id');
                        Swal.fire({
                            title: '¿Está seguro?',
                            text: "Esta acción eliminará las notas.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, eliminar',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.post('eliminar_notas.php', { id }, function (response) {
                                    const data = JSON.parse(response);
                                    Swal.fire({
                                        title: data.status === 'success' ? 'Eliminado' : 'Error',
                                        text: data.message,
                                        icon: data.status === 'success' ? 'success' : 'error',
                                        confirmButtonText: 'Aceptar'
                                    }).then(() => {
                                        if (data.status === 'success') {
                                            $('#fila-' + id).remove();
                                        }
                                    });
                                });
                            }
                        });
                    }
                });
            });
        });

    </script>
</body>

</html>