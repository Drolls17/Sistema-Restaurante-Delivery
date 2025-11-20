<?php
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agregarCombo'])) {
    $ComboController = new ComboController();
    $ComboController->agregarCombo();
}
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Añadir nuevo Combo</h4>
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre del Combo" aria-label="Product name" value="">
    </div>
    <div class="container mt-4 position-relative" style="max-width: 300px;">
  <label for="searchInput" class="form-label">Buscar productos</label>
  <input type="text" class="form-control" id="searchInput" placeholder="Buscar producto..." autocomplete="off">
  <ul class="list-group position-absolute w-100" id="dropdownResults" style="z-index: 1000; display: none;"></ul>
</div>

<div class="col-12 mt-3">
  <h6>Productos seleccionados:</h6>
  <ul id="listaSeleccionados" class="list-group"></ul>
</div>


    <div class="col-md-6">
        <label for="desc" class="form-label">Descripción del Combo</label>
        <input type="text" class="form-control" id="desc" name="desc" placeholder="Descripción del producto">
    </div>
    <div class="col-md-4">
        <label for="price" class="form-label">Precio</label>
        <input type="text" class="form-control" id="price" name="price" placeholder="ex. '10.30'">
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="agregarCombo">Agregar Combo</button>
        <button type="reset"class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
<script>
const productos = <?= json_encode($data['productos']) ?>;
const dropdown = document.getElementById('dropdownResults');
const input = document.getElementById('searchInput');
const lista = document.getElementById('listaSeleccionados');
const seleccionados = new Map(); // id => nombre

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

function agregarElemento(id, nombre) {
  const item = document.createElement('li');
  item.className = 'list-group-item d-flex justify-content-between align-items-center';
  item.dataset.id = id;

  const nombreSpan = document.createElement('span');
  nombreSpan.textContent = nombre;

  const cantidadInput = document.createElement('input');
  cantidadInput.type = 'number';
  cantidadInput.name = `cantidades[${id}]`;
  cantidadInput.min = 1;
  cantidadInput.value = 1;
  cantidadInput.className = 'form-control w-25 me-2';

  const eliminarBtn = document.createElement('button');
  eliminarBtn.type = 'button';
  eliminarBtn.className = 'btn btn-danger btn-sm';
  eliminarBtn.textContent = 'Quitar';
  eliminarBtn.onclick = function () {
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



