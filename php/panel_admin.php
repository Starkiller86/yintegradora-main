<?php
session_start();

if(!isset($_SESSION['correo_cl'])) {
    header("location: login.php");
    exit();
}

require_once 'conexion_db.php';

// Obtener datos del dashboard
try {
    $stmt = mysqli_query($conexion, "SHOW TABLES LIKE 'eventos'");
    $tablaExiste = mysqli_num_rows($stmt) > 0;
    
    if ($tablaExiste) {
        // Contar eventos creados
        $result = mysqli_query($conexion, "SELECT COUNT(*) as total FROM eventos");
        $row = mysqli_fetch_assoc($result);
        $eventosCreados = $row['total'];
        
        // Contar total de asistentes
        $result = mysqli_query($conexion, "SELECT SUM(num_asistentes) as total FROM eventos");
        $row = mysqli_fetch_assoc($result);
        $personasAsistentes = $row['total'] ?? 0;
        
        // Obtener datos para la gráfica (Últimos 30 días)
        // Eventos creados por día
        $query = "SELECT DATE(fecha_creacion) as fecha, COUNT(*) as total_eventos
                  FROM eventos
                  WHERE fecha_creacion >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                  GROUP BY DATE(fecha_creacion)
                  ORDER BY fecha";
        $result = mysqli_query($conexion, $query);
        
        $labels = [];
        $eventosData = [];
        
        while($row = mysqli_fetch_assoc($result)) {
            $labels[] = date('d/m', strtotime($row['fecha']));
            $eventosData[] = $row['total_eventos'];
        }
        
        // Asistentes por día
        $query = "SELECT DATE(fecha_creacion) as fecha, SUM(num_asistentes) as total_asistentes
                  FROM eventos
                  WHERE fecha_creacion >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                  GROUP BY DATE(fecha_creacion)
                  ORDER BY fecha";
        $result = mysqli_query($conexion, $query);
        
        $asistentesData = [];
        while($row = mysqli_fetch_assoc($result)) {
            $asistentesData[] = $row['total_asistentes'];
        }
        
    } else {
        // Datos de ejemplo mejorados
        $eventosCreados = 45;
        $personasAsistentes = 1250;
        
        // Generar datos de ejemplo más realistas
        $labels = [];
        $eventosData = [];
        $asistentesData = [];
        
        for($i = 29; $i >= 0; $i--) {
            $fecha = date('d/m', strtotime("-$i days"));
            $labels[] = $fecha;
            $eventosData[] = rand(1, 5); // 1-5 eventos por día
            $asistentesData[] = rand(20, 80); // 20-80 asistentes por día
        }
    }
    
} catch(Exception $e) {
    // Datos de ejemplo en caso de error
    $eventosCreados = 45;
    $personasAsistentes = 1250;
    
    $labels = [];
    $eventosData = [];
    $asistentesData = [];
    
    for($i = 29; $i >= 0; $i--) {
        $fecha = date('d/m', strtotime("-$i days"));
        $labels[] = $fecha;
        $eventosData[] = rand(1, 5);
        $asistentesData[] = rand(20, 80);
    }
}

$labelsJSON = json_encode($labels);
$eventosJSON = json_encode($eventosData);
$asistentesJSON = json_encode($asistentesData);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Litzor</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="shorcut icon" href="../assets/img/logo-wout-bg.png">
    <style>
        body {
            background: linear-gradient(135deg, #746de3ff 0%, #5a52d5 100%);
            min-height: 100vh;
            padding-top: 80px; 
        }

        #navSection {
            background-color: #1e293b;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .logo img {
            height: 50px;
            margin-left: 2rem;
        }

        .nav-link i {
            font-size: 2rem;
            color: white;
            transition: color 0.3s;
        }

        .nav-link:hover i {
            color: #fbbf24;
        }

        .stat-card {
            background: linear-gradient(135deg, #a7f3d0 0%, #6ee7b7 100%);
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: bold;
            color: #1f2937;
        }

        .stat-label {
            font-size: 1.2rem;
            color: #374151;
        }

        .chart-container {
            background: white;
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .chart-title {
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 2rem;
            color: #1f2937;
        }

        canvas {
            max-height: 400px;
        }

        .legend-container {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .legend-color {
            width: 30px;
            height: 30px;
            border-radius: 4px;
        }

        .legend-label {
            font-size: 1.1rem;
            font-weight: 500;
        }

        .chart-subtitle {
            text-align: center;
            color: #6b7280;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <header id="navSection">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-6">
                    <div class="logo">
                        <a href="../index.html" class="navbar-brand">
                            <img src="../assets/img/logo-wout-bg.png" alt="Litzor Logo">
                        </a>
                    </div>
                </div>
                <div class="col-6">
                    <nav class="navbar navbar-expand-lg">
                        <div class="container-fluid">
                            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#movileNav">
                                <i class="bi bi-list text-white fs-1"></i>
                            </button>

                            <div class="navbar-collapse justify-content-end collapse" id="movileNav">
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link" href="home.php">
                                            <i class="bi bi-house"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="perfil_admin.php">
                                            <i class="bi bi-person-circle"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="logout.php">
                                            <i class="bi bi-box-arrow-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            
            <!-- Tarjetas de estadísticas -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="stat-label">Eventos creados:</span>
                                <div class="stat-number"><?php echo $eventosCreados; ?></div>
                            </div>
                            <i class="bi bi-calendar-event" style="font-size: 4rem; color: #059669;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="stat-label">Personas asistentes:</span>
                                <div class="stat-number"><?php echo $personasAsistentes; ?></div>
                            </div>
                            <i class="bi bi-people-fill" style="font-size: 4rem; color: #059669;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráfica -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-container">
                        <h2 class="chart-title">Actividad de los Últimos 30 Días</h2>
                        <canvas id="chartEventos"></canvas>
                        
                        <div class="legend-container">
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #f59e0b;"></div>
                                <span class="legend-label">Eventos Creados</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: #3b82f6;"></div>
                                <span class="legend-label">Personas Asistentes</span>
                            </div>
                        </div>
                        <p class="chart-subtitle">Visualiza el crecimiento de tu plataforma día a día</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script src="../assets/js/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = <?php echo $labelsJSON; ?>;
        const eventosData = <?php echo $eventosJSON; ?>;
        const asistentesData = <?php echo $asistentesJSON; ?>;

        const ctx = document.getElementById('chartEventos').getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Eventos Creados',
                    data: eventosData,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    yAxisID: 'y'
                }, {
                    label: 'Personas Asistentes',
                    data: asistentesData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y;
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Eventos',
                            color: '#f59e0b',
                            font: {
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: '#e5e7eb'
                        },
                        ticks: {
                            stepSize: 1
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Asistentes',
                            color: '#3b82f6',
                            font: {
                                weight: 'bold'
                            }
                        },
                        grid: {
                            drawOnChartArea: false,
                        }
                    },
                    x: {
                        grid: {
                            color: '#f3f4f6'
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
<?php mysqli_close($conexion); ?>