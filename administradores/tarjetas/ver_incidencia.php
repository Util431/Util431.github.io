<?php
include('../../conexion/conexion.php');

$matricula = $_GET['matricula'] ?? '';
$fecha = $_GET['fecha'] ?? '';

// Obtener datos del alumno
$query = "SELECT * FROM Alumnos WHERE matricula = :matricula";
$stmt = $conn->prepare($query);
$stmt->bindValue(':matricula', $matricula);
$stmt->execute();
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener incidencias
$incidencias = [];
if ($alumno && $alumno['numero_incidencias'] > 0) {
    $query_incidencias = "SELECT * FROM Incidencias WHERE matricula = :matricula";
    if (!empty($fecha)) {
        $query_incidencias .= " AND fecha = :fecha";
    }
    $query_incidencias .= " ORDER BY fecha DESC";

    $stmt_incidencias = $conn->prepare($query_incidencias);
    $stmt_incidencias->bindValue(':matricula', $matricula);
    if (!empty($fecha)) {
        $stmt_incidencias->bindValue(':fecha', $fecha);
    }
    $stmt_incidencias->execute();
    $incidencias = $stmt_incidencias->fetchAll(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Alumno</title>
    <link rel="stylesheet" href="../../css/ver_incidencia.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="mensaje-exito" style="display: block;">
            <?php
            switch ($_GET['mensaje']) {
                case 'borrado':
                    echo 'Incidencia borrada exitosamente';
                    break;
                case 'actualizado':
                    echo 'Incidencia actualizada exitosamente';
                    break;
                case 'error':
                    echo 'Error al procesar la solicitud';
                    break;
            }
            ?>
        </div>
    <?php endif; ?>


    <div class="container">
        <h1>Detalles del Alumno</h1>

        <?php if ($alumno): ?>
            <div class="alumno-info">
                <p><strong>Matrícula:</strong> <?php echo htmlspecialchars($alumno['matricula']); ?></p>
                <p><strong>Nombre:</strong> <?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']); ?>
                </p>
                <p><strong>Turno:</strong> <?php echo htmlspecialchars($alumno['turno']); ?></p>
                <p><strong>Especialidad:</strong> <?php echo htmlspecialchars($alumno['especialidad']); ?></p>
                <p><strong>Grupo:</strong> <?php echo htmlspecialchars($alumno['grupo']); ?></p>
                <p><strong>Generación:</strong> <?php echo htmlspecialchars($alumno['generacion']); ?></p>
                <p><strong>Número de incidencias:</strong> <?php echo htmlspecialchars($alumno['numero_incidencias']); ?>
                </p>
            </div>

            <!-- Formulario de búsqueda -->
            <form method="GET" action="" class="form-busqueda">
                <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($matricula); ?>">
                <label for="fecha">Buscar por fecha:</label>
                <div class="input-group">
                    <input type="date" name="fecha" id="fecha" value="<?php echo htmlspecialchars($_GET['fecha'] ?? ''); ?>"
                        class="input-fecha">
                    <button type="submit" class="btn-buscar">Buscar</button>
                </div>
            </form>
            <a href="../index.php" class="btn">Volver al panel de inicio</a>



            <h2>Registro de Incidencias</h2>
            <div class="incidencias">
                <?php if (empty($incidencias)): ?>
                    <p>No se encontraron incidencias.</p>
                <?php else: ?>
                    <table id="incidenciasTable">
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
                                        <div class="content-wrapper">
                                            <div class="truncate"><?php echo htmlspecialchars($incidencia['descripcion']); ?></div>
                                        </div>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($incidencia['fecha'])); ?></td>
                                    <td>
                                        <div class="content-wrapper">
                                            <div class="truncate"><?php echo htmlspecialchars($incidencia['observaciones']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-edit"
                                            data-id="<?php echo htmlspecialchars($incidencia['id_incidencia']); ?>"
                                            data-descripcion="<?php echo htmlspecialchars($incidencia['descripcion']); ?>"
                                            data-fecha="<?php echo htmlspecialchars($incidencia['fecha']); ?>"
                                            data-observaciones="<?php echo htmlspecialchars($incidencia['observaciones']); ?>">
                                            Editar
                                        </button>
                                        <button class="btn btn-delete"
                                            onclick="confirmarBorrado(<?php echo htmlspecialchars($incidencia['id_incidencia']); ?>)">
                                            Borrar
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p>El alumno no existe.</p>
        <?php endif; ?>

    </div>


    <!-- Modal de edición -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <span class="close" onclick="cerrarModal('modalEditar')">&times;</span>
            <h2>Editar Incidencia</h2>
            <form id="formEditar" action="actualizar_incidencia_tarjeta.php" method="POST">
                <input type="hidden" name="id_incidencia" id="edit_id_incidencia">
                <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($matricula); ?>">

                <label for="edit_descripcion">Descripción:</label>
                <textarea id="edit_descripcion" name="descripcion" rows="4" required></textarea>

                <label for="edit_fecha">Fecha:</label>
                <input type="date" id="edit_fecha" name="fecha" required>

                <label for="edit_observaciones">Observaciones:</label>
                <textarea id="edit_observaciones" name="observaciones" rows="3"></textarea>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <button type="button" class="btn" onclick="cerrarModal('modalEditar')">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de primera confirmación -->
    <div id="modalConfirmacion1" class="modal">
        <div class="modal-content">
            <h2>Confirmar Eliminación</h2>
            <p>¿Está seguro que desea eliminar esta incidencia?</p>
            <div class="confirmation-buttons">
                <button onclick="mostrarSegundaConfirmacion()" class="btn btn-warning">Sí, continuar</button>
                <button onclick="cerrarModal('modalConfirmacion1')" class="btn">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- Modal de segunda confirmación -->
    <div id="modalConfirmacion2" class="modal">
        <div class="modal-content">
            <h2>Confirmación Final</h2>
            <p>Esta acción no se puede deshacer. ¿Realmente desea eliminar esta incidencia?</p>
            <div class="confirmation-buttons">
                <button onclick="borrarIncidencia()" class="btn btn-delete">Sí, eliminar</button>
                <button onclick="cerrarModal('modalConfirmacion2')" class="btn">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- Formulario oculto para enviar la solicitud de borrado -->
    <form id="formBorrar" method="POST" action="borrar_incidencia.php">
        <input type="hidden" name="id_incidencia" id="id_incidencia_borrar">
        <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($matricula); ?>">
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Configurar los botones de editar
            document.querySelectorAll('.btn-edit').forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    const descripcion = this.dataset.descripcion;
                    const fecha = this.dataset.fecha;
                    const observaciones = this.dataset.observaciones;

                    document.getElementById('edit_id_incidencia').value = id;
                    document.getElementById('edit_descripcion').value = descripcion;
                    document.getElementById('edit_fecha').value = formatDateForInput(fecha);
                    document.getElementById('edit_observaciones').value = observaciones;

                    document.getElementById('modalEditar').style.display = 'block';
                });
            });

            // Funcionalidad para los botones "Ver más"
            document.querySelectorAll('.btn-ver-mas').forEach(button => {
                button.addEventListener('click', function () {
                    const textElement = this.previousElementSibling;
                    textElement.classList.toggle('truncate');
                    textElement.classList.toggle('full-text');
                    this.textContent = textElement.classList.contains('truncate') ? 'Ver más' : 'Ver menos';

                    const cell = this.closest('td');
                    if (textElement.classList.contains('full-text')) {
                        cell.style.maxWidth = 'none';
                    } else {
                        cell.style.maxWidth = '200px';
                    }
                });
            });

            // Cerrar mensaje de éxito después de 3 segundos
            const mensajeExito = document.querySelector('.mensaje-exito');
            if (mensajeExito) {
                setTimeout(() => {
                    mensajeExito.style.display = 'none';
                }, 3000);
            }
        });

        let idIncidenciaActual;

        function confirmarBorrado(id_incidencia) {
            idIncidenciaActual = id_incidencia;
            document.getElementById('modalConfirmacion1').style.display = 'block';
        }

        function mostrarSegundaConfirmacion() {
            cerrarModal('modalConfirmacion1');
            document.getElementById('modalConfirmacion2').style.display = 'block';
        }

        function borrarIncidencia() {
            document.getElementById('id_incidencia_borrar').value = idIncidenciaActual;
            document.getElementById('formBorrar').submit();
        }

        function cerrarModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function formatDateForInput(dateString) {
            if (!dateString) return '';
            const parts = dateString.split('/');
            if (parts.length !== 3) return dateString;
            return `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
        }
    </script>
</body>

</html>