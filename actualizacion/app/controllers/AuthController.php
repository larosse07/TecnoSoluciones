<?php
require_once 'app/config/database.php';
require_once 'app/models/Usuario.php';

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $usuario = new Usuario($db);

            $correo = trim($_POST['correo']);
            $password = $_POST['password'];

            $stmt = $usuario->verificarLogin($correo);
            
            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $row['password'])) {
                    $_SESSION['usuario_id'] = $row['id'];
                    $_SESSION['nombre'] = $row['nombre'];
                    $_SESSION['rol'] = $row['rol']; // GUARDAMOS EL ROL AQUÍ
                    header("Location: index.php?action=dashboard");
                    exit();
                } else {
                    $error = "Contraseña incorrecta.";
                }
            } else {
                $error = "Usuario no encontrado.";
            }
        }
        require_once 'app/views/auth/login.php';
    }

    //Muestra la vista de registro
    public function registro() {
        require_once 'app/views/auth/registro.php';
    }

    //Procesa los datos de registro
    public function guardarRegistro() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $usuario = new Usuario($db);

            $usuario->nombre = trim($_POST['nombre']);
            $usuario->correo = trim($_POST['correo']);
            
            // APLICAMOS EL HASH AQUÍ ANTES DE ENVIARLO AL MODELO
            $password_plana = $_POST['password'];
            $usuario->password = password_hash($password_plana, PASSWORD_DEFAULT);

            if ($usuario->registrar()) {
                // Redirigir al login con mensaje de éxito
                header("Location: index.php?action=login&msg=registrado");
                exit(); // Importante poner exit después de un header
            } else {
                echo "<script>alert('Error al registrar.'); window.history.back();</script>";
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }
}