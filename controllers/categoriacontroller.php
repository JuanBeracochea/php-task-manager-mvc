<?php
require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController {
    private $categoriaModel;

    public function __construct() {
        $this->categoriaModel = new Categoria();
    }

    public function index() {
        $categorias = $this->categoriaModel->listar();
        $mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        require_once __DIR__ . '/../views/categorias/index.php';
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre']);
            $color = trim($_POST['color']);

            if (empty($nombre)) {
                header('Location: index.php?controller=categoria&action=crear&error=' . urlencode('El nombre es obligatorio'));
                exit;
            }

            if ($this->categoriaModel->crear($nombre, $color)) {
                header('Location: index.php?controller=categoria&action=index&mensaje=' . urlencode('Categoría creada exitosamente'));
            } else {
                header('Location: index.php?controller=categoria&action=crear&error=' . urlencode('Error al crear la categoría'));
            }
            exit;
        }

        $error = isset($_GET['error']) ? $_GET['error'] : '';
        require_once __DIR__ . '/../views/categorias/crear.php';
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre']);
            $color = trim($_POST['color']);

            if (empty($nombre)) {
                header('Location: index.php?controller=categoria&action=editar&id=' . $id . '&error=' . urlencode('El nombre es obligatorio'));
                exit;
            }

            if ($this->categoriaModel->editar($id, $nombre, $color)) {
                header('Location: index.php?controller=categoria&action=index&mensaje=' . urlencode('Categoría actualizada exitosamente'));
            } else {
                header('Location: index.php?controller=categoria&action=editar&id=' . $id . '&error=' . urlencode('Error al actualizar la categoría'));
            }
            exit;
        }

        $categoria = $this->categoriaModel->obtenerPorId($id);
        if (!$categoria) {
            header('Location: index.php?controller=categoria&action=index&error=' . urlencode('Categoría no encontrada'));
            exit;
        }

        $error = isset($_GET['error']) ? $_GET['error'] : '';
        require_once __DIR__ . '/../views/categorias/editar.php';
    }

    public function eliminar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($this->categoriaModel->eliminar($id)) {
            header('Location: index.php?controller=categoria&action=index&mensaje=' . urlencode('Categoría eliminada exitosamente'));
        } else {
            header('Location: index.php?controller=categoria&action=index&error=' . urlencode('No se puede eliminar la categoría porque tiene tareas asociadas'));
        }
        exit;
    }
}
?>