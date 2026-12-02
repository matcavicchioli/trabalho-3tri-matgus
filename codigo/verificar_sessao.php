<?php
session_start();

if (!isset($_SESSION['idusuario'])) {
    header("Location: index.php");
    exit;
    // chat recomendou usar exit() após o header para garantir que o script seja encerrado imediatamente após o redirecionamento
}