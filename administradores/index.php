<?php
include('../conexion/conexion.php');
require_once('includes/dashboard_queries.php');

// Obtener datos reales de incidencias
$totalAlumnos = getTotalStudentsWithIncidents($conn);
$alumnos1a5 = getIncidentRangeCount($conn, 1, 5);
$alumnos6a10 = getIncidentRangeCount($conn, 6, 10);
$alumnos11a15 = getIncidentRangeCount($conn, 11, 15);
$alumnos16a20 = getIncidentRangeCount($conn, 16, 20);
$alumnos21a30 = getIncidentRangeCount($conn, 21, 30);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Gestión de Incidencias</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <?php include('../includes/menu.php'); ?>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Panel de Administración</h1>
            <p class="dashboard-subtitle">Sistema de Gestión de Incidencias</p>
            <br>
            <p class="dashboard-subtitle">En este inicio pueden ver la cantidad de alumnos por rango de incidencias</p>
        </div>

        <div class="cards-grid">
            <a href="tarjetas/alumnos_total.php" class="card total-card">
                <div class="card-content">
                    <div class="card-icon">👥</div>
                    <h2>Total Alumnos con Incidencias</h2>
                    <p class="card-number"><?php echo $totalAlumnos; ?></p>
                </div>
                <div class="card-footer">
                    <span>Ver detalles →</span>
                </div>
            </a>

            <a href="tarjetas/alumnos_1_5.php" class="card low-card">
                <div class="card-content">
                    <div class="card-icon">📊</div>
                    <h2>Alumnos que tienen de 1 a 5 incidencias</h2>
                    <p class="card-number"><?php echo $alumnos1a5; ?></p>
                </div>
                <div class="card-footer">
                    <span>Ver detalles →</span>
                </div>
            </a>

            <a href="tarjetas/alumnos_6_10.php" class="card medium-card">
                <div class="card-content">
                    <div class="card-icon">📈</div>
                    <h2>Alumnos que tienen de 6 a 10 incidencias</h2>
                    <p class="card-number"><?php echo $alumnos6a10; ?></p>
                </div>
                <div class="card-footer">
                    <span>Ver detalles →</span>
                </div>
            </a>

            <a href="tarjetas/alumnos_11_15.php" class="card high-card">
                <div class="card-content">
                    <div class="card-icon">⚠️</div>
                    <h2>Alumnos que tienen de 11 a 15 incidencias</h2>
                    <p class="card-number"><?php echo $alumnos11a15; ?></p>
                </div>
                <div class="card-footer">
                    <span>Ver detalles →</span>
                </div>
            </a>

            <a href="tarjetas/alumnos_16_20.php" class="card critical-card">
                <div class="card-content">
                    <div class="card-icon">🚨</div>
                    <h2>Alumnos que tienen de 16 a 20 incidencias</h2>
                    <p class="card-number"><?php echo $alumnos16a20; ?></p>
                </div>
                <div class="card-footer">
                    <span>Ver detalles →</span>
                </div>
            </a>

            <a href="tarjetas/alumnos_21_30.php" class="card severe-card">
                <div class="card-content">
                    <div class="card-icon">⛔</div>
                    <h2>Alumnos que tienen de 21 a más incidencias</h2>
                    <p class="card-number"><?php echo $alumnos21a30; ?></p>
                </div>
                <div class="card-footer">
                    <span>Ver detalles →</span>
                </div>
            </a>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.card');
        
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('card-visible');
            }, index * 100);
        });

        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('card-hover');
            });

            card.addEventListener('mouseleave', () => {
                card.classList.remove('card-hover');
            });
        });
    });
    </script>
</body>
</html>