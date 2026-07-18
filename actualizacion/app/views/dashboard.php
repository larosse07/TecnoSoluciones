<?php require_once 'app/views/layout/header.php'; ?>
 
<div class="dashboard-container">
    <h1>Bienvenido, <?php echo $_SESSION['nombre']; ?></h1>
    <p>Panel de control principal del sistema.</p>
 
    <div class="acciones-rapidas">
        <h3>Acciones Rápidas</h3>
 
        <ul>
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                <li>
                    <a href="index.php?action=reporte_clientes" class="btn btn-info">
                        Generar Reporte de Clientes (PDF)
                    </a>
                </li>
            <?php endif; ?>
 
            <li>
                <a href="index.php?action=clientes" class="btn btn-primary">
                    Ver Lista de Clientes
                </a>
            </li>
 
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
                <li>
                    <a href="index.php?action=reporte_proyectos" class="btn btn-primary">
                        Generar Reporte de Proyectos (PDF)
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
 
<?php require_once 'app/views/layout/footer.php'; ?>
 