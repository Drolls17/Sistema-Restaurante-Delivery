<?php
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agregar'])){
$controlador=new NumMesaController();
$controlador->agregarMesa();
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Agregar registro</h4>
            <form class="row g-3" method="POST" action="">
                <div class="col-md-6">
                    <label for="dni" class="form-label">Numero</label>
                    <input type="text" class="form-control" id="num" name="num" placeholder="Numero de la Mesa" value="">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary" name="agregar">Agregar Mesa</button>
                    <button type="reset" class="btn btn-secondary" >Limpiar</button>
                </div>
            </form>
        </div>
    </div>
</div>