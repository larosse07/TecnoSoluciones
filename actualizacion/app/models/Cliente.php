<?php
class Cliente {
    private $conn;
    private $table_name = "clientes";

    public $id;
    public $razon_social;
    public $ruc;
    public $contacto;
    public $telefono; // ¡Faltaba declarar esto!
    public $correo;   // ¡Faltaba declarar esto!

    public function __construct($db) {
        $this->conn = $db;
    }

    // Leer todos los clientes
    public function leerTodos() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Leer un solo cliente para editarlo
    public function leerUno() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->razon_social = $row['razon_social'];
            $this->ruc = $row['ruc'];
            $this->contacto = $row['contacto'];
            $this->telefono = $row['telefono'];
            $this->correo = $row['correo'];
        }
    }

    // Crear cliente
    public function crear() {
        $query = "INSERT INTO " . $this->table_name . " (razon_social, ruc, contacto, telefono, correo) VALUES (:razon_social, :ruc, :contacto, :telefono, :correo)";
        $stmt = $this->conn->prepare($query);

        // Seguridad: Limpiar datos
        $this->razon_social=htmlspecialchars(strip_tags($this->razon_social));
        $this->ruc=htmlspecialchars(strip_tags($this->ruc));
        $this->contacto=htmlspecialchars(strip_tags($this->contacto));
        $this->telefono=htmlspecialchars(strip_tags($this->telefono));
        $this->correo=htmlspecialchars(strip_tags($this->correo));

        // Enlazar parámetros
        $stmt->bindParam(":razon_social", $this->razon_social);
        $stmt->bindParam(":ruc", $this->ruc);
        $stmt->bindParam(":contacto", $this->contacto);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":correo", $this->correo);

        return $stmt->execute();
    }

    // Actualizar cliente
    public function actualizar() {
        $query = "UPDATE " . $this->table_name . " SET razon_social = :razon_social, ruc = :ruc, contacto = :contacto, telefono = :telefono, correo = :correo WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->razon_social=htmlspecialchars(strip_tags($this->razon_social));
        $this->id=htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":razon_social", $this->razon_social);
        $stmt->bindParam(":ruc", $this->ruc);
        $stmt->bindParam(":contacto", $this->contacto);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }
}
?>