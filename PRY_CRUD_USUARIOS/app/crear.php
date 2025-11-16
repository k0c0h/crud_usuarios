<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREAR USUARIO</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../public/lib/bootstrap-5.3.5-dist/css/bootstrap.min.css">
    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="form-container">
            <h2 class="mb-4 text-center">Crear Usuario</h2>
            <form id="formCrearUsuario">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number" class="form-control" id="edad" name="edad" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                    <a href="../index.html" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        document.getElementById("formCrearUsuario").addEventListener("submit", function (e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            fetch("guardar.php", {
                method: "POST",
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        Toastify({
                            text: data.message,
                            duration: 2000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#4CAF50"
                        }).showToast();

                        form.reset();

                        setTimeout(function () {
                            window.location.href = "../index.html";
                        }, 1000);
                    }
                    else if (data.status === "exists") {
                        Toastify({
                            text: data.message,
                            duration: 4000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#FFC107", // Amarillo para advertencia
                            style: {
                                color: "#000",
                                fontWeight: "bold"
                            }
                        }).showToast();
                    }
                    else {
                        Toastify({
                            text: data.message,
                            duration: 4000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#f44336" // Rojo para errores reales
                        }).showToast();
                    }
                })
                .catch(error => {
                    Toastify({
                        text: "Error en la solicitud",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#f44336"
                    }).showToast();
                    console.error(error);
                });
        });
    </script>

</body>

</html>