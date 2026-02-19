<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Editar Categoría</h1>
        <a href="index.php?controller=categoria&action=index" class="btn btn-secondary">
            <span class="icon">←</span> Volver
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="index.php?controller=categoria&action=editar&id=<?php echo $categoria['id']; ?>">
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" class="form-control" required 
                       value="<?php echo htmlspecialchars($categoria['nombre']); ?>">
                <small>Código actual: <code><?php echo htmlspecialchars($categoria['codigo']); ?></code></small>
            </div>

            <div class="form-group">
                <label for="color">Color</label>
                <input type="color" id="color" name="color" class="form-control-color" 
                       value="<?php echo htmlspecialchars($categoria['color']); ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="index.php?controller=categoria&action=index" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>