</div><!-- /container -->
<footer style="text-align:center;padding:1.5rem;color:#4b5563;font-size:.8rem;border-top:1px solid #252932;margin-top:3rem;">
    Práctica 2 &mdash; Leonardo Roque Limachi Machaca &mdash; CodeIgniter 3 &mdash; Gestión de Flota
</footer>
<script>
    // Confirmación antes de eliminar
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('¿Está seguro de que desea eliminar este vehículo? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });
</script>
</body>
</html>
