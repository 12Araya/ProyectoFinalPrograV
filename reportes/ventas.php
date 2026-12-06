<?php
$rutaBase= '../';
require_once '../auth/seguridad.php';
requiereSesion();
require_once '../conexion/conexion.php';
$desde= $_GET['desde']??date('Y-m-01');
$hasta= $_GET['hasta']??date('Y-m-d');
$s= $conexion->prepare('SELECT v.id,v.fecha_venta,v.total,u.nombre AS usuario,COUNT(d.id) AS lineas FROM ventas v JOIN usuarios u ON u.id=v.usuario_id LEFT JOIN detalle_ventas d ON d.venta_id=v.id WHERE DATE(v.fecha_venta) BETWEEN ? AND ? GROUP BY v.id ORDER BY v.fecha_venta DESC');
$s->execute([$desde, $hasta]);
$ventas= $s->fetchAll();
$total= 0;
foreach($ventas as $v)$total+=(float)$v['total'];
$titulo= 'Reportes de ventas';
include '../plantilla_cabecera.php';
?>
<div class="encabezado">
<div>
<h1>Historial de ventas</h1>
<p class="muted">Consulta por rango de fechas.</p>
</div>
<button class="btn btn-sec" onclick="window.print()">Imprimir reporte</button>
</div>
<form class="busqueda" method="get">
<label>Desde<input type="date" name="desde" value="<?= escapar($desde)
?>" required>
</label>
<label>Hasta<input type="date" name="hasta" value="<?= escapar($hasta)
?>" required>
</label>
<button class="btn">Consultar</button>
</form>
<div class="cards">
<div class="card">
<span>Ventas encontradas</span>
<strong>
<?= count($ventas)
?>
</strong>
</div>
<div class="card">
<span>Total del período</span>
<strong>₡<?= number_format($total,2,',','.')
?>
</strong>
</div>
</div>
<div class="tabla-wrap">
<table>
<thead>
<tr>
<th>Número</th>
<th>Fecha</th>
<th>Usuario</th>
<th>Líneas</th>
<th>Total</th>
<th>Detalle</th>
</tr>
</thead>
<tbody>
<?php foreach($ventas as $v):
?>
<tr>
<td>#<?= (int)$v['id']
?>
</td>
<td>
<?= escapar($v['fecha_venta'])
?>
</td>
<td>
<?= escapar($v['usuario'])
?>
</td>
<td>
<?= (int)$v['lineas']
?>
</td>
<td>₡<?= number_format($v['total'],2,',','.')
?>
</td>
<td>
<a href="detalle.php?id=<?= (int)$v['id']
?>">Ver detalle</a>
</td>
</tr>
<?php  endforeach;
if(!$ventas):
?>
<tr>
<td colspan="6">No hay ventas en ese período.</td>
</tr>
<?php  endif;
?>
</tbody>
</table>
</div>
<?php include '../plantilla_pie.php';
?>