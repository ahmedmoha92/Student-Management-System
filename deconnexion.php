<?php
session_start();
session_unset();
session_destroy();
$connexion = null;
header('Location: index.php');
exit;
?>
