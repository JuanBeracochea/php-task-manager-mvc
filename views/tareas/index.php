<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Gestión de Tareas</h1>
        <a href="index.php?controller=tarea&action=crear" class="btn btn-primary">
            <span class="icon">+</span> Nueva Tarea
        </a>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Filtros -->
    <div class="card filters-card">
        <h3>Filtros</h3>
        <form method="GET" action="index.php" class="filters-form">
            <input type="hidden" name="controller" value="tarea">
            <input type="hidden" name="action" value="index">
            
            <div class="filters-grid">
                <div class="form-group">
                    <label for="buscar">Buscar en título</label>
                    <input type="text" id="buscar" name="buscar" class="form-control" 
                           value="<?php echo htmlspecialchars($filtros['buscar']); ?>"
                           placeholder="Ej: Terminar proyecto">
                </div>

                <div class="form-group">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="form-control">
                        <option value="">Todos</option>
                        <option value="pendiente" <?php echo $filtros['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="completada" <?php echo $filtros['estado'] === 'completada' ? 'selected' : ''; ?>>Completada</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_categoria">Categoría</label>
                    <select id="id_categoria" name="id_categoria" class="form-control">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $filtros['id_categoria'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha_desde">Vencimiento desde</label>
                    <input type="date" id="fecha_desde" name="fecha_desde" class="form-control" 
                           value="<?php echo htmlspecialchars($filtros['fecha_desde']); ?>">
                </div>

                <div class="form-group">
                    <label for="fecha_hasta">Vencimiento hasta</label>
                    <input type="date" id="fecha_hasta" name="fecha_hasta" class="form-control" 
                           value="<?php echo htmlspecialchars($filtros['fecha_hasta']); ?>">
                </div>

                <div class="form-group">
                    <label for="orden">Ordenar por</label>
                    <select id="orden" name="orden" class="form-control">
                        <option value="fecha_creacion" <?php echo $filtros['orden'] === 'fecha_creacion' ? 'selected' : ''; ?>>Fecha creación</option>
                        <option value="vencimiento" <?php echo $filtros['orden'] === 'vencimiento' ? 'selected' : ''; ?>>Vencimiento</option>
                        <option value="prioridad" <?php echo $filtros['orden'] === 'prioridad' ? 'selected' : ''; ?>>Prioridad</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Aplicar Filtros</button>
                <a href="index.php?controller=tarea&action=index" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Lista de tareas -->
    <div class="tasks-grid">
        <?php if (empty($tareas)): ?>
            <div class="empty-state">
                <p>No hay tareas que coincidan con los filtros</p>
            </div>
        <?php else: ?>
            <?php foreach ($tareas as $tarea): ?>
                <?php 
                $vencida = $tarea['estado'] === 'pendiente' && $this->tareaModel->estaVencida($tarea['fecha_vencimiento']);
                $prioridadClass = 'prioridad-' . $tarea['prioridad'];
                ?>
                <div class="task-card <?php echo $tarea['estado']; ?> <?php echo $vencida ? 'vencida' : ''; ?>">
                    <div class="task-header">
                        <span class="badge <?php echo $prioridadClass; ?>"><?php echo ucfirst($tarea['prioridad']); ?></span>
                        <span class="badge badge-categoria" style="background-color: <?php echo htmlspecialchars($tarea['categoria_color']); ?>">
                            <?php echo htmlspecialchars($tarea['categoria_nombre']); ?>
                        </span>
                    </div>

                    <h3 class="task-title">
                        <a href="index.php?controller=tarea&action=detalle&id=<?php echo $tarea['id']; ?>">
                            <?php echo htmlspecialchars($tarea['titulo']); ?>
                        </a>
                    </h3>

                    <p class="task-description">
                        <?php echo htmlspecialchars(substr($tarea['descripcion'], 0, 100)) . (strlen($tarea['descripcion']) > 100 ? '...' : ''); ?>
                    </p>

                    <div class="task-meta">
                        <?php if ($tarea['fecha_vencimiento']): ?>
                            <span class="meta-item <?php echo $vencida ? 'text-danger' : ''; ?>">
                                📅 <?php echo date('d/m/Y', strtotime($tarea['fecha_vencimiento'])); ?>
                                <?php if ($vencida): ?>
                                    <strong>(Vencida)</strong>
                                <?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="task-actions">
                        <?php if ($tarea['estado'] === 'pendiente'): ?>
                            <a href="index.php?controller=tarea&action=cambiarEstado&id=<?php echo $tarea['id']; ?>&estado=completada" 
                               class="btn btn-sm btn-success">✓ Completar</a>
                        <?php else: ?>
                            <a href="index.php?controller=tarea&action=cambiarEstado&id=<?php echo $tarea['id']; ?>&estado=pendiente" 
                               class="btn btn-sm btn-warning">↻ Reabrir</a>
                        <?php endif; ?>
                        
                        <a href="index.php?controller=tarea&action=editar&id=<?php echo $tarea['id']; ?>" 
                           class="btn btn-sm btn-secondary">Editar</a>
                        
                        <a href="index.php?controller=tarea&action=eliminar&id=<?php echo $tarea['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar esta tarea?')">Eliminar</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>