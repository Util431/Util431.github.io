<?php
// session_start();

// // Verificar si el usuario está autenticado como administrador
// if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true) {
//     header("Location: ../login.php");
//     exit;
// }
include('../conexion/conexion.php');

// Variable to store the newly added student's matricula
$newStudentMatricula = '';

try {
    $search = $_GET['search'] ?? '';
    $query = "SELECT * FROM alumnos";
    if ($search) {
        $query .= " WHERE matricula LIKE :search OR nombre LIKE :search OR apellidos LIKE :search";
    }
    $stmt = $conn->prepare($query);

    if ($search) {
        $stmt->bindValue(':search', '%' . $search . '%');
    }
    $stmt->execute();
    $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error al obtener los datos: " . $e->getMessage();
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $matricula = $_POST['matricula'];
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $turno = $_POST['turno'];
        $especialidad = $_POST['especialidad'];
        $grupo = $_POST['grupo'];
        $generacion = $_POST['generacion'];
        $numero_tutor = strval($_POST['numero_tutor']);

        $sql = "INSERT INTO alumnos (matricula, nombre, apellidos, turno, especialidad, grupo, generacion, numero_tutor)
                VALUES (:matricula, :nombre, :apellidos, :turno, :especialidad, :grupo, :generacion, :numero_tutor)";
        $stmt = $conn->prepare($sql);

        $stmt->bindParam(':matricula', $matricula);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':turno', $turno);
        $stmt->bindParam(':especialidad', $especialidad);
        $stmt->bindParam(':grupo', $grupo);
        $stmt->bindParam(':generacion', $generacion);
        $stmt->bindParam(':numero_tutor', $numero_tutor, PDO::PARAM_STR);

        $stmt->execute();
        
        // Store the new student's matricula
        $newStudentMatricula = $matricula;
        
        // Refresh the students list
        $stmt = $conn->prepare($query);
        if ($search) {
            $stmt->bindValue(':search', '%' . $search . '%');
        }
        $stmt->execute();
        $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        echo "Error al agregar el alumno: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/alumnos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Gestión de Alumnos</title>
</head>
<body>
    <?php include('../includes/menu.php'); ?>

    <?php if ($newStudentMatricula): ?>
    <div id="successMessage" class="success-message">
        <span class="success-icon">✓</span>
        <span>Alumno agregado exitosamente</span>
    </div>
    <?php endif; ?>

    <div class="container">
        <h1 id="titulo">Gestión de Alumnos</h1>
        
        <div class="actions-container">
            <button id="openModal" class="btn-primary">
                <span>➕</span> Agregar Alumno
            </button>
            
            <form method="GET" action="indexA.php" id="searchForm">
                <input 
                    type="text" 
                    name="search" 
                    id="searchInput" 
                    placeholder="Buscar por matrícula, nombre o apellidos"
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <button type="submit">Buscar</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Turno</th>
                        <th>Especialidad</th>
                        <th>Grupo</th>
                        <th>Generación</th>
                        <th>Número de tutor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($alumnos): ?>
                        <?php foreach ($alumnos as $alumno): ?>
                            <tr class="<?php echo $alumno['matricula'] === $newStudentMatricula ? 'new-student' : ''; ?>">
                                <td><?php echo htmlspecialchars($alumno['matricula']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['apellidos']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['turno']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['especialidad']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['grupo']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['generacion']); ?></td>
                                <td><?php echo htmlspecialchars($alumno['numero_tutor']); ?></td>
                                <td>
                                    <a href="editar_alumnos.php?matricula=<?php echo urlencode($alumno['matricula']); ?>" 
                                       class="btn-edit">
                                        Editar  
                                    </a>
                                    <div class="butn-edit">
                            <form action="crear_incidencia2.php" method="GET">
                                <input type="hidden" name="matricula"
                                    value="<?php echo htmlspecialchars($alumno['matricula']); ?>">
                                <button type="submit" class="btn-edit">Agregar Incidencia</button>
                            </form>

                        </div>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="no-results">No se encontraron alumnos.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para agregar un alumno -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Agregar Nuevo Alumno</h2>
            <form method="POST" action="indexA.php" id="alumnoForm">
                <div class="form-group">
                    <label for="matricula">Matrícula:</label>
                    <input type="text" name="matricula" id="matricula" required maxlength="14" 
                           placeholder="Número de matrícula">
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" name="nombre" id="nombre" required placeholder="Nombre(s)">
                </div>

                <div class="form-group">
                    <label for="apellidos">Apellidos:</label>
                    <input type="text" name="apellidos" id="apellidos" required placeholder="Apellidos">
                </div>

                <div class="form-group">
                    <label for="turno">Turno:</label>
                    <select name="turno" id="turno" required>
                        <option value="">Seleccione un turno</option>
                        <option value="matutino">Matutino</option>
                        <option value="vespertino">Vespertino</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="especialidad">Especialidad:</label>
                    <select name="especialidad" id="especialidad" required>
                        <option value="">Seleccione una especialidad</option>
                        <option value="Laboratorio Clinico">Laboratorio Clínico</option>
                        <option value="Mecanica Industrial">Mecánica Industrial</option>
                        <option value="Logistica">Logística</option>
                        <option value="Programacion">Programación</option>
                        <option value="Soporte y Mantenimiento">Soporte y Mantenimiento</option>
                        <option value="Ciberseguridad">Ciberseguridad</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="grupo">Grupo:</label>
                    <select name="grupo" id="grupo" required>
                        <option value="">Seleccione un grupo</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="generacion">Generación:</label>
                    <input type="text" name="generacion" id="generacion" required placeholder="Generación">
                </div>

                <div class="form-group">
                    <label for="numero_tutor">Número de tutor:</label>
                    <input type="tel" name="numero_tutor" id="numero_tutor" required maxlength="10" 
                           pattern="[0-9]{10}" placeholder="Número de celular (10 dígitos)" 
                           title="Por favor ingrese un número de 10 dígitos">
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-submit">Guardar Alumno</button>
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById("myModal");
        const openBtn = document.getElementById("openModal");
        const closeBtn = document.querySelector(".close");
        const cancelBtn = document.querySelector(".btn-cancel");

        function openModal() {
            modal.style.display = "block";
            document.body.style.overflow = "hidden";
        }

        function closeModal() {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }

        openBtn.addEventListener("click", openModal);
        closeBtn.addEventListener("click", closeModal);
        cancelBtn.addEventListener("click", closeModal);

        // Close modal when clicking outside
        window.addEventListener("click", (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        // Success message handling
        const successMessage = document.getElementById('successMessage');
        if (successMessage) {
            setTimeout(() => {
                successMessage.classList.add('hiding');
                setTimeout(() => {
                    successMessage.remove();
                }, 300);
            }, 3000);
        }

        // Form validation
        const form = document.getElementById("alumnoForm");
        form.addEventListener("submit", (e) => {
            const matricula = document.getElementById("matricula").value;
            const numeroTutor = document.getElementById("numero_tutor").value;

            if (!/^\d{10}$/.test(numeroTutor)) {
                e.preventDefault();
                alert("El número de tutor debe contener exactamente 10 dígitos");
            }
        });

        // Prevent modal close on form submit if there are validation errors
        form.addEventListener("invalid", (e) => {
            e.preventDefault();
        }, true);

        // Scroll to newly added student
        <?php if ($newStudentMatricula): ?>
        const newStudent = document.querySelector('.new-student');
        if (newStudent) {
            newStudent.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        <?php endif; ?>
    </script>
</body>
</html>