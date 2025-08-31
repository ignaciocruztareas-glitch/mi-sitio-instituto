<?php
session_start();
if (!isset($_SESSION['IDUsuario'])) { header('Location: login.php'); exit(); }
?>
