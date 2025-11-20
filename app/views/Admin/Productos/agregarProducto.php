<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agregarProducto'])){
    $productoController=new ProductoController();
    $productoController->agregarProducto();
}
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Añadir nuevo producto</h4>
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" aria-label="Product name" value="">
    </div>
    <div class="col-md-6">
        <label for="desc" class="form-label">Descripción del producto</label>
        <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripción del producto">
    </div>
    <div class="col-md-4">
        <label for="price" class="form-label">Precio</label>
        <input type="text" class="form-control" id="price" name="price" placeholder="ex. '10.30'">
    </div>
    <div class="mb-3">
        <label for="img" class="form-label">Imagen</label>
        <input type="text" class="form-control" id="img" name="img" value="" placeholder="Coloque una url de imagen">
    </div>
    <div class="col-12">
        <select class="form-select" id="categ" name="categ" aria-label="Disabled select example">
            <option selected>Selecciona un tipo</option>
            <?php foreach($data['productos'] as $tp):?>
            <option value="<?= $tp['id_tipo_producto']?>"><?= $tp['nombre_tipo_producto']?></option>
            <?php endforeach;?>
        </select>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="agregarProducto">Agregar Producto</button>
        <button type="reset"class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
    </div>
</div>
