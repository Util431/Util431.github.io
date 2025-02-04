<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
// Conectar a la base de datos
include('../conexion/conexion.php');

$matricula = $_GET['matricula'] ?? null;

// Verificar que se haya pasado una matrícula
if (!$matricula) {
    die("No se proporcionó una matrícula válida.");
}

// Consultar la información del alumno según la matrícula
$query = "SELECT matricula, nombre, apellidos FROM Alumnos WHERE matricula = :matricula";
$stmt = $conn->prepare($query);
$stmt->bindValue(':matricula', $matricula);
$stmt->execute();
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$alumno) {
    die("Alumno no encontrado.");
}

// Manejar el envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $observaciones = $_POST['observaciones'];
    $descripcion = $_POST['descripcion']; // Descripción adicional para la incidencia

    // Insertar la incidencia en la base de datos
    $query = "INSERT INTO Incidencias (matricula, fecha, observaciones, descripcion) VALUES (:matricula, :fecha, :observaciones, :descripcion)";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(':matricula', $matricula);
    $stmt->bindValue(':fecha', $fecha);
    $stmt->bindValue(':observaciones', $observaciones);
    $stmt->bindValue(':descripcion', $descripcion); // Agregar la descripción
    $stmt->execute();

    // Redirigir con mensaje de éxito
    header("Location: index_crear.php?matricula=" . urlencode($matricula) . "&mensaje=exito");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Incidencia</title>
    <link rel="stylesheet" href="../css/crear_incidencia.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
</head>
<style>
 

    

    .mensaje-exito {
        text-align: center;
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .mensaje-exito.fade-out {
        animation: fadeOut 1s forwards;
    }

    
    </style>
<body>
    <div class="container">
        <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] === 'exito'): ?>
        <div class="mensaje-exito">¡Incidencia creada exitosamente!</div>
        <?php endif; ?>

        <div class="header">
            <h1>Crear Incidencia para:</h1>
            <h2><?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']); ?></h2>
        </div>

        <form method="POST" action="crear_incidencia.php?matricula=<?php echo htmlspecialchars($matricula); ?>">
            <label for="fecha">Fecha de Incidencia:</label>
            <input type="date" id="fecha" name="fecha" required>

            <label for="descripcion">Descripción de la Incidencia:</label>
            <textarea id="descripcion" name="descripcion" rows="4" required
                placeholder="Describe la incidencia..."></textarea>

            <label for="observaciones">Observaciones:</label>
            <textarea id="observaciones" name="observaciones" rows="4" required
                placeholder="Añade observaciones..."></textarea>

            <button type="submit" class="comic-button">Guardar Incidencia</button>
            <a href="indexA.php" class="btn">Volver a listado de alumnos</a>
        </form>
    </div>

    <script>
    // Desvanecer el mensaje de éxito después de unos segundos
    document.addEventListener('DOMContentLoaded', () => {
        const mensajeExito = document.querySelector('.mensaje-exito');
        if (mensajeExito) {
            setTimeout(() => {
                mensajeExito.classList.add('fade-out');
            }, 3000);
        }
    });
    </script>
</body>

</html>