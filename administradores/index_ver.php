<?php
// Conectar a la base de datos
include('../conexion/conexion.php');

$search = $_GET['search'] ?? '';

// Consulta modificada para obtener el número correcto de incidencias
$query = "SELECT a.*, COUNT(i.id_incidencia) as total_incidencias 
          FROM alumnos a 
          LEFT JOIN incidencias i ON a.matricula = i.matricula";
if ($search) {
    $query .= " WHERE a.matricula LIKE :search";
}
$query .= " GROUP BY a.matricula";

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
            <h1 id="titulo">VER INCIDENCIAS</h1>
            


            <label class="label" id="searchForm">
                <span class="icon">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="1.25"
                            d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z">
                        </path>
                    </svg>
                </span>
                <input type="text" class="input" id="searchInput" placeholder="Buscar por matrícula" autocomplete="off"
                    value="<?php echo htmlspecialchars($search); ?>" />
                    
            </label>
            <a href="index.php" class="btn-back">Volver a panel de inicio</a>
            
        </div>

        <table>
            <thead>
                <tr>
                    <th>Matrícula</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Número de incidencias</th>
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
                    <td><?php echo htmlspecialchars($alumno['total_incidencias']); ?></td>
                    <td>
                        <div class="button-group">
                            <form action="ver_incidencia.php" method="GET">
                                <input type="hidden" name="matricula"
                                    value="<?php echo htmlspecialchars($alumno['matricula']); ?>">
                                <button type="submit" class="btn">Ver</button>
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
        const url = new URL(window.location.href);
        url.searchParams.set('search', searchValue);

        fetch(url)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTbody = doc.querySelector('tbody');
                if (newTbody) {
                    document.querySelector('tbody').innerHTML = newTbody.innerHTML;
                }
            })
            .catch(error => console.error('Error:', error));
    });
    </script>
</body>

</html>