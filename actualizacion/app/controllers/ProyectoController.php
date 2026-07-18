<?php
require_once 'app/config/database.php';
require_once 'app/models/Proyecto.php';
require_once 'app/models/Cliente.php'; // IMPORTANTE: Necesitamos los clientes para el Select

class ProyectoController {
    private $db;
    private $proyecto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->proyecto = new Proyecto($this->db);
    }

    // Lista los proyectos
    public function index() {
        $stmt = $this->proyecto->leerTodos();
        require_once 'app/views/proyectos/index.php';
    }

    // Muestra el formulario para crear un proyecto
    public function crear() {
        // Necesitamos traer todos los clientes para el <select>
        $cliente = new Cliente($this->db);
        $clientes_stmt = $cliente->leerTodos();
        
        require_once 'app/views/proyectos/crear.php';
    }

    // Guarda el proyecto en la BD
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->proyecto->nombre = $_POST['nombre'];
            $this->proyecto->descripcion = $_POST['descripcion'];
            $this->proyecto->fecha_inicio = $_POST['fecha_inicio'];
            $this->proyecto->fecha_fin = $_POST['fecha_fin'];
            $this->proyecto->estado = $_POST['estado'];
            $this->proyecto->cliente_id = $_POST['cliente_id'];

            if ($this->proyecto->crear()) {
                header("Location: index.php?action=proyectos");
            } else {
                echo "Error al crear el proyecto.";
            }
        }
    }

    // Muestra el formulario para editar
    public function editar() {
        $this->proyecto->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');
        $this->proyecto->leerUno();

        // Cargar clientes para el select
        $cliente = new Cliente($this->db);
        $clientes_stmt = $cliente->leerTodos();

        require_once 'app/views/proyectos/editar.php';
    }

    // Actualiza los datos en la BD
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->proyecto->id = $_POST['id'];
            $this->proyecto->nombre = $_POST['nombre'];
            $this->proyecto->descripcion = $_POST['descripcion'];
            $this->proyecto->fecha_inicio = $_POST['fecha_inicio'];
            $this->proyecto->fecha_fin = $_POST['fecha_fin'];
            $this->proyecto->estado = $_POST['estado'];
            $this->proyecto->cliente_id = $_POST['cliente_id'];

            if ($this->proyecto->actualizar()) {
                header("Location: index.php?action=proyectos");
            } else {
                echo "Error al actualizar el proyecto.";
            }
        }
    }
}
?>