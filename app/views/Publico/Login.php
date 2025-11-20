<!-- app/views/Publico/Login.php -->
<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card shadow-lg border-0" style="width: 26rem; border-radius: 1rem;">
    <div class="card-body p-5">
      <h3 class="text-center mb-4 fw-bold text-primary">
        <i class="bi bi-person-circle"></i> Iniciar Sesión
      </h3>

      <form>
        <!-- Usuario -->
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="usuario" placeholder="Usuario">
          <label for="usuario"><i class="bi bi-person"></i> Usuario</label>
        </div>

        <!-- Contraseña  -->
        <div class="form-floating mb-3 position-relative">
          <input type="password" class="form-control" id="password" placeholder="Contraseña">
          <label for="password"><i class="bi bi-lock"></i> Contraseña</label>
          <button type="button" id="togglePassword" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-3 text-secondary border-0 bg-transparent">
            <i class="bi bi-eye-fill" id="iconoOjo"></i>
          </button>
        </div>

        <!-- Recordar -->
        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" value="" id="recordar">
          <label class="form-check-label text-secondary" for="recordar">
            Recordar siempre mi usuario
          </label>
        </div>

        <!-- Botón Iniciar -->
        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-primary fw-bold">
            <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
          </button>
        </div>

        <!-- Olvidé mi contraseña -->
        <div class="text-center">
          <a href="#" id="olvideContrasena" class="text-decoration-none small text-muted">
            <i class="bi bi-question-circle"></i> Olvidé mi contraseña
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Toast / Burbuja -->
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11;">
    <div id="toastAdmin" class="toast align-items-center text-bg-warning border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body fw-semibold">
          📞 Comunícate con el administrador.
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>
</div>

<!-- Script -->
<script>
  // Mostrar / Ocultar contraseña
  document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('iconoOjo');

    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      icon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
    } else {
      passwordInput.type = 'password';
      icon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
    }
  });

  // Burbuja "Comunícate con el administrador"
  const toastTrigger = document.getElementById('olvideContrasena');
  const toastLive = document.getElementById('toastAdmin');
  if (toastTrigger) {
    const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLive);
    toastTrigger.addEventListener('click', (event) => {
      event.preventDefault();
      toastBootstrap.show();
    });
  }
</script>
