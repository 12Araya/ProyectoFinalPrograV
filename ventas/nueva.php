<?php
$rutaBase= '../';
require_once '../auth/seguridad.php';
requiereSesion();
require_once '../conexion/conexion.php';
$productos= $conexion->query('SELECT id,codigo,nombre,precio_venta,existencia FROM productos WHERE existencia>0 ORDER BY nombre')->fetchAll();
$error= '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $ids= $_POST['producto_id']??[];
    $cantidades= $_POST['cantidad']??[];
    $lineas= [];
    foreach($ids as $i=>$id){
        $id= (int)$id;
        $cant= filter_var($cantidades[$i]??0, FILTER_VALIDATE_INT);
        if($id>0&&$cant!==false&&$cant>0)$lineas[$id]= ($lineas[$id]??0)+$cant;
    }
    if(!$lineas)$error= 'Agregue al menos un producto y una cantidad válida.';
    else{
        try{
            $conexion->beginTransaction();
            $total= 0;
            $detalles= [];
            $buscar= $conexion->prepare('SELECT id,nombre,precio_venta,existencia FROM productos WHERE id=? FOR UPDATE');
            foreach($lineas as $id=>$cant){
                $buscar->execute([$id]);
                $prod= $buscar->fetch();
                if(!$prod)throw new RuntimeException('Uno de los productos no existe.');
                if($prod['existencia']<$cant)throw new RuntimeException('Existencia insuficiente para: '.$prod['nombre']);
                $precio= (float)$prod['precio_venta'];
                $subtotal= $precio*$cant;
                $total+=$subtotal;
                $detalles[]= [$id, $cant, $precio, $subtotal];
            }
            $s= $conexion->prepare('INSERT INTO ventas(usuario_id,total) VALUES(?,?)');
            $s->execute([$_SESSION['usuario_id'], $total]);
            $ventaId= (int)$conexion->lastInsertId();
            $det= $conexion->prepare('INSERT INTO detalle_ventas(venta_id,producto_id,cantidad,precio_unitario,subtotal) VALUES(?,?,?,?,?)');
            $upd= $conexion->prepare('UPDATE productos SET existencia=existencia-? WHERE id=?');
            foreach($detalles as $d){
                $det->execute([$ventaId, $d[0], $d[1], $d[2], $d[3]]);
                $upd->execute([$d[1], $d[0]]);
            }
            $conexion->commit();
            $_SESSION['mensaje']= 'Venta #'.$ventaId.' registrada por ₡'.number_format($total, 2, ',', '.');
            header('Location: ../reportes/ventas.php');
            exit;
        }
        catch(Throwable $e){
            if($conexion->inTransaction())$conexion->rollBack();
            $error= $e instanceof RuntimeException?$e->getMessage(): 'No se pudo registrar la venta. Verifique los datos e inténtelo de nuevo.';
        }
    }
}
$titulo= 'Nueva venta';
include '../plantilla_cabecera.php';
?>
<h1>Registrar venta</h1>
<p class="muted">Seleccione productos y cantidades. El inventario se actualiza al confirmar.</p>
<?php if($error):
?>
<div class="error">
<?= escapar($error)
?>
</div>
<?php  endif;
?>
<form method="post" class="panel" id="form-venta">
<div id="lineas-venta">
<div class="linea-venta">
<label>Producto<select name="producto_id[]" class="producto-select" required>
<option value="">Seleccione</option>
<?php foreach($productos as $x):
?>
<option value="<?= $x['id']
?>" data-precio="<?= $x['precio_venta']
?>" data-stock="<?= $x['existencia']
?>">
<?= escapar($x['codigo'].' - '.$x['nombre'].' (stock '.$x['existencia'].')')
?>
</option>
<?php  endforeach;
?>
</select>
</label>
<label>Cantidad<input name="cantidad[]" type="number" min="1" value="1" required class="cantidad-input">
</label>
<button type="button" class="btn btn-sec quitar-linea">Quitar</button>
</div>
</div>
<button type="button" class="btn btn-sec" id="agregar-linea">+ Agregar producto</button>
<div class="total-venta">Total estimado: <strong id="total-estimado">₡0,00</strong>
</div>
<button class="btn" type="submit">Confirmar venta</button>
</form>
<template id="plantilla-linea">
<div class="linea-venta">
<label>Producto<select name="producto_id[]" class="producto-select" required>
<option value="">Seleccione</option>
<?php foreach($productos as $x):
?>
<option value="<?= $x['id']
?>" data-precio="<?= $x['precio_venta']
?>" data-stock="<?= $x['existencia']
?>">
<?= escapar($x['codigo'].' - '.$x['nombre'].' (stock '.$x['existencia'].')')
?>
</option>
<?php  endforeach;
?>
</select>
</label>
<label>Cantidad<input name="cantidad[]" type="number" min="1" value="1" required class="cantidad-input">
</label>
<button type="button" class="btn btn-sec quitar-linea">Quitar</button>
</div>
</template>
<?php include '../plantilla_pie.php';
?>