<?php
session_start();
include('conexion/conexion.php'); // Archivo de conexión a la base de datos

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login_type']) && $_POST['login_type'] === 'admin') {
        // Procesar inicio de sesión para administradores
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        try {
            // Consultar si el usuario existe con ese correo
            $query = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Validar si el usuario existe y la contraseña es correcta
            if ($user && $password === $user['password']) {
                // Iniciar sesión y redirigir
                $_SESSION['id_usuario'] = $user['id'];
                header("Location: administradores/index.php");
                exit;
            } else {
                $error = "Correo o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    } elseif (isset($_GET['matricula'])) {
        $matricula = $_GET['matricula'];

        // Obtener datos del alumno
        $query_alumno = "SELECT * FROM alumnos WHERE matricula = :matricula";
        $stmt_alumno = $pdo->prepare($query_alumno);
        $stmt_alumno->bindParam(':matricula', $matricula);
        $stmt_alumno->execute();
        $alumno = $stmt_alumno->fetch(PDO::FETCH_ASSOC);

        // Obtener incidencias
        $query_incidencias = "SELECT * FROM incidencias WHERE matricula = :matricula";
        $stmt_incidencias = $pdo->prepare($query_incidencias);
        $stmt_incidencias->bindParam(':matricula', $matricula);
        $stmt_incidencias->execute();
        $incidencias = $stmt_incidencias->fetchAll(PDO::FETCH_ASSOC);
    } else {
        echo "No se proporcionó una matrícula válida.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/LOGIN2.css">
    <link rel="stylesheet" href="css/login.css">
    <style>
        .error {
            color: red;
            font-size: 14px;
            position: absolute;
            top: 50px; /* Ajusta la posición para que esté justo debajo del campo de email */
            left: 50%; /* Centrado horizontalmente */
            transform: translateX(-50%) translateY(-20px); /* Centrado horizontal y ajustado verticalmente */
            opacity: 0;
            transition: opacity 0.5s ease, transform 0.5s ease; /* Animación de deslizamiento */
        }

        .flip-card__input {
            position: relative;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="card-switch">
            <label class="switch">
                <input type="checkbox" class="toggle">
                <span class="slider"></span>
                <span class="card-side"></span>
                <div class="flip-card__inner">
                    <!-- Lado Log in (Administradores) -->
                    <div class="flip-card__front">
                        <div class="title">Acceso administrador</div>
                        
                        <?php if ($error): ?>
                            <p class="error" id="error-message-admin"><?php echo htmlspecialchars($error); ?></p>
                        <?php endif; ?>
                        <form class="flip-card__form" action="" method="POST">
                            <input type="hidden" name="login_type" value="admin">
                            <input class="flip-card__input" name="email" placeholder="Email" type="email" required>
                            <input class="flip-card__input" name="password" placeholder="Password" type="password" required>
                            <button class="flip-card__btn">Ingresar</button>
                        </form>
                    </div>

                    <!-- Lado Sign up (Padres) -->
                    <div class="flip-card__back">
                        <div class="title">Acceso padres</div>
                        
                        <?php if ($error): ?>
                            <p class="error" id="error-message-padre"><?php echo htmlspecialchars($error); ?></p>
                        <?php endif; ?>
                        <form class="flip-card__form" action="padres/login_padres.php" method="POST">
                            <input class="flip-card__input" name="matricula" placeholder="Ingrese 14 dígitos" type="text" required maxlength="14">
                            <button class="flip-card__btn">Aceptar</button>
                        </form>
                    </div>
                </div>
            </label>
        </div>
    </div>

    <script>
        // Esperar a que el DOM se cargue
        document.addEventListener("DOMContentLoaded", function () {
            // Obtener el elemento del mensaje de error para administradores
            const errorMessageAdmin = document.getElementById("error-message-admin");
            // Obtener el elemento del mensaje de error para padres
            const errorMessagePadre = document.getElementById("error-message-padre");
            
            // Si existe el mensaje de error para administradores, mostrarlo con animación
            if (errorMessageAdmin) {
                setTimeout(() => {
                    errorMessageAdmin.style.fontSize = "19px";
                    errorMessageAdmin.style.opacity = "1"; // Aparecer con opacidad
                    errorMessageAdmin.style.transform = "translateX(-50%) translateY(0)"; // Deslizar hacia arriba y centrar
                }, 100); 

                setTimeout(() => {
                    errorMessageAdmin.style.opacity = "0"; // Desaparecer con opacidad
                    errorMessageAdmin.style.transform = "translateX(-50%) translateY(-20px)"; // Deslizar hacia arriba y mantener el centrado
                }, 2000); 

                setTimeout(() => {
                    errorMessageAdmin.style.display = "none";
                }, 2500);
            }

            // Si existe el mensaje de error para padres, mostrarlo con animación
            if (errorMessagePadre) {
                setTimeout(() => {
                    errorMessagePadre.style.fontSize = "19px";
                    errorMessagePadre.style.opacity = "1"; // Aparecer con opacidad
                    errorMessagePadre.style.transform = "translateX(-50%) translateY(0)"; // Deslizar hacia arriba y centrar
                }, 100); 

                setTimeout(() => {
                    errorMessagePadre.style.opacity = "0"; // Desaparecer con opacidad
                    errorMessagePadre.style.transform = "translateX(-50%) translateY(-20px)"; // Deslizar hacia arriba y mantener el centrado
                }, 2000); 

                setTimeout(() => {
                    errorMessagePadre.style.display = "none";
                }, 2500);
            }
        });
    </script>

</body>

</html>
