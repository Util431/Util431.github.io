<?php
include('../../conexion/conexion.php');

require_once('../includes/db_queries.php');

$titulo = "Total de Alumnos con Incidencias";
$search = isset($_GET['search']) ? $_GET['search'] : '';
$alumnos = getStudentsWithIncidents($conn, null, null, $search);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/tabla_alumnos.css">
</head>
<body>
    <div class="container animate__animated animate__fadeIn">
        <h1><?php echo htmlspecialchars($titulo); ?></h1>

        <div class="search-container">
            <input 
                type="text" 
                id="searchInput" 
                class="search-input" 
                placeholder="Buscar por matrícula" 
                value="<?php echo htmlspecialchars($search); ?>"
            >
            <a href="../index.php" class="back-button"> Volver al panel de inicio</a>

        </div>

        <?php if (!empty($alumnos)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Número de Incidencias</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="alumnosTableBody">
                    <?php foreach ($alumnos as $alumno): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($alumno['matricula']); ?></td>
                            <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($alumno['apellidos']); ?></td>
                            <td><?php echo $alumno['numero_incidencias']; ?></td>
                            <td>
                                <a href="ver_incidencia.php?matricula=<?php echo urlencode($alumno['matricula']); ?>" 
                                   class="btn-ver">Ver detalles</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-results animate__animated animate__fadeIn">
                <p>No se encontraron alumnos con incidencias.</p>
            </div>
        <?php endif; ?>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const alumnosTableBody = document.getElementById('alumnosTableBody');

        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const searchTerm = this.value;

            searchTimeout = setTimeout(() => {
                fetch(`?search=${encodeURIComponent(searchTerm)}`)
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newTableBody = doc.getElementById('alumnosTableBody');
                        const table = alumnosTableBody.closest('table');
                        const container = table.parentElement;

                        if (newTableBody && newTableBody.children.length > 0) {
                            alumnosTableBody.innerHTML = newTableBody.innerHTML;
                            table.style.display = 'table';
                            const existingNoResults = container.querySelector('.no-results');
                            if (existingNoResults) {
                                existingNoResults.remove();
                            }
                        } else {
                            table.style.display = 'none';
                            if (!container.querySelector('.no-results')) {
                                const noResults = document.createElement('div');
                                noResults.className = 'no-results animate__animated animate__fadeIn';
                                noResults.innerHTML = '<p>No se encontraron alumnos con incidencias.</p>';
                                table.insertAdjacentElement('afterend', noResults);
                            }
                        }
                    });
            }, 300);
        });
    });
    </script>
</body>
</html>