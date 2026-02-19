<?php
require_once __DIR__ . '/../models/Tarea.php';
require_once __DIR__ . '/../models/Categoria.php';

class TareaController {
    private $tareaModel;
    private $categoriaModel;

    public function __construct() {
        $this->tareaModel = new Tarea();
        $this->categoriaModel = new Categoria();
    }

    public function index() {
        // Obtener filtros
        $filtros = [
            'estado' => isset($_GET['estado']) ? $_GET['estado'] : '',
            'id_categoria' => isset($_GET['id_categoria']) ? $_GET['id_categoria'] : '',
            'buscar' => isset($_GET['buscar']) ? $_GET['buscar'] : '',
            'fecha_desde' => isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '',
            'fecha_hasta' => isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '',
            'orden' => isset($_GET['orden']) ? $_GET['orden'] : 'fecha_creacion',
            'direccion' => isset($_GET['direccion']) ? $_GET['direccion'] : 'DESC'
        ];

        $tareas = $this->tareaModel->listar($filtros);
        $categorias = $this->categoriaModel->listar();
        $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        
        require_once __DIR__ . '/../views/tareas/index.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'titulo' => trim($_POST['titulo']),
                'descripcion' => trim($_POST['descripcion']),
                'estado' => $_POST['estado'],
                'fecha_vencimiento' => !empty($_POST['fecha_vencimiento']) ? $_POST['fecha_vencimiento'] : null,
                'prioridad' => $_POST['prioridad'],
                'id_categoria' => (int)$_POST['id_categoria']
            ];

            if (empty($datos['titulo'])) {
                header('Location: index.php?controller=tarea&action=crear&error=' . urlencode('El título es obligatorio'));
                exit;
            }

            if ($this->tareaModel->crear($datos)) {
                header('Location: index.php?controller=tarea&action=index&mensaje=' . urlencode('Tarea creada exitosamente'));
            } else {
                header('Location: index.php?controller=tarea&action=crear&error=' . urlencode('Error al crear la tarea'));
            }
            exit;
        }

        $categorias = $this->categoriaModel->listar();
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        require_once __DIR__ . '/../views/tareas/crear.php';
    }

    public function detalle() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $tarea = $this->tareaModel->obtenerPorId($id);

        if (!$tarea) {
            header('Location: index.php?controller=tarea&action=index&error=' . urlencode('Tarea no encontrada'));
            exit;
        }

        require_once __DIR__ . '/../views/tareas/detalle.php';
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'titulo' => trim($_POST['titulo']),
                'descripcion' => trim($_POST['descripcion']),
                'estado' => $_POST['estado'],
                'fecha_vencimiento' => !empty($_POST['fecha_vencimiento']) ? $_POST['fecha_vencimiento'] : null,
                'prioridad' => $_POST['prioridad'],
                'id_categoria' => (int)$_POST['id_categoria']
            ];

            if (empty($datos['titulo'])) {
                header('Location: index.php?controller=tarea&action=editar&id=' . $id . '&error=' . urlencode('El título es obligatorio'));
                exit;
            }

            if ($this->tareaModel->editar($id, $datos)) {
                header('Location: index.php?controller=tarea&action=index&mensaje=' . urlencode('Tarea actualizada exitosamente'));
            } else {
                header('Location: index.php?controller=tarea&action=editar&id=' . $id . '&error=' . urlencode('Error al actualizar la tarea'));
            }
            exit;
        }

        $tarea = $this->tareaModel->obtenerPorId($id);
        if (!$tarea) {
            header('Location: index.php?controller=tarea&action=index&error=' . urlencode('Tarea no encontrada'));
            exit;
        }

        $categorias = $this->categoriaModel->listar();
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        require_once __DIR__ . '/../views/tareas/editar.php';
    }

    public function eliminar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($this->tareaModel->eliminar($id)) {
            header('Location: index.php?controller=tarea&action=index&mensaje=' . urlencode('Tarea eliminada exitosamente'));
        } else {
            header('Location: index.php?controller=tarea&action=index&error=' . urlencode('Error al eliminar la tarea'));
        }
        exit;
    }

    public function cambiarEstado() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $estado = isset($_GET['estado']) ? $_GET['estado'] : '';

        if (in_array($estado, ['pendiente', 'completada'])) {
            if ($this->tareaModel->cambiarEstado($id, $estado)) {
                header('Location: index.php?controller=tarea&action=index&mensaje=' . urlencode('Estado actualizado exitosamente'));
            } else {
                header('Location: index.php?controller=tarea&action=index&error=' . urlencode('Error al cambiar el estado'));
            }
        }
        exit;
    }
}
?>