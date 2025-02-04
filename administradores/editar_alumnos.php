<?php
// Incluir archivo de conexión a la base de datos
include('../conexion/conexion.php');

// Verificar si se recibió la matrícula del alumno
if (isset($_GET['matricula'])) {
    $matricula = $_GET['matricula'];

    // Consultar los datos del alumno
    $sql = "SELECT * FROM alumnos WHERE matricula = :matricula";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);
    $stmt->execute();

    // Verificar si el alumno existe
    if ($stmt->rowCount() > 0) {
        $alumno = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        die("Alumno no encontrado.");
    }
} else {
    die("Matrícula no proporcionada.");
}

// Listas desplegables de opciones
$turnos = ['Matutino', 'Vespertino'];
$especialidades = ['Seleccione una opción', 'Laboratorio Clinico', 'Mecanica Industrial', 'Logistica', 'Programacion', 'Soporte y Mantenimiento', 'Ciberseguridad'];
$grupos = ['A', 'B'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alumno</title>
    <link rel="stylesheet" href="../css/editar.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Editar Alumno</h1>
        <form action="actualizar_alumno.php" method="POST">
            <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($alumno['matricula']); ?>" maxlength="14">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($alumno['nombre']); ?>" placeholder="Nombre(s)" required>

            <label for="apellidos">Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($alumno['apellidos']); ?>" required placeholder="Apellidos">

            <label for="turno">Turno:</label>
            <select id="turno" name="turno" required>
                <?php foreach ($turnos as $turno): ?>
                    <option value="<?php echo $turno; ?>" <?php echo (strtolower($turno) == strtolower($alumno['turno'])) ? 'selected' : ''; ?>>
                        <?php echo $turno; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="especialidad">Especialidad:</label>
            <select id="especialidad" name="especialidad" required>
                <?php foreach ($especialidades as $especialidad): ?>
                    <option value="<?php echo $especialidad; ?>" <?php echo ($especialidad == $alumno['especialidad']) ? 'selected' : ''; ?>>
                        <?php echo $especialidad; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="grupo">Grupo:</label>
            <select id="grupo" name="grupo" required>
                <?php foreach ($grupos as $grupo): ?>
                    <option value="<?php echo $grupo; ?>" <?php echo ($grupo == $alumno['grupo']) ? 'selected' : ''; ?>>
                        <?php echo $grupo; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="generacion">Generación:</label>
            <input type="text" id="generacion" name="generacion" value="<?php echo htmlspecialchars($alumno['generacion']); ?>" required>

            <label for="numero_tutor">Número de tutor:</label>
            <input type="tel" id="numero_tutor" name="numero_tutor" value="<?php echo htmlspecialchars($alumno['numero_tutor']); ?>" required maxlength="10" pattern="[0-9]{10}" placeholder="Número de celular (10 dígitos)" title="Por favor ingrese un número de 10 dígitos">

            <button class="pushable" type="submit">
                <span class="shadow"></span>
                <span class="edge"></span>
                <span class="front">Actualizar datos</span>
            </button>

            <a href="indexA.php" class="btn-cancelar">Cancelar</a>
        </form>
    </div>
</body>
</html>