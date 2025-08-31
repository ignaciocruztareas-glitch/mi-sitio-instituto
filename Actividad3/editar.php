<?php 
require 'includes/verificar_sesion.php'; 
require 'includes/conexion.php'; 

if ($_SESSION['TipoUsuario'] !== 'CE') { 
    header('Location: dashboard.php'); 
    exit(); 
}
if (!isset($_GET['FolioExamen'])) { 
    header('Location: consultar.php'); 
    exit(); 
}
$folio = $_GET['FolioExamen'];

$stmt = $pdo->prepare("SELECT * FROM EXAMENES WHERE FolioExamen = ?");
$stmt->execute([$folio]);
$ex = $stmt->fetch();
if (!$ex) { die('Examen no encontrado.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $Asignatura = $_POST['Asignatura']; 
    $Docente    = $_POST['DocenteAsignatura']; 
    $Fecha      = $_POST['FechaAplicacion']; 
    $Hora       = $_POST['HoraAplicacion']; 
    $Aula       = $_POST['AulaAplicacion']; 

    $stmt = $pdo->prepare("UPDATE EXAMENES 
        SET Asignatura = ?, DocenteAsignatura = ?, FechaAplicacion = ?, 
            HoraAplicacion = ?, AulaAplicacion = ? 
        WHERE FolioExamen = ?");
    $stmt->execute([$Asignatura, $Docente, $Fecha, $Hora, $Aula, $folio]);

    header('Location: consultar.php?IDUsuario=' . urlencode($ex['IDUsuario'])); 
    exit(); 
}

include 'includes/navbar.php';
include 'includes/footer.php';
render_navbar('Editar Examen');
?>
<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h4 mb-3">Editar Examen (Folio <?php echo $ex['FolioExamen']; ?>)</h2>

          <form method="POST" class="row g-3">
            <div class="col-12">
              <label class="form-label">Asignatura</label>
              <input type="text" name="Asignatura" class="form-control" value="<?php echo htmlspecialchars($ex['Asignatura']); ?>" required>
            </div>

            <div class="col-12">
              <label class="form-label">Docente</label>
              <input type="text" name="DocenteAsignatura" class="form-control" value="<?php echo htmlspecialchars($ex['DocenteAsignatura']); ?>" required>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Fecha de aplicación</label>
              <input type="date" name="FechaAplicacion" class="form-control" value="<?php echo $ex['FechaAplicacion']; ?>" required>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Hora de aplicación</label>
              <input type="time" name="HoraAplicacion" class="form-control" value="<?php echo $ex['HoraAplicacion']; ?>" required>
            </div>

            <div class="col-12">
              <label class="form-label">Aula</label>
              <input type="text" name="AulaAplicacion" class="form-control" value="<?php echo htmlspecialchars($ex['AulaAplicacion']); ?>" required>
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-primary">Guardar cambios</button>
              <a href="consultar.php?IDUsuario=<?php echo urlencode($ex['IDUsuario']); ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</main>
<?php render_footer(); ?>