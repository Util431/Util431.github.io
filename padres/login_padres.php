<?php
include('../conexion/conexion.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = $_POST['matricula'];

    // Buscar alumno
    $query = "SELECT * FROM alumnos WHERE matricula = :matricula";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':matricula', $matricula);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $alumno = $stmt->fetch(PDO::FETCH_ASSOC);
        // Redirigir a la página de incidencias
        header("Location: index.php?matricula={$alumno['matricula']}");
        exit();
    } else {
        // Mostrar error y redirigir con JavaScript
        echo "<script>
            alert('El alumno no está registrado');
            window.location.href = '../login.php';
        </script>";
        exit();
    }
}
?>
