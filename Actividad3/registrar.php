<?php
require 'includes/verificar_sesion.php';
require 'includes/conexion.php';

include 'includes/navbar.php';
include 'includes/footer.php';
render_navbar('Registrar Examen');
?>
<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-10">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h4 mb-3">Registrar Examen Extraordinario</h2>

          <?php
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
              $IDUsuario = ($_SESSION['TipoUsuario'] === 'CE' && !empty($_POST['IDUsuario']))
                  ? trim($_POST['IDUsuario'])
                  : $_SESSION['IDUsuario'];
              $Asignatura = trim($_POST['Asignatura'] ?? '');
              $Docente    = trim($_POST['DocenteAsignatura'] ?? '');
              $Fecha      = $_POST['FechaAplicacion'] ?? '';
              $Hora       = $_POST['HoraAplicacion'] ?? '';
              $Aula       = trim($_POST['AulaAplicacion'] ?? '');

              $stmt = $pdo->prepare("INSERT INTO EXAMENES (IDUsuario, Asignatura, DocenteAsignatura, FechaAplicacion, HoraAplicacion, AulaAplicacion) VALUES (?, ?, ?, ?, ?, ?)");
              $stmt->execute([$IDUsuario, $Asignatura, $Docente, $Fecha, $Hora, $Aula]);

              echo '<div class="alert alert-success">Registro guardado correctamente.</div>';
          }
          ?>

          <form method="POST" class="row g-3">
            <?php if ($_SESSION['TipoUsuario'] === 'CE'): ?>
            <div class="col-12 col-md-6">
              <label class="form-label">IDUsuario del estudiante</label>
              <input type="text" name="IDUsuario" class="form-control" required>
            </div>
            <?php endif; ?>

            <div class="col-12 col-md-6">
              <label class="form-label">Asignatura</label>
              <input type="text" name="Asignatura" class="form-control" required>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Docente de la asignatura</label>
              <input type="text" name="DocenteAsignatura" class="form-control" required>
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label">Fecha de aplicación</label>
              <input type="date" name="FechaAplicacion" class="form-control" required>
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label">Hora de aplicación</label>
              <input type="time" name="HoraAplicacion" class="form-control" required>
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label">Aula</label>
              <input type="text" name="AulaAplicacion" class="form-control" required>
            </div>

            <div class="col-12">
              <button class="btn btn-primary" type="submit">Registrar</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</main>
<?php render_footer(); ?>