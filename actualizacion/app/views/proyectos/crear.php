<?php 
/** @var PDOStatement $clientes_stmt */
require_once 'app/views/layout/header.php'; 
?>

<div class="container mt-4">
    <h2>Agregar Nuevo Proyecto</h2>
    <form action="index.php?action=guardar_proyecto" method="POST" class="mt-3">
        
        <div class="mb-3">
            <label>Nombre del Proyecto</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Cliente Asignado</label>
            <select name="cliente_id" class="form-control" required>
                <option value="">-- Seleccione un Cliente --</option>
                <?php while($cliente = $clientes_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $cliente['id']; ?>">
                        <?php echo $cliente['razon_social'] . ' (RUC: ' . $cliente['ruc'] . ')'; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Fecha de Inicio</label>
                <input type="date" name="fecha_inicio" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha de Fin</label>
                <input type="date" name="fecha_fin" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control" required>
                <option value="En progreso">En progreso</option>
                <option value="Completado">Completado</option>
                <option value="Cancelado">Cancelado</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Guardar Proyecto</button>
        <a href="index.php?action=proyectos" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>