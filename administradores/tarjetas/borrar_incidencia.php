<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
include('../../conexion/conexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_incidencia']) && isset($_POST['matricula'])) {
    $id_incidencia = $_POST['id_incidencia'];
    $matricula = $_POST['matricula'];

    // Borrar la incidencia
    $query = "DELETE FROM Incidencias WHERE id_incidencia = :id_incidencia";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(':id_incidencia', $id_incidencia);
    
    if ($stmt->execute()) {
        // Actualizar el número de incidencias del alumno
        $query_update = "UPDATE Alumnos SET numero_incidencias = numero_incidencias - 1 WHERE matricula = :matricula";
        $stmt_update = $conn->prepare($query_update);
        $stmt_update->bindValue(':matricula', $matricula);
        $stmt_update->execute();

        // Redirigir con mensaje de éxito
        header("Location: ver_incidencia.php?matricula=" . $matricula . "&mensaje=borrado");
        exit();
    }
}

// Si algo falla, redirigir con mensaje de error
header("Location: ver_incidencia.php?matricula=" . $_POST['matricula'] . "&mensaje=error");
exit();
?>