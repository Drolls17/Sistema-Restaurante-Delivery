<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['unabled'])){
    $controlador=new RolController();
    $controlador->deshabilitarRol();
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['habilitar'])){
    $controlador=new RolController();
    $controlador->habilitarRol();
}

?>
<style>
    .roles-contenedor{
        position: relative; border-radius: 15px; padding:20px; width:100%; background:#f8f9fa;
    }
</style>
<main class="roles-contenedor">
<div class="d-flex justify-content-center align-items-center mb-4">
    <h1 class="text-center">Listado de todos los roles</h1>
</div>
<hr>
<div class="col-10 mx-auto mb-3">
    <div class="btn-group" role="group">
        <a href="<?=BASE_URL?>roles/agregar" class="btn btn-primary">Agrega un nuevo rol</a>
    </div>
    <br>
    <br>
    <form class="d-flex ms-lg-3" role="search">
        <input class="form-control form-control-sm me-2" type="search" placeholder="Buscar rol..." aria-label="Search">
        <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-search"></i></button>
    </form>
    <br>
    <hr>
<div class="table-responsive" style="max-height: 300px; overflow-y: auto">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <?php foreach($data['roles'] as $rol):?>
                    <td><?=$rol['id_rol']?></td>
                    <td><?=$rol['nombre_rol']?></td>
                    <td><?=$rol['descripcion_rol']?></td>
                    <td><?=$rol['estado'] == 1 ? 'Habilitado' : 'Deshabilitado' ?></td>
                    <td style="width: 1%; white-space: nowrap">
                        <!-- <a class="btn btn-info" href="<?=BASE_URL?>empleados/actualizar"><i class="bi bi-pencil"></i></a> -->
                        <form action="<?=BASE_URL?>roles/actualizar" method="POST">
                            <input type="hidden" name="id" value="<?=$rol['id_rol']?>">
                            <button class="btn btn-info" type="submit" name="edit"><i class="bi bi-pencil"></i></button>
                        </form>
                        <?php if($rol['estado']==1):?>
                        <form action="" method="POST">
                            <input type="hidden" name="id" value="<?=$rol['id_rol']?>">
                            <button class="btn btn-danger" name="unabled">Deshabilitar</button>
                        </form>
                        <?php else:?>
                        <form action="" method="POST">
                            <input type="hidden" name="id" value="<?=$rol['id_rol']?>">
                            <button class="btn btn-success" name="habilitar">Habilitar</button>
                        </form>
                        <?php endif;?>
                    </td>
                </tr>
                <?php endforeach;?>
        </tbody>
    </table>
</div>
</div>
</main>