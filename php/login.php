<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logueo de Cuenta</title>
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            
            <h1 class="login-title">Bienvenido</h1>
            <p class="login-subtitle">Inicia sesión en tu cuenta</p>
            
            <form action="validar.php" method="post" class="login-form">
                <div class="form-group">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input 
                        type="email" 
                        class="form-control" 
                        id="correo"
                        name="correo_cl" 
                        placeholder="ejemplo@correo.com"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="contrasena" class="form-label">Contraseña</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        id="contrasena"
                        name="contrasena_cl" 
                        placeholder="••••••••"
                        required
                    >
                </div>
                
                <button type="submit" class="btn-login-form">Ingresar</button>
                
                <!-- Mensaje de error debajo del botón -->
                <?php if(isset($_GET['error']) && $_GET['error'] == 1): ?>
                    <div class="alert alert-danger mt-3" role="alert">
                        <strong>ERROR:</strong> Correo o contraseña incorrectos
                    </div>
                <?php endif; ?>
                
                <div class="register-link">
                    ¿No tienes cuenta? <a href="register.php">Créala aquí</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/bootstrap.min.js"></script>
</body>
</html>