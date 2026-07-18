<?php 
/** @var PDOStatement $clientes_stmt */
require_once 'app/views/layout/header.php'; 
?>

<div class="container mt-4">
    <h2>Editar Proyecto</h2>
    <form action="index.php?action=actualizar_proyecto" method="POST" class="mt-3">
        <input type="hidden" name="id" value="<?php echo $this->proyecto->id; ?>">
        
        <div class="mb-3">
            <label>Nombre del Proyecto</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $this->proyecto->nombre; ?>" required>
        </div>

        <div class="mb-3">
            <label>Cliente Asignado</label>
            <select name="cliente_id" class="form-control" required>
                <?php while($cliente = $clientes_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $cliente['id']; ?>" <?php echo ($cliente['id'] == $this->proyecto->cliente_id) ? 'selected' : ''; ?>>
                        <?php echo $cliente['razon_social']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Fecha de Inicio</label>
                <input type="date" name="fecha_inicio" class="form-control" value="<?php echo $this->proyecto->fecha_inicio; ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha de Fin</label>
                <input type="date" name="fecha_fin" class="form-control" value="<?php echo $this->proyecto->fecha_fin; ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control" required>
                <option value="En progreso" <?php echo ($this->proyecto->estado == 'En progreso') ? 'selected' : ''; ?>>En progreso</option>
                <option value="Completado" <?php echo ($this->proyecto->estado == 'Completado') ? 'selected' : ''; ?>>Completado</option>
                <option value="Cancelado" <?php echo ($this->proyecto->estado == 'Cancelado') ? 'selected' : ''; ?>>Cancelado</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"><?php echo $this->proyecto->descripcion; ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Proyecto</button>
        <a href="index.php?action=proyectos" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>