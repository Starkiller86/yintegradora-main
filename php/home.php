<?php
session_start();

// Verificar si hay sesión iniciada
if(!isset($_SESSION['correo_cl'])) {
    header("location: login.php");
    exit();
}

$nombre_usuario = $_SESSION['nombre_cl'] ?? 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Litzor</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="shorcut icon" href="../assets/img/logo-wout-bg.png">
    <style>
        body {
            background: linear-gradient(135deg, #746de3ff 0%, #746de3ff 100%);
            min-height: 100vh;
            padding-top: 80px; 
        }

        #navSection {
            background-color: #1e293b;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo img {
            height: 50px;
            margin-left: 2rem;
        }

        .nav-link {
            color: white !important;
            font-size: 1.1rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #fbbf24 !important;
        }

        .nav-link i {
            font-size: 2rem;
        }

        .welcome-section {
            padding: 4rem 0;
        }

        .welcome-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .welcome-text {
            font-size: 1.2rem;
            color: #6b7280;
            margin-bottom: 2rem;
        }

        .btn-dashboard {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-size: 1.1rem;
            display: inline-block;
            transition: transform 0.2s;
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            color: white;
        }

        .empty-state {
            padding: 2rem;
            background: #f3f4f6;
            border-radius: 15px;
            margin-top: 2rem;
        }

        .empty-icon {
            font-size: 4rem;
            color: #9ca3af;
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

    <section class="welcome-section">
        <div class="container">
            <div class="welcome-card">
                <h1 class="welcome-title">¡BIENVENID@ <?php echo strtoupper($nombre_usuario); ?>!</h1>
                <p class="welcome-text">Gestiona tus eventos de manera eficiente</p>
                
                <a href="panel_admin.php" class="btn-dashboard">
                    Ir al Dashboard
                </a>
                
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <p class="mt-3 mb-0">No tienes ningún evento activo</p>
                </div>
            </div>
        </div>
    </section>

    <script src="../assets/js/bootstrap.bundle.js"></script>

</body>
</html>