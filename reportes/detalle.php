<?php
$rutaBase= '../';
require_once '../auth/seguridad.php';
requiereSesion();
require_once '../conexion/conexion.php';
$id= (int)($_GET['id']??0);
$s= $conexion->prepare('SELECT v.*,u.nombre AS usuario FROM ventas v JOIN usuarios u ON u.id=v.usuario_id WHERE v.id=?');
$s->execute([$id]);
$venta= $s->fetch();
if(!$venta){
    http_response_code(404);
    exit('Venta no encontrada.');
}
$s= $conexion->prepare('SELECT d.*,p.codigo,p.nombre FROM detalle_ventas d JOIN productos p ON p.id=d.producto_id WHERE d.venta_id=?');
$s->execute([$id]);
$detalles= $s->fetchAll();
$titulo= 'Detalle de venta';
include '../plantilla_cabecera.php';
?>
<div class="encabezado">
<h1>Detalle de venta #<?= $id
?>
</h1>
<button class="btn btn-sec" onclick="window.print()">Imprimir</button>
</div>
<p>
<b>Fecha:</b> <?= escapar($venta['fecha_venta'])
?> · <b>Usuario:</b> <?= escapar($venta['usuario'])
?>
</p>
<div class="tabla-wrap">
<table>
<thead>
<tr>
<th>Código</th>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio unitario</th>
<th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach($detalles as $d):
?>
<tr>
<td>
<?= escapar($d['codigo'])
?>
</td>
<td>
<?= escapar($d['nombre'])
?>
</td>
<td>
<?= (int)$d['cantidad']
?>
</td>
<td>₡<?= number_format($d['precio_unitario'],2,',','.')
?>
</td>
<td>₡<?= number_format($d['subtotal'],2,',','.')
?>
</td>
</tr>
<?php  endforeach;
?>
</tbody>
</table>
</div>
<h2 class="alinear-derecha">Total: ₡<?= number_format($venta['total'],2,',','.')
?>
</h2>
<a href="ventas.php">Volver a reportes</a>
<?php include '../plantilla_pie.php';
?>