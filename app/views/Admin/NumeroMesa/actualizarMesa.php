<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizacionCompleta'])){
    $controlador=new NumMesaController();
    $controlador->actualizarMesa();
}



?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Actualizar registro </h4>
            
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="id_tipo_pago_visible" name="id_tipo_pago_visible" placeholder="" aria-label="First name" value="<?=$data['id_mesa']?>" disabled readonly>
        <input type="hidden" class="form-control" id="id_mesa" name="id_mesa" placeholder="" aria-label="First name" value="<?=$data['id_mesa']?>" readonly>
    </div>
    <div class="col-md-6">
        <label for="dni" class="form-label">Número</label>
        <input type="text" class="form-control" id="num" name="num" placeholder="Numero de Mesa" value="<?=$data['numero_mesa']?>">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="actualizacionCompleta">Actualizar Mesa</button>
        <button type="reset" class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
        </div>
    </div>
</div>



