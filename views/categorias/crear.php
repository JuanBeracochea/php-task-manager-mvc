<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Nueva Categoría</h1>
        <a href="index.php?controller=categoria&action=index" class="btn btn-secondary">
            <span class="icon">←</span> Volver
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="index.php?controller=categoria&action=crear">
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" class="form-control" required 
                       placeholder="Ej: Trabajo, Personal, Estudio">
                <small>El código se generará automáticamente en mayúsculas</small>
            </div>

            <div class="form-group">
                <label for="color">Color</label>
                <input type="color" id="color" name="color" class="form-control-color" value="#3498db">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Crear Categoría</button>
                <a href="index.php?controller=categoria&action=index" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>