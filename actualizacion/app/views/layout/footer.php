</main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> TecnoSoluciones S.A. - Sistema de Gestión</p>
    </footer>
    
<!--Bootstrap-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

<!-- DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.bootstrap5.js"></script>

<!-- Personalizar DataTables -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        var table = new DataTable('#tabla', {
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            language: {
                // Aquí está la corrección (agregamos https:)
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json' 
            }
        });
    });
</script>
<script src="frontend/js/main.js"></script>
</body>
</html>