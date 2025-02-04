<?php 
session_start();
include('conexion/conexion.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login_type']) && $_POST['login_type'] === 'admin') {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        try {
            $query = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && $password === $user['password']) {         
                $_SESSION['id_usuario'] = $user['id'];
                $_SESSION['es_admin'] = true; // Añadimos esta línea para marcar que es un admin
                header("Location: administradores/index.php");
                exit;
            } else {
                $error = "Correo o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
    // ... (el resto del código para el login de padres se mantiene igual)
}
?>