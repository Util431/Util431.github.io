<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
// Incluir archivo de conexión a la base de datos
include ('../conexion/conexion.php');

// Verificar si se recibieron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matricula = $_POST['matricula'];
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $turno = $_POST['turno'];
    $especialidad = $_POST['especialidad'];
    $grupo = $_POST['grupo'];
    $generacion = $_POST['generacion'];
    $numero_tutor = strval($_POST['numero_tutor']); // Convertir a string explícitamente

    // Consultar si el alumno existe
    $sql = "SELECT * FROM alumnos WHERE matricula = :matricula";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Actualizar los datos del alumno
        $sql_update = "UPDATE alumnos SET nombre = :nombre, apellidos = :apellidos, turno = :turno, especialidad = :especialidad, grupo = :grupo, generacion = :generacion, numero_tutor = :numero_tutor WHERE matricula = :matricula";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bindParam(':nombre', $nombre);
        $stmt_update->bindParam(':apellidos', $apellidos);
        $stmt_update->bindParam(':turno', $turno);
        $stmt_update->bindParam(':especialidad', $especialidad);
        $stmt_update->bindParam(':grupo', $grupo);
        $stmt_update->bindParam(':generacion', $generacion);
        $stmt_update->bindParam(':numero_tutor', $numero_tutor, PDO::PARAM_STR); // Especificar como string
        $stmt_update->bindParam(':matricula', $matricula);
        
        if ($stmt_update->execute()) {
            header("Location: indexA.php");
            exit(); 
        } else {
            echo "Error al actualizar los datos.";
        }
    } else {
        echo "El alumno no existe.";
    }
}
?>