<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agregarTipoProducto'])){
    $tipoController=new TipoProductosController();
    $tipoController->agregarTipoProducto();
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Añadir nuevo tipo producto</h4>
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" aria-label="Type Product name" value="">
    </div>
    <div class="col-md-6">
        <label for="desc" class="form-label">Descripción del producto</label>
        <input type="text" class="form-control" id="descTipo" name="descTipo" placeholder="Descripción del tipo de producto">
    </div>
    <div class="mb-3">
        <label for="img" class="form-label">Referencia</label>
        <input type="text" class="form-control" id="imgTipo" name="imgTipo" value="" placeholder="Coloque una url de imagen">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="agregarTipoProducto">Agregar Tipo de Producto</button>
        <button type="reset"class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
    </div>
</div>
