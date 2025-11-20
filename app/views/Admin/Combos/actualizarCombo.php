<?php
$combo = $data['combo'];
$productosCombo = $data['productoscombos'];
$productos = $data['productos'];
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizar'])){
    $comboController= new ComboController();
    $combos=$comboController->paraIdCombo();
    $productosCombo = $comboController->obtenerProductosDelCombo();
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edicionCompleta'])){
    $comboController=new ComboController();
    $comboController->actualizarCombo();
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Actualizar registro de combo</h4>
            
<form class="row g-3" method="POST" action="<?=BASE_URL?>combos/actualizar">
    <input type="text" class="form-control" id="id_prod_visible" name="id_prod_visible" placeholder="" aria-label="First name" value="<?=$combos['id_combo'] ?>" disabled readonly>
    <input type="hidden" name="id_combo" value="<?= $combos['id_combo'] ?>">

    <div class="input-group mb-3">
        <input type="text" class="form-control" name="nombre" value="<?= $combos['nombre_combo'] ?>">
    </div>

    <div class="col-md-6">
        <label>Descripción</label>
        <input type="text" class="form-control" name="desc" value="<?= $combos['descripcion_combo'] ?>">
    </div>

    <div class="col-md-4">
        <label>Precio</label>
        <input type="text" class="form-control" name="price" value="<?= $combos['precio_combo'] ?>">
    </div>

    <!-- Buscador -->
    <div class="container mt-4 position-relative" style="max-width: 300px;">
        <label class="form-label">Buscar productos</label>
        <input type="text" class="form-control" id="searchInput" placeholder="Buscar producto..." autocomplete="off">
        <ul class="list-group position-absolute w-100" id="dropdownResults" style="z-index:1000; display:none;"></ul>
    </div>

    <!-- Productos seleccionados -->
    <div class="col-12 mt-3">
        <h6>Productos seleccionados:</h6>
        <ul id="listaSeleccionados" class="list-group"></ul>
    </div>
    <script>
        const productosSeleccionados = <?= json_encode($productosCombo ?? []) ?>;

        document.addEventListener('DOMContentLoaded', function () {
            productosSeleccionados.forEach(p => {
            seleccionados.set(p.idp, p.nombrep);
            agregarElemento(p.idp, p.nombrep, p.cantidad);
            });
        });
    </script>

    <div class="col-12">
        <input type="hidden" name="id_combo" value="<?= $combos['id_combo'] ?>">
        <button type="submit" class="btn btn-primary" name="edicionCompleta">Actualizar Combo</button>
        <button type="reset" class="btn btn-secondary" >Limpiar</button>
    </div>
</form>




<script>
const productos = <?= json_encode($productos) ?>;
const productosCombo = <?= json_encode($productosCombo) ?>;

const dropdown = document.getElementById('dropdownResults');
const input = document.getElementById('searchInput');
const lista = document.getElementById('listaSeleccionados');
const seleccionados = new Map();


    input.addEventListener('input', function () {
      const query = this.value.toLowerCase();
      dropdown.innerHTML = '';
      dropdown.style.display = 'none';

      if (query.length === 0) return;

      const filtrados = productos.filter(p => p.nombre.toLowerCase().includes(query));
      if (filtrados.length === 0) return;

      filtrados.forEach(p => {
        if (seleccionados.has(p.id)) return; // evitar duplicados

        const item = document.createElement('li');
        item.className = 'list-group-item list-group-item-action';
        item.textContent = p.nombre;
        item.onclick = () => {
          seleccionados.set(p.id, p.nombre);
          agregarElemento(p.id, p.nombre);
          input.value = '';
          dropdown.style.display = 'none';
        };
        dropdown.appendChild(item);
      });

      dropdown.style.display = 'block';
    });


function agregarElemento(id, nombre, cantidadInicial = 1) {
    const item = document.createElement('li');
    item.className = 'list-group-item d-flex justify-content-between align-items-center';

    const nombreSpan = document.createElement('span');
    nombreSpan.textContent = nombre;

    const cantidadInput = document.createElement('input');
    cantidadInput.type = 'number';
    cantidadInput.name = `cantidades[${id}]`;
    cantidadInput.min = 1;
    cantidadInput.value = cantidadInicial;
    cantidadInput.className = 'form-control w-25 me-2';

    const eliminarBtn = document.createElement('button');
    eliminarBtn.type = 'button';
    eliminarBtn.className = 'btn btn-danger btn-sm';
    eliminarBtn.textContent = 'Quitar';
    eliminarBtn.onclick = () => {
        seleccionados.delete(id);
        item.remove();
    };

    const controles = document.createElement('div');
    controles.className = 'd-flex align-items-center';
    controles.appendChild(cantidadInput);
    controles.appendChild(eliminarBtn);

    item.appendChild(nombreSpan);
    item.appendChild(controles);
    lista.appendChild(item);
}
</script>
