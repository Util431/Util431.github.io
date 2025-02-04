<?php
session_start();
include('../conexion/conexion.php');

if (!isset($_GET['matricula']) || empty($_GET['matricula'])) {
    echo "<p>Error: No se proporcionó una matrícula válida.</p>";
    exit;
}

$matricula = htmlspecialchars($_GET['matricula']); // Sanitizar el input
$alumno = null;
$incidencias = [];

try {
    // Consulta para obtener los datos del alumno
    $query_alumno = "SELECT nombre, apellidos, turno, especialidad, grupo, generacion FROM alumnos WHERE matricula = ?";
    $stmt_alumno = $conn->prepare($query_alumno);
    $stmt_alumno->execute([$matricula]);
    $alumno = $stmt_alumno->fetch(PDO::FETCH_ASSOC);

    if ($alumno) {
        // Consulta para obtener las incidencias del alumno
        $query_incidencias = "SELECT fecha, descripcion, observaciones FROM incidencias WHERE matricula = ?";
        $stmt_incidencias = $conn->prepare($query_incidencias);
        $stmt_incidencias->execute([$matricula]);
        $incidencias = $stmt_incidencias->fetchAll(PDO::FETCH_ASSOC);
    } else {
        echo "<p>El alumno no existe.</p>";
        exit;
    }
} catch (PDOException $e) {
    echo "<p>Error en la base de datos: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencias del Alumno</title>
    <link rel="stylesheet" href="../css/padres.css">
</head>
<body>
    <div class="container">
        <div class="alumno-info">
            <h2>Información del Alumno</h2>
            <p><strong>Nombre Completo:</strong> <?php echo htmlspecialchars($alumno['nombre'] . " " . $alumno['apellidos']); ?></p>
            <p><strong>Matrícula:</strong> <?php echo htmlspecialchars($matricula); ?></p>
            <p><strong>Grupo:</strong> <?php echo htmlspecialchars($alumno['grupo']); ?></p>
            <p><strong>Turno:</strong> <?php echo htmlspecialchars($alumno['turno']); ?></p>
            <p><strong>Especialidad:</strong> <?php echo htmlspecialchars($alumno['especialidad']); ?></p>
            <p><strong>Generación:</strong> <?php echo htmlspecialchars($alumno['generacion']); ?></p>
        </div>

        <div class="incidencias">
            <h2>Historial de Incidencias</h2>
            <?php if (!empty($incidencias)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incidencias as $incidencia): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($incidencia['fecha']); ?></td>
                                <td><?php echo htmlspecialchars($incidencia['descripcion']); ?></td>
                                <td><?php echo htmlspecialchars($incidencia['observaciones']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay incidencias registradas para este alumno.</p>
            <?php endif; ?>
        </div>

        <div class="button-container">
            <a href="../login.php" class="btn-back">Volver</a>
        </div>
    </div>
</body>
</html>
