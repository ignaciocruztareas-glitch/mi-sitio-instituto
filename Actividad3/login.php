<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require 'includes/conexion.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $IDUsuario = trim($_POST['IDUsuario'] ?? '');
    $Password  = $_POST['Password'] ?? '';
    if ($IDUsuario === '' || $Password === '') {
        $error = 'Proporcione IDUsuario y contraseña.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM USUARIOS WHERE IDUsuario = ?");
            $stmt->execute([$IDUsuario]);
            $user = $stmt->fetch();
            if ($user && password_verify($Password, $user['Password'])) {
                $_SESSION['IDUsuario'] = $user['IDUsuario'];
                $_SESSION['Nombre'] = $user['Nombre'];
                $_SESSION['ApellidoPaterno'] = $user['ApellidoPaterno'];
                $_SESSION['ApellidoMaterno'] = $user['ApellidoMaterno'];
                $_SESSION['TipoUsuario'] = $user['TipoUsuario'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Usuario o contraseña incorrectos.';
            }
        } catch (PDOException $e) {
            $error = 'Error en la base de datos: ' . $e->getMessage();
        }
    }
}
include 'includes/navbar.php';
include 'includes/footer.php';
render_navbar('Iniciar sesión');
?>
<main class="container d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 6rem);">
  <div class="card shadow-sm" style="width: 380px; max-width: 100%;">
    <div class="card-body">
      <h2 class="h4 mb-3">Iniciar sesión</h2>

      <form method="POST" action="">
        <div class="mb-3">
          <label for="IDUsuario" class="form-label">IDUsuario</label>
          <input type="text" class="form-control" id="IDUsuario" name="IDUsuario" required data-bs-toggle="tooltip" title="Tu ID de usuario asignado por el sistema"
                 value="<?php echo htmlspecialchars($_POST['IDUsuario'] ?? ''); ?>">
        </div>

        <div class="mb-3">
          <label for="Password" class="form-label">Contraseña</label>
          <input type="password" class="form-control" id="Password" name="Password" data-bs-toggle="tooltip" title="Ingresa tu contraseña" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">Entrar</button>
      </form>

      <p class="text-muted mt-3 mb-0">
        ¿No tienes sesión? <a href="registrarse.php">Regístrate</a>
      </p>

      <?php if (!empty($error)): ?>
      <div class="alert alert-danger mt-3 mb-0" role="alert">
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php render_footer(); ?>