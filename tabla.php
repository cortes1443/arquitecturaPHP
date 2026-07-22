<?php

include "conexion.php";

$conexion = new Conexion();
$conn = $conexion->connect();

$sql = "SELECT id, nombre FROM usuarios";

$stmt = $conn->prepare($sql);
$stmt->execute();

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow p-4" style="width: 600px;">

        <h2 class="text-center mb-4">
            Usuarios registrados
        </h2>

        <table class="table table-striped table-bordered">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($usuarios as $usuario): ?>

                <tr>
                    <td><?= $usuario["id"] ?></td>
                    <td><?= htmlspecialchars($usuario["nombre"]) ?></td>
                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <a href="index.php" class="btn btn-primary">
            Volver
        </a>

    </div>

</div>

</body>
</html>