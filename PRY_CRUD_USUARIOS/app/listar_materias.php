<?php
require_once '../conexion/db.php';

// Consultar todas las materias
$sql = "SELECT id, nombre, nrc FROM materias ORDER BY id DESC";
$stmt = $pdo->query($sql);
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Materias</title>
<link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body {
        background-color: #f8f9fa;
    }
    .table-container {
        margin-top: 40px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
    }
</style>
</head>
<body>

<div class="container table-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Lista de Materias</h2>
    </div>

    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>NRC</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($materias) > 0): ?>
                <?php foreach ($materias as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['id']) ?></td>
                        <td><?= htmlspecialchars($m['nombre']) ?></td>
                        <td><?= htmlspecialchars($m['nrc']) ?></td>
                        <td>
                            <a href="editar_materia.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <button onclick="eliminarMateria(<?= $m['id'] ?>)" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">No hay materias registradas</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <!-- VOLVER AL INICIO -->
    <div class="text-end">
        <a href="../index.html" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Volver al Inicio
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
function eliminarMateria(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "No podrás revertir esto",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `eliminar_materia.php?id=${id}`;
        }
    });
}

<?php if (isset($_GET['msg'])): ?>
Toastify({
    text: "<?= htmlspecialchars($_GET['msg']) ?>",
    duration: 3000,
    gravity: "top",
    position: "right",
    backgroundColor: "#4CAF50",
}).showToast();
<?php endif; ?>
</script>
</body>
</html>
