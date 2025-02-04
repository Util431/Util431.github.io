<?php
include('../conexion/conexion.php');

function getIncidentRangeCount($conn, $min, $max) {
    $query = "SELECT COUNT(DISTINCT matricula) as total
              FROM (
                  SELECT matricula, COUNT(*) as incident_count
                  FROM incidencias
                  GROUP BY matricula
                  HAVING COUNT(*) BETWEEN :min AND :max
              ) as counts";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':min', $min, PDO::PARAM_INT);
    $stmt->bindParam(':max', $max, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchColumn();
}

function getTotalStudentsWithIncidents($conn) {
    $query = "SELECT COUNT(DISTINCT matricula) as total FROM incidencias";
    return $conn->query($query)->fetchColumn();
}
?>