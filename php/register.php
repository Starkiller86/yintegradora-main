<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cuenta</title>
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            
            <h1 class="login-title">Crear Cuenta</h1>
            <p class="login-subtitle">Regístrate para comenzar</p>
            
            <form action="guardar_registro.php" method="post" class="login-form">
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="nombre"
                        name="nombre_cl" 
                        placeholder="Juan Pérez"
                        required
                    >
                </div>
                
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
                
                <button type="submit" class="btn-login-form">Registrarse</button>
                
                <?php if(isset($_GET['error']) && $_GET['error'] == 1): ?>
                    <div class="alert alert-danger mt-3" role="alert">
                        <strong>ERROR:</strong> El correo ya está registrado
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['error']) && $_GET['error'] == 2): ?>
                    <div class="alert alert-danger mt-3" role="alert">
                        <strong>ERROR:</strong> Error al crear la cuenta
                    </div>
                <?php endif; ?>
                
                <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="alert alert-success mt-3" role="alert">
                        <strong>¡Éxito!</strong> Cuenta creada correctamente
                    </div>
                <?php endif; ?>
                
                <div class="register-link">
                    ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/bootstrap.min.js"></script>
</body>
</html>