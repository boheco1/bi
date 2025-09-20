<?php 

session_start();

$_SESSION['user-id'] = $_GET['username'];

header('Location: index.php');

?>