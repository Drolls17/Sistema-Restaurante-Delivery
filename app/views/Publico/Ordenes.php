<?php
// Esta vista recibe: $ordenesMesa y $ordenesDelivery
?>

<div class="container mt-5">
  <h2 class="text-center mb-4 fw-bold text-primary">Órdenes del Día</h2>

  <div class="row">
    <div class="col-md-6">
      <h4 class="text-center text-info"> Pedidos en Mesa</h4>
      <?php if (!empty($ordenesMesa)): ?>
        <?php foreach ($ordenesMesa as $orden): ?>
          <div class="card mb-3 border-info">
            <div class="card-body">
              <h5 class="card-title fw-bold"><?= htmlspecialchars($orden['cliente']) ?></h5>
              <p><b>DNI:</b> <?= htmlspecialchars($orden['dni']) ?></p>
              <p><b>Mesa:</b> <?= htmlspecialchars($orden['mesa'] ?? '-') ?></p>
              <p><b>Pago:</b> <?= isset($orden['metodo_pago_detalle']['descripcion_metodo_pago']) ? htmlspecialchars($orden['metodo_pago_detalle']['descripcion_metodo_pago']) : '-' ?></p>

              <!-- CORRECCIÓN AQUÍ -->
              <p><b>Fecha:</b> <?= htmlspecialchars($orden['fecha']) ?></p>

              <div class="table-responsive">
                <table class="table table-sm">
                  <thead>
                    <tr><th>Plato</th><th>Cant.</th><th>Precio</th></tr>
                  </thead>
                  <tbody>
                    <?php foreach ($orden['platos'] as $p): ?>
                      <?= var_dump($orden['platos']);?>
                      <tr>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['cantidad']) ?></td>
                        <td>S/<?= number_format($p['precio'],2) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <div class="form-check">
                <input class="form-check-input" type="checkbox" <?= $orden['estado'] ? 'checked' : '' ?>>
                <label class="form-check-label">Entregado</label>
              </div>

            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-muted text-center">No hay pedidos en mesa.</p>
      <?php endif; ?>
    </div>

    <div class="col-md-6">
      <h4 class="text-center text-warning"> Pedidos Delivery</h4>
      <?php if (!empty($ordenesDelivery)): ?>
        <?php foreach ($ordenesDelivery as $orden): ?>
          <div class="card mb-3 border-warning">
            <div class="card-body">
              <h5 class="card-title fw-bold"><?= htmlspecialchars($orden['cliente']) ?></h5>
              <p><b>DNI:</b> <?= htmlspecialchars($orden['dni']) ?></p>
              <p><b>Teléfono:</b> <?= htmlspecialchars($orden['telefono']) ?></p>
              <p><b>Dirección:</b> <?= htmlspecialchars($orden['direccion'] ?? '-') ?></p>
              <p><b>Pago:</b> <?= htmlspecialchars($orden['pago']) ?></p>
              <p><b>Fecha:</b> <?= htmlspecialchars($orden['fecha']) ?></p>

              <div class="table-responsive">
                <table class="table table-sm">
                  <thead>
                    <tr><th>Plato</th><th>Cant.</th><th>Precio</th></tr>
                  </thead>
                  <tbody>
                    <?php foreach ($orden['platos'] as $p): ?>
                      <tr>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['cantidad']) ?></td>
                        <td>S/<?= number_format($p['precio'],2) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <div class="form-check">
                <input class="form-check-input" type="checkbox" <?= $orden['estado'] ? 'checked' : '' ?>>
                <label class="form-check-label">Entregado</label>
              </div>

            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-muted text-center">No hay pedidos delivery.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="text-center mt-4">
    <button id="guardarBtn" class="btn btn-success px-4">Guardar Órdenes del Día</button>
  </div>
</div>

<!-- FORMULARIO INVISIBLE PARA ENVIAR LOS DATOS -->
<form id="formGuardarOrdenes" action="<?=BASE_URL?>ordenes/guardar" method="POST" style="display:none;">
  <input type="hidden" name="ordenesMesa" value='<?= json_encode($ordenesMesa, JSON_UNESCAPED_UNICODE) ?>'>
  <input type="hidden" name="ordenesDelivery" value='<?= json_encode($ordenesDelivery, JSON_UNESCAPED_UNICODE) ?>'>
</form>

<!-- Modal de confirmación -->
<div class="modal fade" id="confirmarModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Confirmar Guardado</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">¿Está seguro de guardar las órdenes del día?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button id="confirmarGuardar" class="btn btn-success" type="button">Sí, guardar</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    // Abrir modal al hacer clic en "Guardar Órdenes del Día"
    document.getElementById("guardarBtn").addEventListener("click", () => {
        const modal = new bootstrap.Modal(document.getElementById("confirmarModal"));
        modal.show();
    });

    // Enviar el formulario cuando se confirma en el modal
    document.getElementById("confirmarGuardar").addEventListener("click", () => {
        const form = document.getElementById("formGuardarOrdenes");
        console.log('Enviando a:', form.action);
        for (const pair of new FormData(form).entries()) {
            console.log(pair[0], pair[1]);
        }

        fetch(form.action, {
            method: "POST",
            body: new FormData(form)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Órdenes guardadas correctamente");
                location.reload();
            } else {
                alert("Error al guardar las órdenes.");
                console.error(data);
            }
        });
    });

});
</script>

