<?php

include "conexion.php";

$nombre = $_POST["nombre"];

$conexion = new Conexion();
$conn = $conexion->connect();

$sql = "INSERT INTO usuarios(nombre) VALUES (:nombre)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(":nombre", $nombre);

if ($stmt->execute()) {
    header("Location: tabla.php");
    exit();
} else {
    echo "Error al guardar.";
}
