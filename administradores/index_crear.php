<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
// Conectar a la base de datos
include('../conexion/conexion.php');

$search = $_GET['search'] ?? '';

// Consultar los datos de los alumnos, incluyendo filtro de búsqueda por matrícula
$query = "SELECT matricula, nombre, apellidos, numero_incidencias FROM Alumnos";
if ($search) {
  $query .= " WHERE matricula LIKE :search";
}
$stmt = $conn->prepare($query);

if ($search) {
  $stmt->bindValue(':search', '%' . $search . '%');
}

$stmt->execute();
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Alumnos e Incidencias</title>
    <link rel="stylesheet" href="../css/ver.css">
</head>

<body>
    <?php include('../includes/menu.php'); ?>

    <div class="container">
        <div class="header-container">
            <h1 id="titulo">AGREGAR INCIDENCIA</h1>

            <label class="label" id="searchForm">
                <span class="icon">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="1.25"d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z">
                        </path>
                    </svg>
                </span>
                <input type="text" class="input" id="searchInput" placeholder="Buscar por matrícula" autocomplete="off"
                    value="<?php echo htmlspecialchars($search); ?>" />
            </label>
            <a href="index.php" class="btn-back">Volver a panel de inicio</a>
        </div>

        <!-- Tabla de alumnos -->
        <table>
            <thead>
                <tr>
                    <th>Matrícula</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Numero incidencias</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($alumnos): ?>
                <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td><?php echo htmlspecialchars($alumno['matricula']); ?></td>
                    <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($alumno['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($alumno['numero_incidencias']); ?></td>
                    <td>
                        <div class="button-group">
                            <form action="crear_incidencia.php" method="GET" style="display:inline;">
                                <input type="hidden" name="matricula"
                                    value="<?php echo htmlspecialchars($alumno['matricula']); ?>">
                                <button type="submit" class="btn">Agregar Incidencia</button>
                            </form>

                        </div>
                    </td>

                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="5">No se encontraron alumnos.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <br>
    </div>
    <script>
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchValue = this.value;

        // Realizar la búsqueda solo si hay texto
        if (searchValue.length > 0) {
            fetch(`buscar_alumnos.php?search=${encodeURIComponent(searchValue)}`)
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('table tbody');
                    tbody.innerHTML = ''; // Limpiar resultados anteriores

                    if (data.length > 0) {
                        data.forEach(alumno => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                            <td>${alumno.matricula}</td>
                            <td>${alumno.nombre}</td>
                            <td>${alumno.apellidos}</td>
                            <td>${alumno.numero_incidencias}</td>
                            <td>
                               <div class="button-group">
                  <form action="crear_incidencia.php" method="GET" style="display:inline;">
                    <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($alumno['matricula']); ?>">
                    <button type="submit" class="btn">Agregar Incidencia</button>
                  </form>

                </div>
                            </td>
                        `;
                            tbody.appendChild(row);
                        });
                    } else {
                        const row = document.createElement('tr');
                        row.innerHTML = '<td colspan="5">No se encontraron alumnos.</td>';
                        tbody.appendChild(row);
                    }
                })
                .catch(error => console.error('Error:', error));
        } else {
            // Si no hay texto, obtener todos los alumnos
            fetch('buscar_alumnos.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('table tbody');
                    tbody.innerHTML = ''; // Limpiar resultados anteriores

                    if (data.length > 0) {
                        data.forEach(alumno => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                            <td>${alumno.matricula}</td>
                            <td>${alumno.nombre}</td>
                            <td>${alumno.apellidos}</td>
                            <td>${alumno.numero_incidencias}</td>
                            <td>
                                <div class="button-group">
                  <form action="crear_incidencia.php" method="GET" style="display:inline;">
                    <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($alumno['matricula']); ?>">
                    <button type="submit" class="btn">Agregar Incidencia</button>
                  </form>

                </div>
                            </td>
                        `;
                            tbody.appendChild(row);
                        });
                    } else {
                        const row = document.createElement('tr');
                        row.innerHTML = '<td colspan="5">No se encontraron alumnos.</td>';
                        tbody.appendChild(row);
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    });
    </script>
</body>

</html>