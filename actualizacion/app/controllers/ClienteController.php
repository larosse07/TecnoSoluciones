<?php
require_once 'app/config/database.php';
require_once 'app/models/Cliente.php';

class ClienteController {
    private $db;
    private $cliente;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->cliente = new Cliente($this->db);
    }

    public function index() {
        $stmt = $this->cliente->leerTodos();
        require_once 'app/views/clientes/index.php';
    }

    // Muestra el formulario para crear
    public function crear() {
        require_once 'app/views/clientes/crear.php';
    }

    // Guarda los datos en la BD
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->cliente->razon_social = $_POST['razon_social'];
            $this->cliente->ruc = $_POST['ruc'];
            $this->cliente->contacto = $_POST['contacto'];
            $this->cliente->telefono = $_POST['telefono'];
            $this->cliente->correo = $_POST['correo'];

            if ($this->cliente->crear()) {
                header("Location: index.php?action=clientes");
            } else {
                echo "Error al crear el cliente.";
            }
        }
    }

    // Muestra el formulario para editar
    public function editar() {
        $this->cliente->id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: ID no encontrado.');
        $this->cliente->leerUno();
        require_once 'app/views/clientes/editar.php';
    }

    // Actualiza los datos en la BD
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->cliente->id = $_POST['id'];
            $this->cliente->razon_social = $_POST['razon_social'];
            $this->cliente->ruc = $_POST['ruc'];
            $this->cliente->contacto = $_POST['contacto'];
            $this->cliente->telefono = $_POST['telefono'];
            $this->cliente->correo = $_POST['correo'];

            if ($this->cliente->actualizar()) {
                header("Location: index.php?action=clientes");
            } else {
                echo "Error al actualizar.";
            }
        }
    }
}
?>