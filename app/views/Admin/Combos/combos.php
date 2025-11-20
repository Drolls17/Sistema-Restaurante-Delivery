<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['unabled'])){
    $ComboController=new ComboController();
    $ComboController->deshabilitar();
}
?>

        <h1 class="text-center mb-4">Combos Disponibles</h1>

        <div class="mb-4 text-end">
            <a href="<?=BASE_URL?>combos/agregar" class="btn btn-primary">Agregar Combo</a>
        </div>

        <div class="row">
            <?php foreach($data['combos'] as $c): ?>
                <article class="col-md-4 mb-4">
                    <div class="card h-100 d-flex flex-column">
                        <div class="card-body text-center d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><?= $c['nombre_combo'] ?></h5>
                                <p class="card-text"><?= $c['descripcion_combo'] ?></p>
                                <p class="fw-bold mb-1">Precio: S/<?= $c['precio_combo'] ?></p>
                                <p class="<?= $c['estado'] == 1 ? 'text-success' : 'text-danger' ?>">
                                    <?= $c['estado'] == 1 ? 'Disponible' : 'No Disponible' ?>
                                </p>
                            </div>
                            <form action="<?=BASE_URL?>combos/actualizar" method="POST">
                                <input type="hidden" name="id_combo" value="<?= $c['id_combo'] ?>">
                                <button class="btn btn-info mt-3" type="submit" name="actualizar">Editar</button>
                            </form>
                        </div>
                        <div class="border-top p-3">
                            <form method="POST" action="">
                                <input type="hidden" name="id_combo" value="<?= $c['id_combo'] ?>">
                                <button class="btn btn-danger w-100" name="unabled">Deshabilitar</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>