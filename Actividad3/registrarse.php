<?php
// --- DEBUG TEMPORAL (borra estas 3 líneas al terminar pruebas) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// -----------------------------------------------------------------

require 'includes/conexion.php';
session_start();

// Helper para compatibilidad (evita operador ??)
function val($arr, $key, $default = '') {
  return isset($arr[$key]) ? $arr[$key] : $default;
}

// Verificación reCAPTCHA v3 con cURL o file_get_contents como fallback
function verify_recaptcha_v3($secret, $token, $remoteIp) {
  $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
  $postData  = http_build_query(array(
    'secret'   => $secret,
    'response' => $token,
    'remoteip' => $remoteIp,
  ));

  // cURL si está disponible
  if (function_exists('curl_init')) {
    $ch = curl_init($verifyUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $resp = curl_exec($ch);
    if ($resp === false) {
      $err = curl_error($ch);
      curl_close($ch);
      return array('success'=>false, 'error'=>"cURL error: $err");
    }
    curl_close($ch);
    $rc = json_decode($resp, true);
    return is_array($rc) ? $rc : array('success'=>false, 'error'=>'Invalid JSON (cURL)');
  }

  // Fallback sin cURL (si allow_url_fopen=On)
  $context = stream_context_create(array(
    'http' => array(
      'method'  => 'POST',
      'header'  => "Content-type: application/x-www-form-urlencoded\r\n".
                   "Content-Length: ".strlen($postData)."\r\n",
      'content' => $postData,
      'timeout' => 10,
    )
  ));
  $resp = @file_get_contents($verifyUrl, false, $context);
  if ($resp === false) {
    return array('success'=>false, 'error'=>'HTTP request failed (no cURL)');
  }
  $rc = json_decode($resp, true);
  return is_array($rc) ? $rc : array('success'=>false, 'error'=>'Invalid JSON (fopen)');
}

$errors     = array();
$success    = false;
$rc_success = null; // para evidencias
$rc_score   = null;
$rc_action  = null;
$rc_error   = null;

if (val($_SERVER, 'REQUEST_METHOD') === 'POST') {
  // === Campos del formulario ===
  $IDUsuario       = trim(val($_POST, 'IDUsuario'));
  $Nombre          = trim(val($_POST, 'Nombre'));
  $ApellidoPaterno = trim(val($_POST, 'ApellidoPaterno'));
  $ApellidoMaterno = trim(val($_POST, 'ApellidoMaterno'));
  $Edad            = (int) val($_POST, 'Edad', 0);
  $Sexo            = val($_POST, 'Sexo', 'M');
  $Email           = trim(val($_POST, 'Email'));
  $Telefono        = trim(val($_POST, 'Telefono'));
  $Password        = val($_POST, 'Password');
  $ConfirmPassword = val($_POST, 'ConfirmPassword');

  // --- reCAPTCHA v3 (tus llaves reales) ---
  $recaptchaSiteKey = '6LeK4LgrAAAAAIZPDd5pJ9elX4DnV5e3HpczIOye';
  $recaptchaSecret  = '6LeK4LgrAAAAAMXR5q1tM0KsPONANQ1WckqpbCdG';

  $recaptchaToken  = val($_POST, 'g-recaptcha-response');
  $recaptchaAction = val($_POST, 'recaptcha-action');

  if ($recaptchaToken === '') {
    $errors[] = 'No se recibió el token de reCAPTCHA. Recarga la página e inténtalo nuevamente.';
  } else {
    $rc = verify_recaptcha_v3($recaptchaSecret, $recaptchaToken, val($_SERVER, 'REMOTE_ADDR'));
    $rc_success = !empty($rc['success']);
    $rc_score   = isset($rc['score'])  ? floatval($rc['score']) : null;
    $rc_action  = isset($rc['action']) ? $rc['action'] : null;
    $rc_error   = isset($rc['error-codes']) ? (is_array($rc['error-codes']) ? implode(',', $rc['error-codes']) : $rc['error-codes']) : (isset($rc['error']) ? $rc['error'] : null);

    if (!$rc_success || ($rc_score !== null && $rc_score < 0.5) || ($rc_action !== null && $rc_action !== 'registro')) {
      $errors[] = 'Verificación reCAPTCHA falló. Vuelve a intentarlo.';
    }
  }

  // === Validaciones mínimas ===
  if ($IDUsuario === '' || $Nombre === '' || $Email === '' || $Password === '' || $ConfirmPassword === '') {
    $errors[] = 'Completa los campos obligatorios.';
  }
  if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'El correo no es válido.';
  }
  if ($Password !== $ConfirmPassword) {
    $errors[] = 'Las contraseñas no coinciden.';
  }
  if (strlen($Password) < 8 || !preg_match('/[A-Za-z]/', $Password) || !preg_match('/\d/', $Password) || !preg_match('/[#\$\-_\&%]/', $Password)) {
    $errors[] = 'La contraseña no cumple la política (mín. 8, letras, números y un carácter especial #,$,-,_,&,%).';
  }

  // === Registro ===
  if (!$errors) {
    try {
      $stmt = $pdo->prepare("SELECT 1 FROM USUARIOS WHERE IDUsuario = ?");
      $stmt->execute(array($IDUsuario));
      if ($stmt->fetchColumn()) {
        $errors[] = 'El IDUsuario ya existe.';
      } else {
        $hash = password_hash($Password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
          INSERT INTO USUARIOS
          (IDUsuario, Nombre, ApellidoPaterno, ApellidoMaterno, Edad, Sexo, Email, Telefono, Password, TipoUsuario)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'ES')
        ");
        $stmt->execute(array($IDUsuario, $Nombre, $ApellidoPaterno, $ApellidoMaterno, $Edad, $Sexo, $Email, $Telefono, $hash));
        $success = true;
      }
    } catch (Exception $e) {
      $errors[] = 'Error al registrar: ' . $e->getMessage();
      error_log('Registro ES error: ' . $e->getMessage());
    }
  }
}

include 'includes/navbar.php';
include 'includes/footer.php';
render_navbar('Registro de Usuario');
?>

<main class="container" style="padding:30px 0;">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-10">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h4 mb-3">Registro de usuario (ES)</h2>

          <?php if ($success): ?>
            <div class="alert alert-success">Registro completado correctamente. Ya puedes iniciar sesión.</div>
          <?php endif; ?>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <strong>Corrige lo siguiente:</strong>
              <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                  <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <!-- Evidencia de reCAPTCHA (puedes dejarla visible para la entrega) -->
          <?php if ($rc_success !== null): ?>
            <div class="alert alert-info">
              <strong>Resultado reCAPTCHA:</strong><br>
              Success: <?php echo $rc_success ? 'true' : 'false'; ?><br>
              Score: <?php echo htmlspecialchars((string)$rc_score); ?><br>
              Action: <?php echo htmlspecialchars((string)$rc_action); ?><br>
              <?php if ($rc_error): ?>
                <small>Detalle: <?php echo htmlspecialchars($rc_error); ?></small>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <form method="POST" class="row g-3">
            <!-- reCAPTCHA v3 (inputs ocultos) -->
            <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
            <input type="hidden" name="recaptcha-action" id="recaptcha-action" value="registro">

            <!-- Grid 3–2–1 con tooltips -->
            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">IDUsuario</label>
              <input type="text" name="IDUsuario" class="form-control" required
                     value="<?php echo htmlspecialchars(val($_POST, 'IDUsuario')); ?>"
                     data-bs-toggle="tooltip" title="Tu matrícula o identificador de usuario">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Edad</label>
              <input type="number" name="Edad" class="form-control" min="0" max="120"
                     value="<?php echo htmlspecialchars(val($_POST, 'Edad')); ?>"
                     data-bs-toggle="tooltip" title="Ingresa tu edad en años">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Nombre</label>
              <input type="text" name="Nombre" class="form-control" required
                     value="<?php echo htmlspecialchars(val($_POST, 'Nombre')); ?>"
                     data-bs-toggle="tooltip" title="Escribe tu nombre(s)">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Apellido Paterno</label>
              <input type="text" name="ApellidoPaterno" class="form-control"
                     value="<?php echo htmlspecialchars(val($_POST, 'ApellidoPaterno')); ?>"
                     data-bs-toggle="tooltip" title="Apellido paterno">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Apellido Materno</label>
              <input type="text" name="ApellidoMaterno" class="form-control"
                     value="<?php echo htmlspecialchars(val($_POST, 'ApellidoMaterno')); ?>"
                     data-bs-toggle="tooltip" title="Apellido materno">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Sexo</label>
              <select name="Sexo" class="form-select" data-bs-toggle="tooltip" title="Selecciona tu sexo">
                <option value="M" <?php echo (val($_POST,'Sexo')==='M'?'selected':''); ?>>M</option>
                <option value="F" <?php echo (val($_POST,'Sexo')==='F'?'selected':''); ?>>F</option>
              </select>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Email</label>
              <input type="email" name="Email" class="form-control" required
                     value="<?php echo htmlspecialchars(val($_POST, 'Email')); ?>"
                     data-bs-toggle="tooltip" title="Correo electrónico válido">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Teléfono</label>
              <input type="text" name="Telefono" class="form-control"
                     value="<?php echo htmlspecialchars(val($_POST, 'Telefono')); ?>"
                     data-bs-toggle="tooltip" title="Número a 10 dígitos">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Contraseña</label>
              <input type="password" name="Password" class="form-control" required
                     data-bs-toggle="tooltip"
                     title="Mínimo 8 caracteres, letras, números y un símbolo especial">
            </div>

            <div class="col-12 col-md-6 col-lg-4">
              <label class="form-label">Confirmar contraseña</label>
              <input type="password" name="ConfirmPassword" class="form-control" required
                     data-bs-toggle="tooltip" title="Repite tu contraseña">
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-primary">Registrar</button>
            </div>
          </form>

          <p class="text-muted small mt-3">
            Este sitio está protegido por reCAPTCHA y se aplican la
            <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de Privacidad</a>
            y los
            <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Términos de Servicio</a> de Google.
          </p>

        </div>
      </div>
    </div>
  </div>
</main>

<!-- reCAPTCHA v3 -->
<script src="https://www.google.com/recaptcha/api.js?render=6LeK4LgrAAAAAIZPDd5pJ9elX4DnV5e3HpczIOye"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  if (window.grecaptcha) {
    grecaptcha.ready(function() {
      grecaptcha.execute('6LeK4LgrAAAAAIZPDd5pJ9elX4DnV5e3HpczIOye', {action: 'registro'}).then(function(token) {
        document.getElementById('g-recaptcha-response').value = token;
        document.getElementById('recaptcha-action').value = 'registro';
      });
    });
  }
});
</script>

<?php render_footer(); ?>
