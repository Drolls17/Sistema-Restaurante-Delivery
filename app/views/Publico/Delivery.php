
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-warning text-white text-center rounded-top-4">
            <h3 class="fw-bold mb-0">
                <i class="bi bi-truck me-2"></i>Pedido por Delivery
            </h3>
        </div>

        <div class="card-body p-4">
            <p class="text-muted text-center mb-4 fs-5">
                Completa los datos para hacer el envio
            </p>

            <form action="<?= BASE_URL ?>Delivery/guardar" method="POST" class="needs-validation" novalidate>
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="nombre" class="form-label fw-semibold">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" class="form-control border-warning shadow-sm" placeholder="Ej. José Espinoza" required>
                        <div class="invalid-feedback">Por favor, ingresa tu nombre completo.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="dni" class="form-label fw-semibold">DNI</label>
                        <input type="text" id="dni" name="dni" class="form-control border-warning shadow-sm"
                            maxlength="8" pattern="\d{8}" placeholder="12345678" required>
                        <div class="invalid-feedback">Debes ingresar un DNI.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label fw-semibold">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" class="form-control border-warning shadow-sm"
                            maxlength="9" pattern="\d{9}" placeholder="987654321" required>
                        <div class="invalid-feedback">Por favor, ingresa un número de teléfono válido de 9 dígitos.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="direccion" class="form-label fw-semibold">Dirección de entrega</label>
                        <input type="text" id="direccion" name="direccion" class="form-control border-warning shadow-sm" placeholder="Ej. Av. Quiñones 1234, Iquitos" required>
                        <div class="invalid-feedback">Indica una dirección válida.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="pago" class="form-label fw-semibold">Método de pago</label>
                        <select id="pago" name="pago" class="form-select border-warning shadow-sm" required>
                            <option value="">Selecciona una opción...</option>
                            <?php foreach ($metodos as $metodo): ?>
                                <option value="<?= $metodo['id_metodo_pago'] ?>">
                                    <?= htmlspecialchars($metodo['descripcion_metodo_pago']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona un método de pago.</div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-warning text-white px-5 py-2 fw-bold rounded-pill shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>Registrar Pedido
                    </button>
                    <a href="<?= BASE_URL ?>menu" class="btn btn-outline-secondary px-4 py-2 rounded-pill ms-2">
                        <i class="bi bi-arrow-left-circle"></i> Volver al Menú
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
