<?php 
/** @var PDOStatement $stmt */
require_once 'app/views/layout/header.php';
?>

<div class="container mt-4">
    <h2>Gestión de Clientes</h2>
    <a href="index.php?action=crear_cliente" class="btn btn-primary mb-3">Agregar Nuevo Cliente</a>

    <table id="tabla" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Razón Social</th>
                <th>RUC</th>
                <th>Contacto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['razon_social']; ?></td>
                    <td><?php echo $row['ruc']; ?></td>
                    <td><?php echo $row['contacto']; ?></td>
                    <td>
                        <a href="index.php?action=editar_cliente&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Modificar</a>
                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                            <a href="index.php?action=eliminar_cliente&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-eliminar">Eliminar</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>