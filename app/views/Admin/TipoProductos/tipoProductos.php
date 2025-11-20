<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['unabled'])){
    $tipoController=new TipoProductosController();
    $tipoController->deshabilitar();
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['enabled'])){
    $tipoController=new TipoProductosController();
    $tipoController->habilitar();
}

?>
<h1 class="text-center mb-4">Tipos de Productos Disponibles</h1>
    <div class="mb-4 text-end">
        <a href="<?=BASE_URL?>tipoProductos/agregar" class="btn btn-primary">Agregar Tipo de producto</a>
    </div>
    <div class="row">
        <?php foreach($data['tipos'] as $tp):?>
            <article class="col-md-4 mb-4">
                <div class="card h-100 d-flex flex-column">
                    <img src="<?= $tp['referencia']?>" alt="<?= $tp['nombre_tipo_producto']?>" class="card-img-top img-thumbnail" style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title"><?= $tp['nombre_tipo_producto']?></h5>
                            <p class="card-text"><?= $tp['descripcion_tipo_producto']?></p>
                            <p class="<?=$tp['estado']==1 ? 'text-success' : 'text-danger' ?>">
                                <?=$tp['estado']==1 ? 'Disponible' : 'No Disponible' ?>
                            </p>
                        </div>
                        <form action="<?=BASE_URL?>tipoProductos/actualizar" method="POST">
                            <input type="hidden" name="id" value="<?= $tp['id_tipo_producto']?>">
                            <button class="btn btn-info mt-3" type="submit" name="actualizarTipo">Editar</button>
                        </form>
                    </div>
                    <div class="border-top p-3">
                        <?php if($tp['estado']==1):?>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?=$tp['id_tipo_producto']?>">
                            <button class="btn btn-danger w-100" name="unabled">Deshabilitar</button>
                        </form>
                        <?php else:?>
                        <form method="POST" action="">
                            <input type="hidden" name="id" value="<?=$tp['id_tipo_producto']?>">
                            <button class="btn btn-success w-100" name="enabled">Habilitar</button>
                        </form>
                        <?php endif;?>
                    </div>
                </div>
            </article>
        <?php endforeach;?>
    </div>