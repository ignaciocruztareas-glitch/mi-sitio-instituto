<?php
require 'includes/verificar_sesion.php';
include 'includes/navbar.php';
include 'includes/footer.php';
render_navbar('Dashboard');
?>
<main class="container">
  <div class="row">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="card-title mb-2">
            Hola,
            <?php echo htmlspecialchars($_SESSION['Nombre'] . ' ' . $_SESSION['ApellidoPaterno']); ?>
          </h2>
          <p class="text-muted mb-0">
            Rol: <?php echo htmlspecialchars($_SESSION['TipoUsuario']); ?>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Ejemplo de secciones para crecer el dashboard -->
  <div class="row g-4 mt-1">
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Accesos rápidos</h5>
          <p class="card-text text-muted">Ir a las acciones más comunes del sistema.</p>
          <div class="d-grid gap-2">
            <a href="consultar.php" class="btn btn-primary">Consultar</a>
            <a href="registrar.php" class="btn btn-outline-primary">Registrar</a>
          </div>
        </div>
      </div>
    </div>
    <?php if (isset($_SESSION['TipoUsuario']) && $_SESSION['TipoUsuario'] === 'CE'): ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Administración</h5>
          <p class="card-text text-muted">Operaciones de edición y eliminación.</p>
          <div class="d-grid gap-2">
            <a href="editar.php" class="btn btn-warning text-dark">Modificar</a>
            <a href="eliminar.php" class="btn btn-danger">Eliminar</a>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Perfil</h5>
          <p class="card-text text-muted">Revisa tu información personal y credenciales.</p>
          <a href="#" class="btn btn-outline-secondary disabled">Próximamente</a>
        </div>
      </div>
    </div>
  </div>
</main>
<?php render_footer(); ?>