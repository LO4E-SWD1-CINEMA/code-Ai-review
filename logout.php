<?php
require_once 'profiel.php';
session_start();
$auth = new Auth();
$auth->logout();

header("Location: index.php");
exit;
?>