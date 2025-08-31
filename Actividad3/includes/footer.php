<?php
function render_footer() {
    ?>
    <footer class="site-footer bg-dark text-light mt-5 py-3">
      <div class="container text-center">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Instituto de Educación Superior - Héroes de la Nación — Todos los derechos reservados.</p>
      </div>
    </footer>

    <script>
    // Tooltip init
    document.addEventListener("DOMContentLoaded", function(){
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.forEach(function (tooltipTriggerEl) { new bootstrap.Tooltip(tooltipTriggerEl); });
    });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}
?>