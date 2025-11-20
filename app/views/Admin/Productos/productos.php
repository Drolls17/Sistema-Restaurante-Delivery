<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['unabled'])){
    $productoController=new ProductoController();
    $productoController->deshabilitar();
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['enabled'])){
    $productoController=new ProductoController();
    $productoController->habilitar();
}

$controlador=new ProductoController();
$categorias=$controlador->cargarCategorias();

?>
    <h1 class="text-center mb-4">Productos Disponibles</h1>
    <hr>
    <br>
    <nav class="navbar bg-light p-3 rounded">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h5">Filtros</span>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" id="categoria" onchange="location.href='http://localhost/app-restaurante/public/index.php?url=productos&categoria=' + this.value">
                    <option selected>Categorías</option>
                    <option value="">Todos</option>
                    <?php foreach($categorias as $cat):?>
                    <option value="<?=$cat['id_tipo_producto']?>"><?=$cat['nombre_tipo_producto']?></option>
                    <?php endforeach;?>
                </select>
            </div>
        </div>
    </nav>
    <br>
    <hr>
    <div class="mb-4 text-end">
        <a href="<?=BASE_URL?>productos/agregar" class="btn btn-primary">Agregar producto</a>
    </div>
    <div class="row">
        <?php foreach($data['productos'] as $products): ?>
            <article class="col-md-4 mb-4">
                <div class="card h-100 d-flex flex-column">
                    <img src="<?= $products['imagen'] ?>" alt="<?= $products['nombre'] ?>" class="card-img-top img-thumbnail" style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title"><?= $products['nombre'] ?></h5>
                            <p class="card-text"><?= $products['descripcion'] ?></p>
                            <p class="fw-bold mb-1">Precio: S/<?= $products['precio'] ?></p>
                            <p class="<?= $products['estado'] == 1 ? 'text-success' : 'text-danger' ?>">
                                <?= $products['estado'] == 1 ? 'Disponible' : 'No Disponible' ?>
                            </p>
                        </div>
                        <form action="<?=BASE_URL?>productos/actualizar" method="POST">
                            <input type="hidden" name="id" value="<?= $products['id'] ?>">
                            <button class="btn btn-info mt-3" type="submit" name="actualizar">Editar</button>
                        </form>
                    </div>
                    <div class="border-top p-3">
                        <?php if($products['estado']==1):?>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?= $products['id'] ?>">
                            <button class="btn btn-danger w-100" name="unabled" onclick="confirmar()">Deshabilitar</button>
                        </form>
                        <?php else:?>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?=$products['id']?>">
                            <button class="btn btn-success w-100" name="enabled" onclick="alert('Hola')">Habilitar</button>
                        </form>
                        <?php endif;?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<script>
    function confirmar(){
        
    }
</script>
