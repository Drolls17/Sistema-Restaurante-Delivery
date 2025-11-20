<style>
    .setting-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid #eee;
        transition: background 0.2s;
        cursor: pointer;
    }
    .setting-item:hover {
        background: #f8f9fa;
    }
    .setting-left {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 1.1rem;
    }
    .setting-left i {
        font-size: 1.4rem;
    }

    .btn-edit {
        border: none;
        padding: 6px 12px;
        border-radius: 12px;
        background: rgba(0, 123, 255, 0.1);
        color: #0d6efd;
        transition: 0.2s;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .btn-edit:hover {
        background: rgba(0, 123, 255, 0.25);
        color: #0a58ca;
    }
</style>
<div class="container py-4">
    <h3 class="mb-4">Tipos de pedido</h3>
    <div class="btn-group" role="group">
        <a href="<?=BASE_URL?>tipoPedido/agregar" class="btn btn-primary">Agrega un tipo de pedido </a>
    </div>
    <hr>
     <?php foreach($data['tipos'] as $tipos):?>
    <div class="setting-item">
        <div class="setting-left">
            <i class="<?= $tipos['referencia']?>"></i>
            <span><?= $tipos['descripcion_tipo_pedido']?></span>
        </div>
        <div>
            <div class="form-check form-switch m-0">
                <?php if($tipos['estado']==1):?>
                <input class="form-check-input" type="checkbox" checked onchange="cambiarEstado(<?=$tipos['id_tipo_pedido']?>, this)"><p id="indicador"></p>
                <?php else:?>
                <input class="form-check-input" type="checkbox" onchange="cambiarEstado(<?=$tipos['id_tipo_pedido']?>, this)"><p id="indicador"></p>
                <?php endif;?>
            </div>
            <button class="btn-edit" onclick="pasarActualizar(<?=$tipos['id_tipo_pedido']?>)">
            <i class="bi bi-pencil-square"></i> Editar
            </button>
        </div>
    </div>
    <?php endforeach;?>
</div>
<script>
    function pasarActualizar(id){
        window.location.href = "http://localhost/app-restaurante/public/index.php?url=tipoPedido/actualizar&id="+id;
    }
    function cambiarEstado(id, elemento){
    let estado = elemento.checked ? 1:0;
    let text = document.getElementById('indicador');
    fetch("http://localhost/app-restaurante/public/index.php?url=tipoPedido/cambioEstado", {
        method:'POST',
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `id=${id}&estado=${estado}`
    })
    .then(respuesta => respuesta.text())
    .then(resultado => {
    // if(estado==1){
    //     text.textContent='Habilitado';
    // }
    // else {
    //     text.textContent='Deshabilitado';   
    // }
    alert('Exito al cambiar estados');
    })
    .catch(error => {
    alert('Error 404');
    });
}
</script>