<?php require_once 'app/views/layout/header.php'; ?>

<div class="container mt-4">
    <h2>Editar Cliente</h2>
    <form action="index.php?action=actualizar_cliente" method="POST" class="mt-3">
        <input type="hidden" name="id" value="<?php echo $this->cliente->id; ?>">
        
        <div class="mb-3">
            <label>Razón Social</label>
            <input type="text" name="razon_social" class="form-control" value="<?php echo $this->cliente->razon_social; ?>" required>
        </div>
        <div class="mb-3">
            <label>RUC</label>
            <input type="text" name="ruc" class="form-control" value="<?php echo $this->cliente->ruc; ?>" required>
        </div>
        <div class="mb-3">
            <label>Contacto</label>
            <input type="text" name="contacto" class="form-control" value="<?php echo $this->cliente->contacto; ?>">
        </div>
        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo $this->cliente->telefono; ?>">
        </div>
        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" value="<?php echo $this->cliente->correo; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
        <a href="index.php?action=clientes" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>