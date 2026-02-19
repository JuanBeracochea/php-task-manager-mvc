<?php
require_once __DIR__ . '/../config/database.php';

class Tarea {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    public function crear($datos) {
        try {
            $sql = "INSERT INTO tareas (titulo, descripcion, estado, fecha_vencimiento, prioridad, id_categoria) 
                    VALUES (:titulo, :descripcion, :estado, :fecha_vencimiento, :prioridad, :id_categoria)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':titulo', $datos['titulo']);
            $stmt->bindParam(':descripcion', $datos['descripcion']);
            $stmt->bindParam(':estado', $datos['estado']);
            $stmt->bindParam(':fecha_vencimiento', $datos['fecha_vencimiento']);
            $stmt->bindParam(':prioridad', $datos['prioridad']);
            $stmt->bindParam(':id_categoria', $datos['id_categoria'], PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function listar($filtros = []) {
        try {
            $sql = "SELECT t.*, c.nombre as categoria_nombre, c.color as categoria_color 
                    FROM tareas t 
                    INNER JOIN categorias c ON t.id_categoria = c.id 
                    WHERE 1=1";
            
            $params = [];

            // Filtro por estado
            if (isset($filtros['estado']) && $filtros['estado'] !== '') {
                $sql .= " AND t.estado = :estado";
                $params[':estado'] = $filtros['estado'];
            }

            // Filtro por categoría
            if (isset($filtros['id_categoria']) && $filtros['id_categoria'] !== '') {
                $sql .= " AND t.id_categoria = :id_categoria";
                $params[':id_categoria'] = $filtros['id_categoria'];
            }

            // Filtro por texto en título
            if (isset($filtros['buscar']) && $filtros['buscar'] !== '') {
                $sql .= " AND t.titulo LIKE :buscar";
                $params[':buscar'] = '%' . $filtros['buscar'] . '%';
            }

            // Filtro por rango de fechas
            if (isset($filtros['fecha_desde']) && $filtros['fecha_desde'] !== '') {
                $sql .= " AND t.fecha_vencimiento >= :fecha_desde";
                $params[':fecha_desde'] = $filtros['fecha_desde'];
            }
            if (isset($filtros['fecha_hasta']) && $filtros['fecha_hasta'] !== '') {
                $sql .= " AND t.fecha_vencimiento <= :fecha_hasta";
                $params[':fecha_hasta'] = $filtros['fecha_hasta'];
            }

            // Ordenamiento
            $ordenamiento = isset($filtros['orden']) ? $filtros['orden'] : 'fecha_creacion';
            $direccion = isset($filtros['direccion']) ? $filtros['direccion'] : 'DESC';
            
            switch($ordenamiento) {
                case 'vencimiento':
                    $sql .= " ORDER BY t.fecha_vencimiento " . $direccion;
                    break;
                case 'prioridad':
                    $sql .= " ORDER BY FIELD(t.prioridad, 'alta', 'media', 'baja') " . $direccion;
                    break;
                default:
                    $sql .= " ORDER BY t.fecha_creacion " . $direccion;
            }

            $stmt = $this->conn->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return [];
        }
    }

    public function obtenerPorId($id) {
        try {
            $sql = "SELECT t.*, c.nombre as categoria_nombre, c.color as categoria_color 
                    FROM tareas t 
                    INNER JOIN categorias c ON t.id_categoria = c.id 
                    WHERE t.id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch(PDOException $e) {
            return null;
        }
    }

    public function editar($id, $datos) {
        try {
            $sql = "UPDATE tareas SET 
                    titulo = :titulo, 
                    descripcion = :descripcion, 
                    estado = :estado, 
                    fecha_vencimiento = :fecha_vencimiento, 
                    prioridad = :prioridad, 
                    id_categoria = :id_categoria 
                    WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':titulo', $datos['titulo']);
            $stmt->bindParam(':descripcion', $datos['descripcion']);
            $stmt->bindParam(':estado', $datos['estado']);
            $stmt->bindParam(':fecha_vencimiento', $datos['fecha_vencimiento']);
            $stmt->bindParam(':prioridad', $datos['prioridad']);
            $stmt->bindParam(':id_categoria', $datos['id_categoria'], PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function eliminar($id) {
        try {
            $sql = "DELETE FROM tareas WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function cambiarEstado($id, $nuevoEstado) {
        try {
            $sql = "UPDATE tareas SET estado = :estado WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':estado', $nuevoEstado);
            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }

    public function estaVencida($fechaVencimiento) {
        if (empty($fechaVencimiento)) return false;
        $hoy = date('Y-m-d');
        return $fechaVencimiento < $hoy;
    }
}
?>