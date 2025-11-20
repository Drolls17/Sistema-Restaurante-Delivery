<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizarTipo'])){
    $tipoController=new TipoProductosController();
    $tipos=$tipoController->obtenerPorID();
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizacionCompleta'])){
    $tipoController=new TipoProductosController();
    $tipoController->actualizarTipo();
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Actualizar registro de tipo de producto</h4>
            
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="id_tipo_prod_visible" name="id_tipo_prod_visible" placeholder="" aria-label="First name" value="<?=$tipos['id_tipo_producto']?>" disabled readonly>
        <input type="hidden" class="form-control" id="id_tipo_prod" name="id_tipo_prod" placeholder="" aria-label="First name" value="<?=$tipos['id_tipo_producto']?>" readonly>
    </div>
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del tipo de producto" aria-label="First name" value="<?=$tipos['nombre_tipo_producto']?>">
    </div>
    <div class="col-md-6">
        <label for="dni" class="form-label">Descripcion</label>
        <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripcion del tipo prpducto" value="<?=$tipos['descripcion_tipo_producto']?>">
    </div>
    <div class="col-md-4">
        <label for="user" class="form-label">Imagen</label>
        <input type="text" class="form-control" id="img" name="img" placeholder="URL de la imagen'" value="<?=$tipos['referencia']?>">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="actualizacionCompleta">Actualizar Tipo de Producto</button>
        <button type="reset" class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
        </div>
    </div>
</div>