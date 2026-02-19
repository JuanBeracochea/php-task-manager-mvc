<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Editar Tarea</h1>
        <a href="index.php?controller=tarea&action=detalle&id=<?php echo $tarea['id']; ?>" class="btn btn-secondary">
            <span class="icon">←</span> Volver
        </a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="index.php?controller=tarea&action=editar&id=<?php echo $tarea['id']; ?>">
            <div class="form-group">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo" class="form-control" required 
                       value="<?php echo htmlspecialchars($tarea['titulo']); ?>">
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" class="form-control" rows="4"><?php echo htmlspecialchars($tarea['descripcion']); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="id_categoria">Categoría *</label>
                    <select id="id_categoria" name="id_categoria" class="form-control" required>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $tarea['id_categoria'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="prioridad">Prioridad *</label>
                    <select id="prioridad" name="prioridad" class="form-control" required>
                        <option value="baja" <?php echo $tarea['prioridad'] === 'baja' ? 'selected' : ''; ?>>Baja</option>
                        <option value="media" <?php echo $tarea['prioridad'] === 'media' ? 'selected' : ''; ?>>Media</option>
                        <option value="alta" <?php echo $tarea['prioridad'] === 'alta' ? 'selected' : ''; ?>>Alta</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <select id="estado" name="estado" class="form-control" required>
                        <option value="pendiente" <?php echo $tarea['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="completada" <?php echo $tarea['estado'] === 'completada' ? 'selected' : ''; ?>>Completada</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha_vencimiento">Fecha de Vencimiento</label>
                    <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" class="form-control"
                           value="<?php echo $tarea['fecha_vencimiento']; ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="index.php?controller=tarea&action=detalle&id=<?php echo $tarea['id']; ?>" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>