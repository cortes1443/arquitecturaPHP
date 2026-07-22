<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Guardar Nombre</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card p-4 shadow" style="width: 350px;">

        <h2 class="text-center mb-4">Ingrese un nombre</h2>

        <form action="guardar.php" method="POST">

            <div class="mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="nombre"
                    placeholder="Nombre"
                    required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Guardar
            </button>

        </form>

    </div>

</div>

</body>
</html>