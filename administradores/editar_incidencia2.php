<?php  
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
// Conectar a la base de datos
include ('../conexion/conexion.php');

// Obtener el ID de la incidencia a editar
$id_incidencia = $_GET['id_incidencia'] ?? '';

// Consultar la incidencia
$query = "SELECT descripcion, fecha, observaciones FROM Incidencias WHERE id_incidencia = :id_incidencia";
$stmt = $conn->prepare($query);
$stmt->bindValue(':id_incidencia', $id_incidencia);
$stmt->execute();
$incidencia = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no se encuentra la incidencia, redirigir
if (!$incidencia) {
    header("Location: index_ver.php");
    exit();
}

// Procesar la actualización
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $observaciones = $_POST['observaciones'];

    // Actualizar la incidencia
    $updateQuery = "UPDATE Incidencias SET descripcion = :descripcion, fecha = :fecha, observaciones = :observaciones WHERE id_incidencia = :id_incidencia";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bindValue(':descripcion', $descripcion);
    $updateStmt->bindValue(':fecha', $fecha);
    $updateStmt->bindValue(':observaciones', $observaciones);
    $updateStmt->bindValue(':id_incidencia', $id_incidencia);
    $updateStmt->execute();

    // Redirigir a la página de incidencias
    header("Location: index_ver.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Incidencia</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
       /* Estilo del formulario de edición */
.edit-form {
    display: flexbox;
    flex-direction: column;
    gap: 20px;
    max-width: 600px;
    padding: 30px;
    background-color: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}

/* Etiquetas y campos del formulario */
label {
    font-size: 1.1em;
    font-weight: bold;
    color: #333;
}

/* Inputs y Textareas */
input[type="date"], textarea {
    padding: 10px;
    font-size: 1em;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-sizing: border-box;
    background-color: #fff;
    transition: border-color 0.3s ease;
}

/* Foco en los inputs y textareas */
input[type="date"]:focus, textarea:focus {
    border-color: #007bff;
    outline: none;
}

/* Botón de enviar */
.btn {
    padding: 12px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 1.1em;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

/* Efectos de hover y click en el botón */
.btn:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

.btn:active {
    transform: translateY(2px);
}

/* Botón de volver */
.btn-back {
    display: inline-block;
    background-color: #b80000;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 1.1em;
    font-weight: bold;
    margin-top: 20px;
    transition: background-color 0.3s ease;
}

.btn-back:hover {
    background-color: #580d0d;
}

/* Espaciado y alineación */
h1 {
    text-align: center;
    font-size: 2em;
    color: #333;
    margin-bottom: 30px;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

    </style>
</head>
<body>


<div class="container">
    <h1>Editar Incidencia</h1>

    <!-- Formulario para editar la incidencia -->
    <form class="edit-form" action="" method="POST">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" required><?php echo htmlspecialchars($incidencia['descripcion']); ?></textarea>
        
        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($incidencia['fecha']); ?>" required>
        
        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" required><?php echo htmlspecialchars($incidencia['observaciones']); ?></textarea>

        <button type="submit" class="btn">Guardar Cambios</button>
    </form>

    <!-- Botón Volver -->
    <br>
    <a href="editar_incidencia.php" class="btn-back">Volver</a>
</div>

</body>
</html>
