<?php 
/** @var PDOStatement $stmt */

require_once 'app/views/layout/header.php'; 
?>

<div class="container mt-4">
    <h2>Gestión de Proyectos</h2>
    <a href="index.php?action=crear_proyecto" class="btn btn-primary mb-3">Agregar Nuevo Proyecto</a>
    <table id="tabla_proyectos" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th>Fechas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['cliente']; ?></td>
                <td>
                    <span class="badge bg-<?php echo ($row['estado'] == 'Completado') ? 'success' : 'warning'; ?>">
                        <?php echo $row['estado']; ?>
                    </span>
                </td>
                <td><?php echo $row['fecha_inicio'] . ' a ' . $row['fecha_fin']; ?></td>
                <td>
                    <a href="index.php?action=editar_proyecto&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Modificar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once 'app/views/layout/footer.php'; ?>