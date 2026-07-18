<?php
class Usuario {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nombre;
    public $correo;
    public $password;
    public $rol;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function verificarLogin($correo) {
        $query = "SELECT id, nombre, correo, password, rol FROM " . $this->table_name . " WHERE correo = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $correo);
        $stmt->execute();
        return $stmt;
    }

    // NUEVA FUNCIÓN: Registrar usuario
    public function registrar() {
        $query = "INSERT INTO " . $this->table_name . " (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, 'empleado')";
        $stmt = $this->conn->prepare($query);

        // Limpiamos solo nombre y correo
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->correo = htmlspecialchars(strip_tags($this->correo));
        
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":correo", $this->correo);
        // Pasamos el password tal cual viene del controlador (ya está encriptado)
        $stmt->bindParam(":password", $this->password); 

        return $stmt->execute();
    }
}
?>