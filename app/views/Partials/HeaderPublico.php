<?php
require_once '../app/controllers/LoginController.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<style>
    .btn-limpio {
    border: none;
    outline: none;
    background: transparent;
    color: inherit; 
    cursor: pointer;
}
</style>

<!-- app/views/partials/header_publico.php -->

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
  <div class="container-fluid px-4">
    <!-- Logo -->
    <a class="navbar-brand fw-bold fs-4" href="<?=BASE_URL?>">
      <i class="bi bi-egg-fried"></i> Restaurante <span class="text-warning">Del Sabor</span>
    </a>

    <!-- Botón responsive -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublico" aria-controls="navbarPublico" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menú -->
    <div class="collapse navbar-collapse" id="navbarPublico">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-semibold">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="http://localhost/app-restaurante/public/"><i class="bi bi-house-door"></i> Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="http://localhost/app-restaurante/public/index.php?url=menu"><i class="bi bi-restaurant"></i> Menú</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="http://localhost/app-restaurante/public/index.php?url=pedido"><i class="bi bi-bag"></i> Pedidos</a>
        </li>
        <a class="nav-link active" href="http://localhost/app-restaurante/public/index.php?url=Ordenes">
          <i class="bi bi-gift"></i> Órdenes
        </a>
      </ul>

      <script>
        function redirigirBusqueda(e) {
          e.preventDefault();
          const termino = document.getElementById('busquedaInput').value.trim().toLowerCase();

          if (!termino) return false;

          // Palabras clave para redirigir
          const combos = ['combo', 'combos','Combinado','combinado','Promociones','promociones','promocion','economico'];
          const categorias = ['platillo', 'platillos', 'bebida', 'bebidas', 'postre', 'postres','acompañamiento','Comida','Beber','comer','beber','comida'];

          if (combos.includes(termino)) {
            window.location.href = `index.php?url=combos/mostrar&q=${encodeURIComponent(termino)}`;
          } else {
            window.location.href = `index.php?url=menu&q=${encodeURIComponent(termino)}`;
          }

          return false;
        }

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


      <!-- Usuario -->
      <ul class="navbar-nav ms-3">
        <li class="nav-item dropdown">
          
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-tencent-qq"></i><?=$_SESSION['rol']?>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-in-right"></i>Usuario: <?=$_SESSION['usuario']?></a></li>
            <li><form action="" method="POST"><button class="btn-limpio" name="logout" onclick="cerrar()"><i class="bi bi-box-arrow-left"></i> Cerrar sesion</button></form></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
