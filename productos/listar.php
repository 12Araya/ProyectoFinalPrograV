<?php
$rutaBase= '../';
require_once '../auth/seguridad.php';
requiereSesion();
require_once '../conexion/conexion.php';
$q= trim($_GET['q']??'');
$sql= 'SELECT p.*,c.nombre AS categoria FROM productos p LEFT JOIN categorias c ON c.id=p.categoria_id';
$params= [];
if($q!==''){
    $sql.=' WHERE p.nombre LIKE ? OR p.codigo LIKE ?';
    $params= ['%'.$q.'%', '%'.$q.'%'];
}
$sql.=' ORDER BY p.nombre';
$st= $conexion->prepare($sql);
$st->execute($params);
$productos= $st->fetchAll();
$titulo= 'Productos';
include '../plantilla_cabecera.php';
?>
<div class="encabezado">
<div>
<h1>Productos</h1>
<p class="muted">Catálogo y existencias.</p>
</div>
<a class="btn" href="formulario.php">+ Nuevo producto</a>
</div>
<form class="busqueda" method="get">
<input name="q" value="<?= escapar($q)
?>" placeholder="Buscar por nombre o código">
<button class="btn btn-sec">Buscar</button>
</form>
<div class="tabla-wrap">
<table>
<thead>
<tr>
<th>Código</th>
<th>Producto</th>
<th>Categoría</th>
<th>Precio</th>
<th>Existencia</th>
<th>Estado</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php foreach($productos as $x):
?>
<tr>
<td>
<?= escapar($x['codigo'])
?>
</td>
<td>
<?= escapar($x['nombre'])
?>
</td>
<td>
<?= escapar($x['categoria']??'Sin categoría')
?>
</td>
<td>₡<?= number_format($x['precio_venta'],2,',','.')
?>
</td>
<td>
<?= (int)$x['existencia']
?>
</td>
<td>
<?= $x['existencia'] <= $x['stock_minimo'] ? '<span class="etiqueta alerta">Stock bajo</span>' : '<span class="etiqueta">Disponible</span>'
?>
</td>
<td class="acciones">
<a href="formulario.php?id=<?= (int)$x['id']
?>">Editar</a>
<form method="post" action="eliminar.php" onsubmit="return confirm('¿Eliminar este producto?')">
<input type="hidden" name="id" value="<?= (int)$x['id']
?>">
<button class="link peligro">Eliminar</button>
</form>
</td>
</tr>
<?php  endforeach;
if(!$productos):
?>
<tr>
<td colspan="7">No hay productos para mostrar.</td>
</tr>
<?php  endif;
?>
</tbody>
</table>
</div>
<?php include '../plantilla_pie.php';
?>