<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Gestión de Categorías</h1>
        <a href="index.php?controller=categoria&action=crear" class="btn btn-primary">
            <span class="icon">+</span> Nueva Categoría
        </a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Color</th>
                    <th>Nombre</th>
                    <th>Código</th>
                    <th>Tareas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categorias)): ?>
                    <tr>
                        <td colspan="5" class="text-center">No hay categorías registradas</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td>
                                <div class="color-box" style="background-color: <?php echo htmlspecialchars($cat['color']); ?>"></div>
                            </td>
                            <td><?php echo htmlspecialchars($cat['nombre']); ?></td>
                            <td><code><?php echo htmlspecialchars($cat['codigo']); ?></code></td>
                            <td><?php echo $cat['total_tareas']; ?></td>
                            <td>
                                <a href="index.php?controller=categoria&action=editar&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                                <a href="index.php?controller=categoria&action=eliminar&id=<?php echo $cat['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Está seguro de eliminar esta categoría?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>