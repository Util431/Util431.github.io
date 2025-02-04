<?php
include('../../conexion/conexion.php');

function getStudentsWithIncidents($conn, $min = null, $max = null, $search = '') {
    $query = "SELECT 
                a.matricula, 
                a.nombre, 
                a.apellidos,
                COUNT(i.id_incidencia) as numero_incidencias
              FROM alumnos a
              INNER JOIN incidencias i ON a.matricula = i.matricula
              WHERE a.matricula LIKE :search
              GROUP BY a.matricula, a.nombre, a.apellidos";
    
    if ($min !== null && $max !== null) {
        $query .= " HAVING COUNT(i.id_incidencia) BETWEEN :min AND :max";
    }
    
    $query .= " ORDER BY numero_incidencias DESC, a.apellidos, a.nombre";

    $stmt = $conn->prepare($query);
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    
    if ($min !== null && $max !== null) {
        $stmt->bindParam(':min', $min, PDO::PARAM_INT);
        $stmt->bindParam(':max', $max, PDO::PARAM_INT);
    }
    
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>