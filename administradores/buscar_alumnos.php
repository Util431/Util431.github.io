<?php
include('../conexion/conexion.php');
header('Content-Type: application/json');

$search = $_GET['search'] ?? '';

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

echo json_encode($alumnos);
?>