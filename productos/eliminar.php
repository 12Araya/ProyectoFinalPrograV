<?php
require_once '../auth/seguridad.php';
requiereSesion();
require_once '../conexion/conexion.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){
    header('Location: listar.php');
    exit;
}
$id= (int)($_POST['id']??0);
try{
    $s= $conexion->prepare('DELETE FROM productos WHERE id=?');
    $s->execute([$id]);
    $_SESSION['mensaje']= 'Producto eliminado.';
}
catch(PDOException $e){
    $_SESSION['mensaje']= 'No se puede eliminar: el producto está asociado a una venta.';
}
header('Location: listar.php');
exit;
