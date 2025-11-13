<?php
session_start();

// Verificar si hay sesión iniciada
if(!isset($_SESSION['correo_cl'])) {
    header("location: login.php");
    exit();
}

require_once 'conexion_db.php';

// Obtener datos del usuario actual
$correo_actual = $_SESSION['correo_cl'];
$consulta = "SELECT * FROM clientes WHERE correo_cl='$correo_actual'";
$resultado = mysqli_query($conexion, $consulta);
$admin = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil Administrador - Litzor</title>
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

        .nav-link i {
            font-size: 2rem;
            color: white;
            transition: color 0.3s;
        }

        .nav-link:hover i {
            color: #fbbf24;
        }

        .profile-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        .profile-icon {
            font-size: 5rem;
            color: #3b82f6;
            text-align: center;
            margin-bottom: 1rem;
        }

        .profile-title {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 2rem;
        }

        .info-row {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-label {
            font-weight: bold;
            color: #6b7280;
        }

        .info-value {
            color: #1f2937;
            font-size: 1.1rem;
        }

        .btn-back {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
            margin-top: 2rem;
            transition: transform 0.2s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            color: white;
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
                                        <a class="nav-link active" href="perfil_admin.php">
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
            
            <div class="profile-card">
                <div class="profile-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                
                <h2 class="profile-title">Perfil del Administrador</h2>

                <?php if ($admin): ?>
                    <div class="info-row">
                        <span class="info-label">ID:</span>
                        <span class="info-value"><?php echo htmlspecialchars($admin['id_cl']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Nombre:</span>
                        <span class="info-value"><?php echo htmlspecialchars($admin['nombre_cl']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Correo:</span>
                        <span class="info-value"><?php echo htmlspecialchars($admin['correo_cl']); ?></span>
                    </div>
                    
                    <div class="info-row" style="border-bottom: none;">
                        <span class="info-label">Contraseña:</span>
                        <span class="info-value">••••••••</span>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        No se pudo cargar la información del perfil.
                    </div>
                <?php endif; ?>

                <div class="text-center">
                    <a href="panel_admin.php" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Ir al Dashboard
                    </a>
                </div>
            </div>

        </div>
    </section>

    <script src="../assets/js/bootstrap.bundle.js"></script>

</body>
</html>
<?php mysqli_close($conexion); ?>