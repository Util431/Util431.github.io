<!--  -->

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Menú Lateral - Gestión de Incidencias de Alumnos</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="../css/menu.css" rel="stylesheet">
</head>

<body> <!-- Fixed: Changed <> to <body> -->
    <div class="sidebar" id="sidebar">
        <h2>Menú</h2>
        <a href="index.php">Inicio</a>
        <div class="menu-item">
            <button class="submenu-btn" onclick="toggleSubmenu(this)">Incidencias</button>
            <ul class="submenu">
                <li><a href="index_ver.php">Ver</a></li>
                <li><a href="index_crear.php">Crear</a></li>
            </ul>
        </div>
        <div class="menu-item">
            <button class="submenu-btn" onclick="toggleSubmenu(this)">Alumnos</button>
            <ul class="submenu">
                <li><a href="indexA.php">Ver</a></li>
            </ul>
        </div>
        <a href="logout.php">
            <button class="logout-btn">Cerrar sesión</button>
        </a>
    </div>

    <button class="toggle-btn" onclick="toggleMenu()">☰</button>


    <script>
        function toggleMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
            document.body.style.marginLeft = sidebar.classList.contains('open') ? '250px' : '0';
        }

        function toggleSubmenu(button) {
            const submenu = button.nextElementSibling;
            submenu.classList.toggle('open');
        }
    </script>
</body>

</html>