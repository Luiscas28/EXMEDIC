<?php
session_start();
include("database.php");

$db = new Database();

$username = $_POST['username'];
$password = $_POST['password'];

$user = $db->login_usuario($username, $password);

if($user){
    $_SESSION['usuario'] = $user['nombre_usuario'];
    header("Location: index.php");
    exit();
}else{
    // Redirigir al login con indicador de error
    header("Location: index.html?error=1");
    exit();
}
?>