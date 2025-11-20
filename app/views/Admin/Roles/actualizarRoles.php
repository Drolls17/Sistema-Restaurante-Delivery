<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit'])){
    $controlador=new RolController();
    $datos=$controlador->obtenerPorId();
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizar'])){
    $controlador=new RolController();
    $controlador->actualizarRol();
}

?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Actualizar registro de rol</h4>
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="id_rol_visible" name="id_rol_visible" placeholder="" aria-label="First name" value="<?=$datos['id_rol']?>" disabled readonly>
        <input type="hidden" class="form-control" id="id_rol" name="id_rol" placeholder="" aria-label="First name" value="<?=$datos['id_rol']?>" readonly>
    </div>
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" aria-label="Rol name" value="<?=$datos['nombre_rol']?>">
    </div>
    <div class="col-md-6">
        <label for="dni" class="form-label">Descripcion de rol</label>
        <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripcion" value="<?=$datos['descripcion_rol']?>">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="actualizar">Actualizar Rol</button>
        <button type="reset"class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
        </div>
    </div>
</div>