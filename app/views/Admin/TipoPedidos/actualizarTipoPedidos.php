<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizar'])){
    $controlador=new TipoPedidoController();
    $controlador->actualizarTipoPedido();
}



?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Agregar registro de tipo de pedido</h4>
            <form class="row g-3" method="POST" action="">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="id_tipo_pedido_visible" name="id_tipo_pedido_visible" placeholder="" aria-label="First name" value="<?=$data['id_tipo_pedido']?>" disabled readonly>
                    <input type="hidden" class="form-control" id="id_tipo_pedido" name="id_tipo_pedido" placeholder="" aria-label="First name" value="<?=$data['id_tipo_pedido']?>" readonly>
                </div>
                <div class="col-md-6">
                    <label for="dni" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripcion del tipo de pago" value="<?=$data['descripcion_tipo_pedido']?>">
                </div>
                <div class="col-md-4">
                    <label for="user" class="form-label">Icono</label>
                    <input type="text" class="form-control" id="ref" name="ref" placeholder="URL del Icono'" value="<?=$data['referencia']?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary" name="actualizar">Actualizar Tipo de Pedido</button>
                    <button type="reset" class="btn btn-secondary" >Limpiar</button>
                </div>
            </form>
        </div>
    </div>
</div>