
<?php


$loginExcepcion=false;
$cadenaError;
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['inicio'])){
    $usuarioActual=$_POST['user'];
    $contraseña=$_POST['pass'];
    $controlador=new LoginController();
    $usuario=$controlador->autentificarUsuario();
    if(!empty($usuario)){
    if($usuario['nombre_usuario']==$usuarioActual && password_verify($contraseña, $usuario['clave'])){
        $_SESSION['id_empleado']=$usuario['id_empleado'];
        $_SESSION['usuario']=$usuario['nombre_usuario'];
        $_SESSION['rol']=$usuario['nombre_rol'];

        switch ($usuario['nombre_rol']) {
            case 'Administrador':
                header("Location: http://localhost/app-restaurante/public/index.php?url=adminInicio");
                exit;
            
            case 'Trabajador':
                header("Location: http://localhost/app-restaurante/public/index.php?url=");
                exit;
            default:
                echo("No tienes rol amiguito...");
                exit;
        }

    } else {
      $loginExcepcion=true;
      $cadenaError="Contraseña incorrecta...";
        }
  }
    else {
        $loginExcepcion=true;
        $cadenaError="Usuario no encontrado...";
    }
}

?>
<style>
    .login-container {
    background: #f5f6f9;
    min-height: calc(100vh - 65px);
}

/* Caja del login (más grande) */
.login-box {
    width: 480px;    /* Aumenté el tamaño */
    max-width: 90%;
}
</style>
<main class="login-container d-flex justify-content-center align-items-center flex-grow-1">

        <div class="login-box p-5 shadow-lg rounded-4 bg-white">
            <h3 class="text-center mb-4 text-danger">
                <i class="bi bi-person-fill"></i> Iniciar Sesión
            </h3>

            <form action="" method="POST">
                <div class="mb-4">
                    <label class="form-label fw-bold">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="user" name="user" placeholder="Ingrese su usuario">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="pass" name="pass" placeholder="Ingrese su contraseña">
                        <span class="input-group-text"><i class="bi bi-eye"></i></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" name="inicio">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Iniciar Sesión
                </button>
                <p class="mt-3 text-center">
                    ¿No tienes cuenta? <a href="<?=BASE_URL?>Login/crear">Registrarse</a>
                </p>
            </form>
        </div>
</main>
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-danger">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="errorModalLabel">Error</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body d-flex gap-3 align-items-center">
        <!-- Icono -->
        <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" fill="currentColor" class="bi bi-x-circle text-danger" viewBox="0 0 16 16">
          <path d="M8 15A7 7 0 108 1a7 7 0 000 14zM4.646 4.646a.5.5 0 01.708 0L8 7.293l2.646-2.647a.5.5 0 11.708.708L8.707 8l2.647 2.646a.5.5 0 01-.708.708L8 8.707l-2.646 2.647a.5.5 0 01-.708-.708L7.293 8 4.646 5.354a.5.5 0 010-.708z"/>
        </svg>

        <div>
          <p class="mb-0 fw-semibold"><?=$cadenaError?></p>
          <small class="text-muted">Verifica tus credenciales e intenta nuevamente.</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<?php if($loginExcepcion==true):?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('errorModal');
    var modal = new bootstrap.Modal(modalEl);
    modal.show();
  });
</script>
<?php endif;?>