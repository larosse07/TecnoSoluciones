<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - TecnoSoluciones</title>
    <link rel="stylesheet" href="frontend/css/login.css?v=3">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
 
            <div class="login-logo">
                <div class="icon-wrap">
                    <img src="frontend/images/logo.jpg" alt="Logo" width="30" height="30" style="object-fit:cover; border-radius:6px;">
                </div>
                <h2>TecnoSoluciones</h2>
                <p>Crear nueva cuenta</p>
            </div>
 
            <?php if(isset($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
 
            <?php if(isset($success)): ?>
                <div class="success-msg"><?php echo $success; ?></div>
            <?php endif; ?>
 
            <form action="index.php?action=registro" method="POST">
                <div class="input-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required placeholder="Tu nombre">
                </div>
                <div class="input-group">
                    <label>Apellido</label>
                    <input type="text" name="apellido" required placeholder="Tu apellido">
                </div>
                <div class="input-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="tucorreo@ejemplo.com">
                </div>
                <div class="input-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-login">Crear cuenta</button>
            </form>
 
            <p style="margin-top: 20px; font-size: 14px; text-align: center; color: rgba(255,255,255,0.45);">
                ¿Ya tienes cuenta? <a href="index.php?action=login" style="color:#60a5fa; text-decoration:none; font-weight:600;">Inicia sesión aquí</a>
            </p>
 
        </div>
    </div>
</body>
</html>
 