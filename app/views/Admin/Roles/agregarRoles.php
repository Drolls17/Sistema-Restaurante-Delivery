<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agregar'])){
    $controlador=new RolController();
    $controlador->agregarRol();
}

?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Añadir registro de rol</h4>
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" aria-label="Rol name" value="">
    </div>
    <div class="col-md-6">
        <label for="dni" class="form-label">Descripcion de rol</label>
        <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripcion de rol">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="agregar">Agregar Rol</button>
        <button type="reset"class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
        </div>
    </div>
</div>