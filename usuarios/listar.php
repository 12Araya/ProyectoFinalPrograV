<?php
$rutaBase= '../';
require_once '../auth/seguridad.php';
requiereSesion();
if(($_SESSION['usuario_rol']??'')!=='admin'){
    $_SESSION['error'] = "Acceso restringido a administradores.";
    header("Location: ../index.php");
    exit;
}
require_once '../conexion/conexion.php';
$error= '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nombre= trim($_POST['nombre']??'');
    $correo= trim($_POST['correo']??'');
    $clave= $_POST['contrasena']??'';
    $rol= ($_POST['rol']??'vendedor')==='admin'?'admin': 'vendedor';
    if($nombre===''||!filter_var($correo, FILTER_VALIDATE_EMAIL)||strlen($clave)<8)$error= 'Ingrese nombre, correo válido y contraseña de al menos 8 caracteres.';
    else{
        try{
            $s= $conexion->prepare('INSERT INTO usuarios(nombre,correo,contrasena,rol) VALUES(?,?,?,?)');
            $s->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT), $rol]);
            $_SESSION['mensaje']= 'Usuario creado.';
            header('Location: listar.php');
            exit;
        }
        catch(PDOException $e){
            $error= 'El correo ya está registrado o no se pudo crear el usuario.';
        }
    }
}
$usuarios= $conexion->query('SELECT id,nombre,correo,rol,activo,creado_en FROM usuarios ORDER BY nombre')->fetchAll();
$titulo= 'Usuarios';
include '../plantilla_cabecera.php';
?>
<h1>Usuarios</h1>
<p class="muted">Solo el administrador puede crear usuarios.</p>
<?php if($error):
?>
<div class="error">
<?= escapar($error)
?>
</div>
<?php  endif;
?>
<form method="post" class="panel">
<h2>Crear usuario</h2>
<div class="dos-columnas">
<label>Nombre<input name="nombre" required maxlength="100">
</label>
<label>Correo<input type="email" name="correo" required maxlength="120">
</label>
<label>Contraseña (mínimo 8 caracteres)<input type="password" name="contrasena" minlength="8" required>
</label>
<label>Rol<select name="rol">
<option value="vendedor">Vendedor</option>
<option value="admin">Administrador</option>
</select>
</label>
</div>
<button class="btn">Crear usuario</button>
</form>
<div class="tabla-wrap">
<table>
<thead>
<tr>
<th>Nombre</th>
<th>Correo</th>
<th>Rol</th>
<th>Estado</th>
<th>Creado</th>
</tr>
</thead>
<tbody>
<?php foreach($usuarios as $u):
?>
<tr>
<td>
<?= escapar($u['nombre'])
?>
</td>
<td>
<?= escapar($u['correo'])
?>
</td>
<td>
<?= escapar($u['rol'])
?>
</td>
<td>
<?= $u['activo']?'Activo':'Inactivo'
?>
</td>
<td>
<?= escapar($u['creado_en'])
?>
</td>
</tr>
<?php  endforeach;
?>
</tbody>
</table>
</div>
<?php include '../plantilla_pie.php';
?>