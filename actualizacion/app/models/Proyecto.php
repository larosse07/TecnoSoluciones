<?php
class Proyecto {
    private $conn;
    private $table_name = "proyectos";

    public $id;
    public $nombre;
    public $descripcion;
    public $fecha_inicio;
    public $fecha_fin;
    public $estado;
    public $cliente_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Leer todos los proyectos (con el nombre del cliente gracias a LEFT JOIN)
    public function leerTodos() {
        $query = "SELECT p.*, c.razon_social as cliente 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN clientes c ON p.cliente_id = c.id
                  ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear proyecto
    public function crear() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, descripcion, fecha_inicio, fecha_fin, estado, cliente_id) 
                  VALUES (:nombre, :descripcion, :fecha_inicio, :fecha_fin, :estado, :cliente_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", htmlspecialchars(strip_tags($this->nombre)));
        $stmt->bindParam(":descripcion", htmlspecialchars(strip_tags($this->descripcion)));
        $stmt->bindParam(":fecha_inicio", htmlspecialchars(strip_tags($this->fecha_inicio)));
        $stmt->bindParam(":fecha_fin", htmlspecialchars(strip_tags($this->fecha_fin)));
        $stmt->bindParam(":estado", htmlspecialchars(strip_tags($this->estado)));
        $stmt->bindParam(":cliente_id", htmlspecialchars(strip_tags($this->cliente_id)));

        return $stmt->execute();
    }
    
    // Leer un solo proyecto para editarlo
    public function leerUno() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->nombre = $row['nombre'];
            $this->descripcion = $row['descripcion'];
            $this->fecha_inicio = $row['fecha_inicio'];
            $this->fecha_fin = $row['fecha_fin'];
            $this->estado = $row['estado'];
            $this->cliente_id = $row['cliente_id'];
        }
    }

    // Actualizar proyecto
    public function actualizar() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre = :nombre, descripcion = :descripcion, fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin, estado = :estado, cliente_id = :cliente_id 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", htmlspecialchars(strip_tags($this->nombre)));
        $stmt->bindParam(":descripcion", htmlspecialchars(strip_tags($this->descripcion)));
        $stmt->bindParam(":fecha_inicio", htmlspecialchars(strip_tags($this->fecha_inicio)));
        $stmt->bindParam(":fecha_fin", htmlspecialchars(strip_tags($this->fecha_fin)));
        $stmt->bindParam(":estado", htmlspecialchars(strip_tags($this->estado)));
        $stmt->bindParam(":cliente_id", htmlspecialchars(strip_tags($this->cliente_id)));
        $stmt->bindParam(":id", htmlspecialchars(strip_tags($this->id)));

        return $stmt->execute();
    }
}
?>