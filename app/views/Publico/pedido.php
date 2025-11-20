<div class="container py-4">
    <h2 class="text-center mb-4 fw-bold text-dark">
        <i class="bi bi-cart4 me-2"></i>Tu Carrito
    </h2>

    <?php if(empty($carrito)): ?>
        <div class="alert alert-warning text-center">No hay productos en tu carrito</div>
    <?php else: ?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="cartBody">
                        <?php foreach($carrito as $item): ?>
                        <tr data-id="<?= $item['id'] ?>">
                            <td>
                                <img src="<?= htmlspecialchars($item['imagen']) ?>" class="rounded" alt="<?= htmlspecialchars($item['nombre']) ?>" style="width:60px;">
                            </td>
                            <td>
                                <?= htmlspecialchars($item['nombre']) ?>
                                <?php if(isset($item['productos'])): ?>
                                    <ul class="text-start small mt-2">
                                        <?php foreach($item['productos'] as $prod): ?>
                                            <li><?= intval($prod['cantidad']) ?> × <?= htmlspecialchars($prod['nombre']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </td>
                            <td class="precio"><?= number_format(floatval($item['precio']),2) ?></td>
                            <td>
                                <input type="number" class="form-control cantidad" min="1" value="<?= intval($item['cantidad']) ?>" style="width:80px;">
                            </td>
                            <td class="subtotal fw-semibold"><?= number_format(floatval($item['precio']) * intval($item['cantidad']),2) ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm eliminar"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <button class="btn btn-outline-secondary" id="vaciarCarrito">
                    <i class="bi bi-trash3"></i> Vaciar carrito
                </button>

                <div class="text-end">
                    <h4 class="fw-bold text-dark">Total: S/ <span id="total">0.00</span></h4>
                    <button class="btn btn-success mt-2" id="realizarPedido" data-bs-toggle="modal" data-bs-target="#modalOpciones">
                        <i class="bi bi-check2-circle"></i> Siguiente
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- MODAL DE OPCIONES -->
<div class="modal fade" id="modalOpciones" tabindex="-1" aria-labelledby="modalOpcionesLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-primary text-white rounded-top-4">
        <h5 class="modal-title fw-bold" id="modalOpcionesLabel">
          <i class="bi bi-basket2-fill me-2"></i>Selecciona el tipo de pedido
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center py-5">
        <p class="fs-5 mb-4 text-muted">¿Cómo deseas realizar tu pedido?</p>
        <div class="d-flex justify-content-around flex-wrap gap-3">

          <a href="<?= BASE_URL ?>Mesa" 
             class="btn btn-outline-success btn-lg px-4 py-3 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-shop fs-3"></i>
            <span class="fw-semibold fs-5">En Mesa</span>
          </a>

          <a href="<?= BASE_URL ?>Delivery" 
             class="btn btn-outline-warning btn-lg px-4 py-3 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-truck fs-3"></i>
            <span class="fw-semibold fs-5">Delivery</span>
          </a>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cartBody = document.getElementById('cartBody');
    const totalSpan = document.getElementById('total');

    const actualizarTotal = () => {
        let total = 0;
        cartBody.querySelectorAll('tr').forEach(row => {
            const precio = parseFloat(row.querySelector('.precio').textContent);
            const cantidad = parseInt(row.querySelector('.cantidad').value);
            const subtotal = precio * cantidad;
            row.querySelector('.subtotal').textContent = subtotal.toFixed(2);
            total += subtotal;
        });
        totalSpan.textContent = total.toFixed(2);
    };

    cartBody.addEventListener('input', e => {
        if(e.target.classList.contains('cantidad')) actualizarTotal();
    });

    cartBody.addEventListener('click', e => {
        if(e.target.closest('.eliminar')) {
            const tr = e.target.closest('tr');
            const id = tr.dataset.id;
            fetch('<?= BASE_URL ?>pedido/eliminar', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: `id=${encodeURIComponent(id)}`
            }).then(()=>{ tr.remove(); actualizarTotal(); });
        }
    });

    document.getElementById('vaciarCarrito').addEventListener('click', () => {
        if(confirm('¿Deseas vaciar todo el carrito?')){
            fetch('<?= BASE_URL ?>pedido/vaciar')
                .then(()=>{ cartBody.innerHTML=''; actualizarTotal(); });
        }
    });

    actualizarTotal();
});
</script>
