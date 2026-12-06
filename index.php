<?php
require_once 'auth/seguridad.php';
if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'conexion/conexion.php';
$productos= (int)$conexion->query('SELECT COUNT(*) FROM productos')->fetchColumn();
$stock= (int)$conexion->query('SELECT COALESCE(SUM(existencia),0) FROM productos')->fetchColumn();
$ventasHoy= (float)$conexion->query('SELECT COALESCE(SUM(total),0) FROM ventas WHERE DATE(fecha_venta)=CURDATE()')->fetchColumn();
$bajo= (int)$conexion->query('SELECT COUNT(*) FROM productos WHERE existencia <= stock_minimo')->fetchColumn();
$titulo= 'Panel principal';
include 'plantilla_cabecera.php';
?>
<h1>Panel principal</h1>


<?php if (!empty($_SESSION['error'])): ?>
    <div class="alerta-error">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
    
<?php endif; ?>


<p class="muted">Resumen general del negocio.</p>
<div class="cards">
 <div class="card">


 


<span>Productos registrados</span>
<strong>
<?= $productos
?>

</strong>
</div>
 <div class="card">
<span>Unidades en inventario</span>
<strong>
<?= $stock
?>
</strong>
</div>
 <div class="card">
<span>Ventas de hoy</span>
<strong>₡<?= number_format($ventasHoy,2,',','.')
?>
</strong>
</div>
 <div class="card">
<span>Productos con stock bajo</span>
<strong>
<?= $bajo
?>
</strong>
</div>
</div>
<section class="panel">
<h2>Accesos rápidos</h2>
<div class="acciones">
<a class="btn" href="productos/listar.php">Administrar productos</a>
<a class="btn" href="ventas/nueva.php">Registrar venta</a>
<a class="btn btn-sec" href="reportes/ventas.php">Consultar reportes</a>
</div>
</section>
<?php include 'plantilla_pie.php';
?>