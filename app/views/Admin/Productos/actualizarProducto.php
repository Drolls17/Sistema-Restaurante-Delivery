<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizar'])){
    $productoController= new ProductoController();
    $productos=$productoController->paraIdProducto();
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edicionCompleta'])){
    $productoController=new ProductoController();
    $productoController->actualizarProducto();
}

?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Actualizar registro de producto</h4>
            
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="id_prod_visible" name="id_prod_visible" placeholder="" aria-label="First name" value="<?=$productos['id'] ?>" disabled readonly>
        <input type="hidden" class="form-control" id="id_prod" name="id_prod" placeholder="" aria-label="First name" value="<?=$productos['id'] ?>" readonly>
    </div>
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del producto" aria-label="First name" value="<?=$productos['nombre'] ?>">
    </div>
    <div class="col-md-6">
        <label for="dni" class="form-label">Descripcion</label>
        <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripcion del prpducto" value="<?=$productos['descripcion'] ?>">
    </div>
    <div class="col-md-6">
        <label for="telf" class="form-label">Precio</label>
        <input type="text" class="form-control" id="price" name="price" placeholder="ex. '10,50'" value="<?=$productos['precio'] ?>">
    </div>
    <div class="col-md-4">
        <label for="user" class="form-label">Imagen</label>
        <input type="text" class="form-control" id="img" name="img" placeholder="URL de la imagen'" value="<?=$productos['imagen'] ?>">
    </div>
    <div class="col-12">
        <select class="form-select" id="tipo" name="tipo" aria-label="Disabled select example">
            <option selected value="">Seleccione un tipo de producto</option>
            <?php foreach($data['productos'] as $tp):?>
            <option value="<?= $tp['id_tipo_producto']?>"><?= $tp['nombre_tipo_producto']?></option>
            <?php endforeach;?>
        </select>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="edicionCompleta">Actualizar Producto</button>
        <button type="reset" class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
        </div>
    </div>
</div>