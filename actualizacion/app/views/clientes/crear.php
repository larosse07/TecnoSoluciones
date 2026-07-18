<?php require_once 'app/views/layout/header.php'; ?>

<div class="container mt-4">
    <h2>Agregar Nuevo Cliente</h2>
    <form action="index.php?action=guardar_cliente" method="POST" class="mt-3">
        <div class="mb-3">
            <label>Razón Social</label>
            <input type="text" name="razon_social" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>RUC</label>
            <input type="text" name="ruc" class="form-control" required maxlength="11">
        </div>
        <div class="mb-3">
            <label>Contacto</label>
            <input type="text" name="contacto" class="form-control">
        </div>
        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>
        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar Cliente</button>
        <a href="index.php?action=clientes" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>