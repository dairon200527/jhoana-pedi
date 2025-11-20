<?php
require_once "conexion.php";
try{
    $db = Database::connect();
    echo "Conexion realizada";
}catch(PDOException $e){
    echo "Error de conexion".$e->getMessage();
}
?>