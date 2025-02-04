<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
include('../conexion/conexion.php');

$matricula = $_GET['matricula'] ?? '';
$query = "SELECT nombre FROM Alumnos WHERE matricula = :matricula";
$stmt = $conn->prepare($query);
$stmt->bindValue(':matricula', $matricula);
$stmt->execute();
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

$queryIncidencias = "SELECT id_incidencia, descripcion, fecha, observaciones FROM Incidencias WHERE matricula = :matricula ORDER BY fecha DESC";
$stmtIncidencias = $conn->prepare($queryIncidencias);
$stmtIncidencias->bindValue(':matricula', $matricula);
$stmtIncidencias->execute();
$incidencias = $stmtIncidencias->fetchAll(PDO::FETCH_ASSOC);

if (!$alumno) {
    header("Location: editar_incidencia.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidencias del Alumno</title>
    <link rel="stylesheet" href="../css/editar_incidencia.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .extra-content {
            display: none;
        }

        .show-more {
            color: blue;
            cursor: pointer;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Incidencias de <?php echo htmlspecialchars($alumno['nombre']); ?></h1>

        <?php if (empty($incidencias)): ?>
            <div class="no-incidencias">
                <p>No hay incidencias registradas para este alumno.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Fecha</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incidencias as $incidencia): ?>
                            <tr>
                                <td>
                                    <div class="content">
                                        <span
                                            class="short-content"><?php echo htmlspecialchars(substr($incidencia['descripcion'], 0, 40)); ?>...</span>
                                        <span
                                            class="extra-content"><?php echo htmlspecialchars(substr($incidencia['descripcion'], 40)); ?></span>
                                    </div>
                                    <?php if (strlen($incidencia['descripcion']) > 100): ?>
                                        <span class="show-more">Ver más</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($incidencia['fecha'])); ?></td>
                                <td>
                                    <div class="content">
                                        <span
                                            class="short-content"><?php echo htmlspecialchars(substr($incidencia['descripcion'], 0, 40)); ?>...</span>
                                        <span
                                            class="extra-content"><?php echo htmlspecialchars(substr($incidencia['descripcion'], 40)); ?></span>

                                    </div>
                                    <?php if (strlen($incidencia['observaciones']) > 100): ?>
                                        <span class="show-more">Ver más</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="editar_incidencia2.php" method="GET" style="display:inline;">
                                        <input type="hidden" name="id_incidencia"
                                            value="<?php echo htmlspecialchars($incidencia['id_incidencia']); ?>">
                                        <button type="submit" class="btn" data-tooltip="Editar esta incidencia">
                                            Editar
                                        </button>
                                    </form>

                                    <form action="borrar_incidencia.php" method="POST" style="display:inline;"
                                        onsubmit="return confirm('¿Estás seguro de que deseas borrar esta incidencia?');">
                                        <input type="hidden" name="id_incidencia"
                                            value="<?php echo htmlspecialchars($incidencia['id_incidencia']); ?>">
                                        <button type="submit" class="btn-danger" data-tooltip="Eliminar esta incidencia">
                                            Borrar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a href="index_ver.php" class="btn-back">← Volver</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add loading animation
            const loading = document.createElement('div');
            loading.className = 'loading';
            document.body.appendChild(loading);

            // Remove loading animation after content loads
            window.addEventListener('load', function () {
                loading.remove();
            });

            // Smooth scroll to top when clicking "Volver" button
            document.querySelector('.btn-back').addEventListener('click', function (e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                setTimeout(() => {
                    window.location = this.href;
                }, 500);
            });

            // Add hover animation to table rows
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
                });
                row.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });

            // Show more functionality
            document.querySelectorAll('.show-more').forEach(button => {
                button.addEventListener('click', function () {
                    const content = this.previousElementSibling;
                    const extraContent = content.nextElementSibling;
                    content.style.display = 'none';
                    extraContent.style.display = 'inline';
                    this.style.display = 'none';
                });
            });
        });
    </script>
</body>

</html>