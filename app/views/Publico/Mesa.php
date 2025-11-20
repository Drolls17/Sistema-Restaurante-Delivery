<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-info text-white text-center rounded-top-4">
            <h3 class="fw-bold mb-0">
                <i class="bi bi-shop me-2"></i>Pedido en Mesa
            </h3>
        </div>

        <div class="card-body p-4">
            <p class="text-muted text-center mb-4 fs-5">
                Completa los datos para hacer la Orden
            </p>

            <form action="<?= BASE_URL ?>Mesa/guardar" method="POST" class="needs-validation" novalidate>
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="nombre" class="form-label fw-semibold">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" class="form-control border-info shadow-sm" placeholder="Ej. Loy Canaquiri" required>
                        <div class="invalid-feedback">Por favor, ingresa tu nombre completo.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="dni" class="form-label fw-semibold">DNI</label>
                        <input type="text" id="dni" name="dni" class="form-control border-info shadow-sm" maxlength="8" pattern="\d{8}" placeholder="12345678" required>
                        <div class="invalid-feedback">Debes ingresar un DNI válido.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label fw-semibold">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" class="form-control border-info shadow-sm" maxlength="9" pattern="\d{9}" placeholder="987654321" required>
                        <div class="invalid-feedback">Por favor, ingresa tu número de teléfono.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="mesa" class="form-label fw-semibold">Número de Mesa</label>
                        <select id="mesa" name="mesa" class="form-select border-info shadow-sm" required>
                            <option value="">Selecciona una opción...</option>
                            <?php foreach ($mesas as $m): ?>
                                <option value="<?= $m['id_mesa'] ?>">
                                    <?= $m['numero_mesa'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">Selecciona un método de pago.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="pago" class="form-label fw-semibold">Método de pago</label>
                        <select id="pago" name="pago" class="form-select border-info shadow-sm" required>
                            <option value="">Selecciona un método...</option>
                            <?php foreach ($metodos as $mp): ?>
                                <option value="<?= $mp['id_metodo_pago'] ?>">
                                    <?= $mp['descripcion_metodo_pago'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="invalid-feedback">Selecciona un método de pago.</div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-info text-white px-5 py-2 fw-bold rounded-pill shadow-sm">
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
// Validación de formulario (Bootstrap)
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
