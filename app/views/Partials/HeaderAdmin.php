<?php
require_once '../app/controllers/LoginController.php';

?>

<style>
    .btn-limpio {
    border: none;
    outline: none;
    background: transparent;
    color: inherit; /* usa el color del texto del contenedor */
    cursor: pointer;
}
</style>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm" style="background-color:#d62828;">
    <div class="container-fluid px-4">

        <a class="navbar-brand text-white fw-bold" href="<?=BASE_URL?>">
            <i class="bi bi-egg-fried"></i> Restaurante <span class="text-warning">Del Sabor</span>
        </a>
        <div class="collapse navbar-collapse" id="navbarPublico">   
            <ul class="navbar-nav ms-3">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-tencent-qq"></i><?=$_SESSION['rol']?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person-circle"></i> Usuario: <?=$_SESSION['usuario']?></a></li>
                        <li><form action="" method="POST"><button class="btn-limpio" name="logout" onclick="cerrar()"><i class="bi bi-box-arrow-left">   </i> Cerrar sesion</button></form></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<script>
    function cerrar(){
          fetch("http://localhost/app-restaurante/public/index.php?url=Login/cerrarPrivado", {
        method:'POST',
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: ``
      })
      .then(respuesta => respuesta.text())
      .then(resultado => {
        Swal.fire({
                title: "Sesion cerrada",
                icon: "success",
                draggable: true
              });
      })
      .catch(error => {
        alert('Error 404');
      });
        }
</script>

