<?php require_once __DIR__.'/auth/seguridad.php';
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?= escapar($titulo ?? 'Sistema de ventas')
?>
</title>
<link rel="stylesheet" href="<?= isset($rutaBase)?$rutaBase:''
?>css/estilos.css">
</head>
<body>
<header class="topbar">
<a class="marca" href="<?= isset($rutaBase)?$rutaBase:''
?>index.php">Ventas e Inventario</a>
<nav>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>index.php">Inicio</a>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>productos/listar.php">Productos</a>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>categorias/listar.php">Categorías</a>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>ventas/nueva.php">Nueva venta</a>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>reportes/ventas.php">Reportes</a>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>usuarios/listar.php">Usuarios</a>
<a href="<?= isset($rutaBase)?$rutaBase:''
?>logout.php">Salir</a>
</nav>
</header>
<main class="contenedor">
<?php if (!empty($_SESSION['mensaje'])):
?>
<div class="aviso">
<?= escapar($_SESSION['mensaje']); unset($_SESSION['mensaje']);
?>
</div>
<?php  endif;
?>