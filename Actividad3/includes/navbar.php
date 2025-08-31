<?php
function render_navbar($page_title = 'IES - Héroes de la Nación') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php echo htmlspecialchars($page_title); ?></title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="css/estilos.css">
      <style>
        body { padding-top: 4.5rem; }
        .navbar-brand img.logo { width:32px; height:32px; border-radius:4px; background:white; padding:3px; margin-right:8px; }
      </style>
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <img src="img/logo.svg" alt="Logo" class="logo">
          <span class="ms-1">IES - Héroes de la Nación</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <?php if (!isset($_SESSION['IDUsuario'])): ?>
              <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
              <li class="nav-item"><a class="nav-link" href="registrarse.php">Registrarse</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="dashboard.php">Inicio</a></li>
              <li class="nav-item"><a class="nav-link" href="consultar.php">Consultar</a></li>
              <li class="nav-item"><a class="nav-link" href="registrar.php">Registrar</a></li>
              <?php if (isset($_SESSION['TipoUsuario']) && $_SESSION['TipoUsuario'] === 'CE'): ?>
                <li class="nav-item"><a class="nav-link" href="editar.php">Modificar</a></li>
                <li class="nav-item"><a class="nav-link" href="eliminar.php">Eliminar</a></li>
              <?php endif; ?>
            <?php endif; ?>
          </ul>

          <div class="d-flex">
            <?php if (!isset($_SESSION['IDUsuario'])): ?>
              <a href="login.php" class="btn btn-outline-light">Iniciar sesión</a>
            <?php else: ?>
              <a href="logout.php" class="btn btn-outline-warning">Cerrar sesión</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>
    <?php
}
?>