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

if (!$ex) {
    die('Examen no encontrado.');
}

$stmt = $pdo->prepare("DELETE FROM EXAMENES WHERE FolioExamen = ?");
$stmt->execute([$folio]);

header('Location: consultar.php?IDUsuario=' . urlencode($ex['IDUsuario']));
exit();
?>
