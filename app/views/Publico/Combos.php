<?php if (!empty($combos)): ?>
    <div class="container py-4">
        <h2 class="text-center mb-4">Combos disponibles</h2>

        <div class="row">
            <?php foreach ($combos as $combo): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= $combo['nombre_combo'] ?></h5>
                            <p class="card-text"><?= $combo['descripcion_combo'] ?></p>
                            <p class="fw-bold">S/ <?= number_format($combo['precio_combo'], 2) ?></p>
                            <button class="btn btn-danger w-100" onclick="verCombo(<?= $combo['id_combo'] ?>)">
                                Ver Combo
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <h3>No hay combos disponibles</h3>
    </div>
<?php endif; ?>
<!-- Modal -->
<div class="modal fade" id="modalCombo" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="comboTitulo">Combo</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="comboContenido">
        Cargando información...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <!-- Botón Hacer Pedido -->
        <button type="button" class="btn btn-danger" id="btnHacerPedidoCombo">Hacer Pedido</button>
      </div>
    </div>
  </div>
</div>

<script>
let comboActual = null;

function verCombo(id) {
    fetch(`<?= BASE_URL ?>combo/getComboAjax&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (!data) {
                document.getElementById("comboContenido").innerHTML = "Error: Combo no encontrado";
                return;
            }

            comboActual = data; // guardamos combo actual para usar en Hacer Pedido

            document.getElementById("comboTitulo").innerText = data.combo.nombre_combo;

            let html = `
                <p><strong>Descripción:</strong> ${data.combo.descripcion_combo}</p>
                <p><strong>Precio:</strong> S/ ${parseFloat(data.combo.precio_combo).toFixed(2)}</p>
                <hr>
                <strong>Incluye:</strong>
                <ul class="list-group">
            `;

            data.productos.forEach(p => {
                html += `<li class="list-group-item">${p.nombre_producto} x${p.cantidad}</li>`;
            });

            html += "</ul>";

            document.getElementById("comboContenido").innerHTML = html;

            new bootstrap.Modal(document.getElementById("modalCombo")).show();
        });
}

// Botón Hacer Pedido dentro del modal
document.getElementById("btnHacerPedidoCombo").addEventListener("click", () => {
    if (!comboActual) return;

    const data = new FormData();
    data.append('id', comboActual.combo.id_combo);
    data.append('nombre', comboActual.combo.nombre_combo);
    data.append('precio', comboActual.combo.precio_combo);
    data.append('imagen', comboActual.combo.imagen_combo ?? ''); // si tienes imagen del combo
    data.append('cantidad', 1);

    fetch('<?= BASE_URL ?>pedido/agregar', {
        method: 'POST',
        body: data
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert(res.mensaje);
            // Cerrar modal si quieres
            bootstrap.Modal.getInstance(document.getElementById("modalCombo")).hide();
        } else {
            alert('Error al agregar al carrito');
        }
    })
    .catch(err => console.error(err));
});
</script>
