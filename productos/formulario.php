<?php
$rutaBase= '../';
require_once '../auth/seguridad.php';
requiereSesion();
require_once '../conexion/conexion.php';
$id= (int)($_GET['id']??0);
$x= ['codigo'=>'', 'nombre'=>'', 'descripcion'=>'', 'categoria_id'=>'', 'precio_compra'=>'0', 'precio_venta'=>'0', 'existencia'=>'0', 'stock_minimo'=>'5'];
if($id){
    $s= $conexion->prepare('SELECT * FROM productos WHERE id=?');
    $s->execute([$id]);
    $dato= $s->fetch();
    if(!$dato){
        http_response_code(404);
        exit('Producto no encontrado');
    }
    $x= $dato;
}
$categorias= $conexion->query('SELECT id,nombre FROM categorias ORDER BY nombre')->fetchAll();
$error= '';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $codigo= trim($_POST['codigo']??'');
    $nombre= trim($_POST['nombre']??'');
    $desc= trim($_POST['descripcion']??'');
    $cat= ($_POST['categoria_id']??'')!==''?(int)$_POST['categoria_id']: null;
    $pc= filter_var($_POST['precio_compra']??null, FILTER_VALIDATE_FLOAT);
    $pv= filter_var($_POST['precio_venta']??null, FILTER_VALIDATE_FLOAT);
    $ex= filter_var($_POST['existencia']??null, FILTER_VALIDATE_INT);
    $sm= filter_var($_POST['stock_minimo']??null, FILTER_VALIDATE_INT);
    if($codigo===''||$nombre===''||$pc===false||$pv===false||$ex===false||$sm===false||$pc<0||$pv<0||$ex<0||$sm<0){
        $error= 'Revise los campos obligatorios y use valores numéricos iguales o mayores que cero.';
    }
    else{
        try{
            if($id){
                $s= $conexion->prepare('UPDATE productos SET codigo=?,nombre=?,descripcion=?,categoria_id=?,precio_compra=?,precio_venta=?,existencia=?,stock_minimo=? WHERE id=?');
                $s->execute([$codigo, $nombre, $desc, $cat, $pc, $pv, $ex, $sm, $id]);
            }
            else{
                $s= $conexion->prepare('INSERT INTO productos(codigo,nombre,descripcion,categoria_id,precio_compra,precio_venta,existencia,stock_minimo) VALUES(?,?,?,?,?,?,?,?)');
                $s->execute([$codigo, $nombre, $desc, $cat, $pc, $pv, $ex, $sm]);
            }
            $_SESSION['mensaje']= 'Producto guardado correctamente.';
            header('Location: listar.php');
            exit;
        }
        catch(PDOException $e){
            $error= $e->getCode()==='23000'?'El código ya existe. Utilice uno diferente.': 'No se pudo guardar el producto.';
        }
    }
    $x= array_merge($x, ['codigo'=>$codigo, 'nombre'=>$nombre, 'descripcion'=>$desc, 'categoria_id'=>$cat, 'precio_compra'=>$_POST['precio_compra'], 'precio_venta'=>$_POST['precio_venta'], 'existencia'=>$_POST['existencia'], 'stock_minimo'=>$_POST['stock_minimo']]);
}
$titulo= $id?'Editar producto': 'Nuevo producto';
include '../plantilla_cabecera.php';
?>
<h1>
<?= escapar($titulo)
?>
</h1>
<?php if($error):
?>
<div class="error">
<?= escapar($error)
?>
</div>
<?php  endif;
?>
<form method="post" class="panel formulario">
<div class="dos-columnas">
<label>Código *<input name="codigo" required maxlength="40" value="<?= escapar($x['codigo'])
?>">
</label>
<label>Nombre *<input name="nombre" required maxlength="120" value="<?= escapar($x['nombre'])
?>">
</label>
<label>Categoría<select name="categoria_id">
<option value="">Sin categoría</option>
<?php foreach($categorias as $c):
?>
<option value="<?= $c['id']
?>" <?= (string)$x['categoria_id']===(string)$c['id']?'selected':''
?>>
<?= escapar($c['nombre'])
?>
</option>
<?php  endforeach;
?>
</select>
</label>
<label>Precio de compra (₡) *<input type="number" name="precio_compra" min="0" step="0.01" required value="<?= escapar($x['precio_compra'])
?>">
</label>
<label>Precio de venta (₡) *<input type="number" name="precio_venta" min="0" step="0.01" required value="<?= escapar($x['precio_venta'])
?>">
</label>
<label>Existencia inicial *<input type="number" name="existencia" min="0" step="1" required value="<?= escapar($x['existencia'])
?>" <?= $id?'readonly title="La existencia se modifica mediante movimientos de inventario"':''
?>>
</label>
<label>Stock mínimo *<input type="number" name="stock_minimo" min="0" step="1" required value="<?= escapar($x['stock_minimo'])
?>">
</label>
</div>
<label>Descripción<textarea name="descripcion" rows="3">
<?= escapar($x['descripcion'])
?>
</textarea>
</label>
<div class="acciones">
<button class="btn">Guardar</button>
<a class="btn btn-sec" href="listar.php">Cancelar</a>
</div>
</form>
<?php include '../plantilla_pie.php';
?>