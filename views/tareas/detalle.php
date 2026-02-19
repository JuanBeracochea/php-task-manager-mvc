<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Detalle de Tarea</h1>
        <div>
            <a href="index.php?controller=tarea&action=editar&id=<?php echo $tarea['id']; ?>" class="btn btn-primary">Editar</a>
            <a href="index.php?controller=tarea&action=index" class="btn btn-secondary">Volver</a>
        </div>
    </div>

    <div class="card">
        <div class="detail-grid">
            <div class="detail-section">
                <h2><?php echo htmlspecialchars($tarea['titulo']); ?></h2>
                
                <div class="badges-group">
                    <span class="badge prioridad-<?php echo $tarea['prioridad']; ?>">
                        <?php echo ucfirst($tarea['prioridad']); ?>
                    </span>
                    <span class="badge badge-<?php echo $tarea['estado']; ?>">
                        <?php echo ucfirst($tarea['estado']); ?>
                    </span>
                    <span class="badge badge-categoria" style="background-color: <?php echo htmlspecialchars($tarea['categoria_color']); ?>">
                        <?php echo htmlspecialchars($tarea['categoria_nombre']); ?>
                    </span>
                </div>
            </div>

            <div class="detail-section">
                <h3>Descripción</h3>
                <p class="description-text">
                    <?php echo nl2br(htmlspecialchars($tarea['descripcion'])); ?>
                </p>
            </div>

            <div class="detail-section">
                <h3>Información</h3>
                <dl class="detail-list">
                    <dt>Fecha de Creación:</dt>
                    <dd><?php echo date('d/m/Y H:i', strtotime($tarea['fecha_creacion'])); ?></dd>

                    <?php if ($tarea['fecha_vencimiento']): ?>
                        <dt>Fecha de Vencimiento:</dt>
                        <dd>
                            <?php 
                            echo date('d/m/Y', strtotime($tarea['fecha_vencimiento']));
                            $tareaModel = new Tarea();
                            if ($tarea['estado'] === 'pendiente' && $tareaModel->estaVencida($tarea['fecha_vencimiento'])): 
                            ?>
                                <span class="text-danger"><strong>(Vencida)</strong></span>
                            <?php endif; ?>
                        </dd>
                    <?php else: ?>
                        <dt>Fecha de Vencimiento:</dt>
                        <dd><em>Sin fecha de vencimiento</em></dd>
                    <?php endif; ?>

                    <dt>Categoría:</dt>
                    <dd>
                        <span style="color: <?php echo htmlspecialchars($tarea['categoria_color']); ?>">●</span>
                        <?php echo htmlspecialchars($tarea['categoria_nombre']); ?>
                    </dd>

                    <dt>Prioridad:</dt>
                    <dd><?php echo ucfirst($tarea['prioridad']); ?></dd>

                    <dt>Estado:</dt>
                    <dd><?php echo ucfirst($tarea['estado']); ?></dd>
                </dl>
            </div>

            <div class="detail-actions">
                <?php if ($tarea['estado'] === 'pendiente'): ?>
                    <a href="index.php?controller=tarea&action=cambiarEstado&id=<?php echo $tarea['id']; ?>&estado=completada" 
                       class="btn btn-success">✓ Marcar como Completada</a>
                <?php else: ?>
                    <a href="index.php?controller=tarea&action=cambiarEstado&id=<?php echo $tarea['id']; ?>&estado=pendiente" 
                       class="btn btn-warning">↻ Reabrir Tarea</a>
                <?php endif; ?>
                
                <a href="index.php?controller=tarea&action=eliminar&id=<?php echo $tarea['id']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('¿Está seguro de eliminar esta tarea?')">Eliminar Tarea</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>