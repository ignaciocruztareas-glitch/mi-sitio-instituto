<?php 
require 'includes/verificar_sesion.php'; 
require 'includes/conexion.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Consultar Exámenes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<?php 
include 'includes/navbar.php'; 
render_navbar(); 
?>

<main class="container" style="padding:30px 0;">
    <div class="card">
        <h2>Consultar Exámenes</h2>

        <?php 
        $examenes = [];

        if ($_SESSION['TipoUsuario'] === 'ES') {
            $stmt = $pdo->prepare("SELECT * FROM EXAMENES WHERE IDUsuario = ? ORDER BY FechaAplicacion DESC");
            $stmt->execute([$_SESSION['IDUsuario']]);
            $examenes = $stmt->fetchAll();

            $stmt2 = $pdo->prepare("SELECT * FROM USUARIOS WHERE IDUsuario = ?");
            $stmt2->execute([$_SESSION['IDUsuario']]);
            $estudiante = $stmt2->fetch();

        } elseif ($_SESSION['TipoUsuario'] === 'CE') {
            if (isset($_GET['IDUsuario'])) {
                $IDUsuario = $_GET['IDUsuario'];

                $stmtU = $pdo->prepare("SELECT * FROM USUARIOS WHERE IDUsuario = ?");
                $stmtU->execute([$IDUsuario]);
                $estudiante = $stmtU->fetch();

                if ($estudiante) {
                    $stmt = $pdo->prepare("SELECT * FROM EXAMENES WHERE IDUsuario = ? ORDER BY FechaAplicacion DESC");
                    $stmt->execute([$IDUsuario]);
                    $examenes = $stmt->fetchAll();
                } else {
                    $error = 'Estudiante no encontrado.';
                }
            }
        }
        ?>

        <?php if ($_SESSION['TipoUsuario'] === 'CE'): ?>
            <form method="GET" style="margin-bottom:12px;">
                <label>IDUsuario a consultar</label>
                <input type="text" name="IDUsuario" required>
                <button class="primary" type="submit" style="width:auto; margin-top:8px;">Consultar</button>
            </form>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <p style="color:#c43b3b;"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (isset($estudiante)): ?>
            <p>
                Estudiante: 
                <strong><?php echo htmlspecialchars($estudiante['IDUsuario']); ?></strong> - 
                <?php echo htmlspecialchars($estudiante['Nombre'] . ' ' . $estudiante['ApellidoPaterno']); ?>
            </p>

            <div class="table-responsive">
<table class="table table-striped table-hover align-middle">

                <tr>
                    <th>Folio</th>
                    <th>Asignatura</th>
                    <th>Docente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Aula</th>
                    <?php if ($_SESSION['TipoUsuario'] === 'CE') echo '<th>Acciones</th>'; ?>
                </tr>

                <?php foreach ($examenes as $ex): ?>
                    <tr>
                        <td><?php echo $ex['FolioExamen']; ?></td>
                        <td><?php echo htmlspecialchars($ex['Asignatura']); ?></td>
                        <td><?php echo htmlspecialchars($ex['DocenteAsignatura']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($ex['FechaAplicacion'])); ?></td>
                        <td><?php echo date('H:i', strtotime($ex['HoraAplicacion'])); ?></td>
                        <td><?php echo htmlspecialchars($ex['AulaAplicacion']); ?></td>

                        <?php if ($_SESSION['TipoUsuario'] === 'CE'): ?>
                            <td class="actions">
                                <a href="editar.php?FolioExamen=<?php echo $ex['FolioExamen']; ?>" class="btn btn-sm btn-warning me-1">Editar</a>
                                <a href="eliminar.php?FolioExamen=<?php echo $ex['FolioExamen']; ?>" 
                                  class="btn btn-sm btn-danger me-1"
                                  onclick="return confirm('¿Eliminar este examen?');">
                                  Eliminar
                            </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
</div>

        <?php else: ?>
            <?php if ($_SESSION['TipoUsuario'] === 'ES'): ?>
                <p class="muted">No hay exámenes registrados.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php 
include 'includes/footer.php'; 
render_footer(); 
?>

</body>
</html>
