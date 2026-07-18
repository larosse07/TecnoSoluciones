<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TecnoSoluciones</title>
    <link rel="stylesheet" href="frontend/css/login.css?v=4">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
 
            <div class="login-logo">
                <img src="frontend/images/logo.svg" alt="Logo TecnoSoluciones" width="260" height="70" style="object-fit:contain; margin-bottom:10px;">
                <p>Sistema de gestión</p>
            </div>
 
            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registrado'): ?>
                <div class="success-msg">¡Registro exitoso! Ahora puedes iniciar sesión.</div>
            <?php endif; ?>
 
            <?php if(isset($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
 
            <form action="index.php?action=login" method="POST">
                <div class="input-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="tucorreo@ejemplo.com">
                </div>
                <div class="input-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-login">Ingresar</button>
            </form>
 
            <p style="margin-top: 20px; font-size: 14px; text-align:center; color:rgba(255,255,255,0.45);">
                ¿No tienes cuenta? <a href="index.php?action=registro" style="color:#60a5fa; text-decoration:none; font-weight:bold;">Regístrate aquí</a>
            </p>
        </div>
    </div>
</body>
</html>