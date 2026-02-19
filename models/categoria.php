<?php
require_once __DIR__ . '/../config/database.php';

class Categoria {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    // Generar código a partir del nombre
    private function generarCodigo($nombre) {
        $codigo = strtoupper($nombre);
        // Remover tildes
        $codigo = str_replace(
            ['Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', 'á', 'é', 'í', 'ó', 'ú', 'ñ'],
            ['A', 'E', 'I', 'O', 'U', 'N', 'a', 'e', 'i', 'o', 'u', 'n'],
            $codigo
        );
        // Remover caracteres especiales
        $codigo = preg_replace('/[^A-Z0-9]/', '_', $codigo);
        return $codigo;
    }

    public function crear($nombre, $color = '#3498db') {
        try {
            $codigo = $this->generarCodigo($nombre);
            $sql = "INSERT INTO categorias (nombre, codigo, color) VALUES (:nombre, :codigo, :color)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':codigo', $codigo);
            $stmt->bindParam(':color', $color);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function listar() {
        try {
            $sql = "SELECT c.*, COUNT(t.id) as total_tareas 
                    FROM categorias c 
                    LEFT JOIN tareas t ON c.id = t.id_categoria 
                    GROUP BY c.id 
                    ORDER BY c.nombre";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }

    public function obtenerPorId($id) {
        try {
            $sql = "SELECT * FROM categorias WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }

    public function editar($id, $nombre, $color = '#3498db') {
        try {
            $codigo = $this->generarCodigo($nombre);
            $sql = "UPDATE categorias SET nombre = :nombre, codigo = :codigo, color = :color WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':codigo', $codigo);
            $stmt->bindParam(':color', $color);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function eliminar($id) {
        try {
            // Verificar si tiene tareas asociadas
            $sql = "SELECT COUNT(*) as total FROM tareas WHERE id_categoria = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();
            
            if ($result['total'] > 0) {
                return false; // No se puede eliminar
            }
            
            $sql = "DELETE FROM categorias WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>