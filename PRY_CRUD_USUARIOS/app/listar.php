<?php
require_once '../conexion/db.php';

//consulta de usuarios con pdo
$query = "SELECT * FROM usuarios";
$stmt = $pdo->prepare($query);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTADO DE USARIOS</title>
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@magicbruno/swalstrap5@1.0.8/dist/js/swalstrap5_all.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
</head>

<body>
    <div class="container py-5">
        <h1>LISTAR USUARIOS</h1>
        <table class="table table-striped table-bordered" id="tablaUsuarios">
            <thead>
                <tr class="table-primary">
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Edad</th>
                    <th>Acciones</th>
                </tr>

            </thead>
            <tbody>

            </tbody>
            <?php foreach ($usuarios as $user): ?>
                <tr id="fila-<?php echo htmlspecialchars(string: $user['id']); ?>">
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['edad']); ?></td>
                    <td>
                        <!-- <a href="editar.php?id=<?php echo $user['id']; ?>" class="btn btn-warning">Editar</a> -->
                        <button class="btn btn-warning btnEditarUsuario"
                            data-id="<?php echo htmlspecialchars($user['id']); ?>" type="button">Editar</button>
                        <button class="btn btn-danger btnEliminarUsuario"
                            data-usuario="<?php echo htmlspecialchars($user['nombre']); ?>"
                            data-id="<?php echo htmlspecialchars($user['id']); ?>" type="button">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a href="crear.php" class="btn btn-primary">Crear Usuario</a>
        <a href="../index.html" class="btn btn-secondary">Volver al Inicio</a>
    </div>

    <!-- modal para editar usuario -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Usuario</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="hidden" class="form-control" id="idUsuario">
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edad" class="form-label">Edad</label>
                        <input type="number" class="form-control" id="edad" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="btnActualizarUsuario" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal para editar usuario -->
    <script src="../public/lib/bootstrap-5.3.5-dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        $(document).ready(function () {
            $('#tablaUsuarios').DataTable();
            const modalEditarUsuario = new bootstrap.Modal(document.getElementById('modalEditarUsuario'));

            let accesoPermitido = false; // Flag para recordar si ya pasó la contraseña

            function pedirContrasena(callback) {
                Swal.fire({
                    title: 'Acceso restringido',
                    text: 'Solo el director puede realizar esta acción. Ingrese la contraseña:',
                    input: 'password',
                    inputPlaceholder: 'Contraseña del director',
                    showCancelButton: true,
                    confirmButtonText: 'Confirmar',
                    cancelButtonText: 'Cancelar',
                    inputValidator: (value) => {
                        if (!value) return 'Por favor ingrese la contraseña';
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const password = result.value;
                        if (password === '1234') {
                            accesoPermitido = true; // Guardar que ya pasó la contraseña
                            callback(true);
                        } else {
                            Swal.fire('Error', 'Contraseña incorrecta', 'error');
                            callback(false);
                        }
                    }
                });
            }

            // Editar usuario
            $('#tablaUsuarios tbody').on('click', '.btnEditarUsuario', function () {
                if (!accesoPermitido) {
                    pedirContrasena((permitido) => {
                        if (permitido) abrirModalEdicion($(this));
                    });
                } else {
                    abrirModalEdicion($(this));
                }
            });

            function abrirModalEdicion($btn) {
                const idUsuario = $btn.data('id');
                fetch('obtenerPorId.php', {
                    method: 'POST',
                    body: JSON.stringify({ id: idUsuario }),
                    headers: { 'Content-Type': 'application/json' }
                })
                    .then(response => response.json())
                    .then(request => {
                        $('#nombre').val(request.nombre);
                        $('#email').val(request.email);
                        $('#edad').val(request.edad);
                        $('#idUsuario').val(request.id);
                        modalEditarUsuario.show();
                    })
                    .catch(error => console.log(error));
            }

            // Guardar cambios (ya sin pedir contraseña de nuevo)
            $('#btnActualizarUsuario').click(function () {
                if (!accesoPermitido) return; // Evitar si no pasó validación

                const idUsuario = $('#idUsuario').val();
                const nombre = $('#nombre').val();
                const email = $('#email').val();
                const edad = $('#edad').val();

                fetch('actualizar.php', {
                    method: 'POST',
                    body: JSON.stringify({ id: idUsuario, nombre, email, edad }),
                    headers: { 'Content-Type': 'application/json' }
                })
                    .then(response => response.json())
                    .then(request => {
                        if (request.success) {
                            const row = $('#fila-' + idUsuario);
                            row.find('td:eq(1)').text(nombre);
                            row.find('td:eq(2)').text(email);
                            row.find('td:eq(3)').text(edad);

                            Toastify({
                                text: request.message || "Usuario actualizado correctamente",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "#28a745",
                                close: true
                            }).showToast();

                            modalEditarUsuario.hide();
                        } else {
                            Toastify({
                                text: request.message || "No se pudo actualizar",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "#dc3545",
                                close: true
                            }).showToast();
                        }
                    })
                    .catch(error => {
                        Toastify({
                            text: "Ocurrió un error al actualizar",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#dc3545",
                            close: true
                        }).showToast();
                    });
            });

            // Eliminar usuario (igual, sin pedir contraseña dos veces)
            $('#tablaUsuarios tbody').on('click', '.btnEliminarUsuario', function () {
                if (!accesoPermitido) {
                    pedirContrasena((permitido) => {
                        if (permitido) eliminarUsuario($(this));
                    });
                } else {
                    eliminarUsuario($(this));
                }
            });

            function eliminarUsuario($btn) {
                const id = $btn.data('id');
                const usuario = $btn.data('usuario');

                Swal.fire({
                    title: '¿Estás seguro de eliminar?',
                    text: "Usuario: " + usuario,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('eliminar.php', {
                            method: 'POST',
                            body: JSON.stringify({ id }),
                            headers: { 'Content-Type': 'application/json' }
                        })
                            .then(response => response.json())
                            .then(request => {
                                if (request.success) {
                                    $('#fila-' + id).remove();
                                    Toastify({
                                        text: request.message || "Usuario eliminado correctamente",
                                        duration: 3000,
                                        gravity: "top",
                                        position: "right",
                                        backgroundColor: "#28a745",
                                        close: true
                                    }).showToast();
                                } else {
                                    Toastify({
                                        text: request.message || "No se pudo eliminar",
                                        duration: 3000,
                                        gravity: "top",
                                        position: "right",
                                        backgroundColor: "#dc3545",
                                        close: true
                                    }).showToast();
                                }
                            })
                            .catch(error => {
                                Toastify({
                                    text: "Ocurrió un error",
                                    duration: 3000,
                                    gravity: "top",
                                    position: "right",
                                    backgroundColor: "#dc3545",
                                    close: true
                                }).showToast();
                            });
                    }
                });
            }
        });
    </script>
    <!-- /modal para editar usuario -->

</body>

</html>