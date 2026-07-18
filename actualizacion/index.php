<?php
session_start();

// Si no hay una acción en la URL, por defecto vamos al login
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

switch ($action) {
    // ==========================================
    // 1. RUTAS DE AUTENTICACIÓN Y REGISTRO
    // ==========================================
    case 'login':
        require_once 'app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;

    case 'registro':
        require_once 'app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->registro();
        break;

    case 'guardar_registro':
        require_once 'app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->guardarRegistro();
        break;

    case 'logout':
        require_once 'app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    // ==========================================
    // 2. DASHBOARD PRINCIPAL
    // ==========================================
    case 'dashboard':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/views/dashboard.php';
        break;

    // ==========================================
    // 3. MÓDULO DE CLIENTES (CRUD)
    // ==========================================
    case 'clientes':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/controllers/ClienteController.php';
        $controller = new ClienteController();
        $controller->index();
        break;

    case 'crear_cliente':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/controllers/ClienteController.php';
        $controller = new ClienteController();
        $controller->crear();
        break;

    case 'guardar_cliente':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; } // Seguridad extra
        require_once 'app/controllers/ClienteController.php';
        $controller = new ClienteController();
        $controller->guardar();
        break;

    case 'editar_cliente':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/controllers/ClienteController.php';
        $controller = new ClienteController();
        $controller->editar();
        break;

    case 'actualizar_cliente':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; } // Seguridad extra
        require_once 'app/controllers/ClienteController.php';
        $controller = new ClienteController();
        $controller->actualizar();
        break;

    // ==========================================
    // 4. MÓDULO DE PROYECTOS (CRUD)
    // ==========================================
    case 'proyectos':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/controllers/ProyectoController.php';
        $controller = new ProyectoController();
        $controller->index();
        break;

    case 'crear_proyecto':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/controllers/ProyectoController.php';
        $controller = new ProyectoController();
        $controller->crear();
        break;

    case 'guardar_proyecto':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; } // Seguridad extra
        require_once 'app/controllers/ProyectoController.php';
        $controller = new ProyectoController();
        $controller->guardar();
        break;

    case 'editar_proyecto':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
        require_once 'app/controllers/ProyectoController.php';
        $controller = new ProyectoController();
        $controller->editar();
        break;

    case 'actualizar_proyecto':
        if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; } // Seguridad extra
        require_once 'app/controllers/ProyectoController.php';
        $controller = new ProyectoController();
        $controller->actualizar();
        break;

    // ==========================================
    // 5. MÓDULO DE REPORTES PDF (Solo Admin)
    // ==========================================
    case 'reporte_clientes':
        // Verificamos que esté logueado Y que además sea admin
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') { 
            echo "<script>alert('Acceso denegado: Privilegios insuficientes.'); window.location.href='index.php?action=dashboard';</script>";
            exit; 
        }
        require_once 'app/controllers/ReporteController.php';
        $controller = new ReporteController();
        $controller->generarReporteClientes();
        break;

    case 'reporte_proyectos':
        // Verificamos que esté logueado Y que además sea admin
        if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
            echo "<script>alert('Acceso denegado: Privilegios insuficientes.'); window.location.href='index.php?action=dashboard';</script>";
            exit;
        }
        require_once 'app/controllers/ReporteController.php';
        $controller = new ReporteController();
        $controller->generarReporteProyectos();
        break;
        
    // ==========================================
    // 6. RUTA POR DEFECTO (Error 404)
    // ==========================================
    default:
        echo "<div style='text-align: center; margin-top: 50px; font-family: sans-serif;'>";
        echo "<h1>Error 404</h1>";
        echo "<p>La página que buscas no existe en el sistema.</p>";
        echo "<a href='index.php'>Volver al inicio</a>";
        echo "</div>";
        break;
}
?>