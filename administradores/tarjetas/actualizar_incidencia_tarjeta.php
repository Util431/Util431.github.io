<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
include('../../conexion/conexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_incidencia = $_POST['id_incidencia'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $observaciones = $_POST['observaciones'];
    $matricula = $_POST['matricula'];

    $query = "UPDATE Incidencias SET descripcion = :descripcion, fecha = :fecha, observaciones = :observaciones 
              WHERE id_incidencia = :id_incidencia";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(':descripcion', $descripcion);
    $stmt->bindValue(':fecha', $fecha);
    $stmt->bindValue(':observaciones', $observaciones);
    $stmt->bindValue(':id_incidencia', $id_incidencia);

    if ($stmt->execute()) {
        header("Location: ver_incidencia.php?matricula=" . $matricula . "&mensaje=actualizado");
        exit();
    }
}

header("Location: ver_incidencia.php?matricula=" . $_POST['matricula'] . "&mensaje=error");
exit();
?>