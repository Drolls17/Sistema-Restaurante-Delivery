<!-- app/views/partials/footer_publico.php -->
<footer class="bg-danger text-white text-center text-md-start mt-5 bottom">
  <div class="container py-4">
    <div class="row">
      <!-- Horario de atención -->
      <div class="col-md-4 mb-3">
        <h5 class="fw-bold"><i class="bi bi-clock-history"></i> Horario de Atención</h5>
        <ul class="list-unstyled small">
          <li>Lunes a Viernes: 8:00 a.m. - 10:00 p.m.</li>
          <li>Sábados: 10:00 a.m. - 10:00 p.m.</li>
          <li>Domingos: 10:00 a.m. - 10:00 p.m.</li>
        </ul>
      </div>

      <!-- Enlaces útiles -->
      <div class="col-md-4 mb-3">
        <h6 class="fw-bold">Enlaces útiles</h6>
        <ul class="list-unstyled">
          <li><a href="http://localhost/app-restaurante/public/" class="text-white text-decoration-none"><i class="bi bi-house"></i> Inicio</a></li>
          <li><a href="http://localhost/app-restaurante/public/index.php?url=menu" class="text-white text-decoration-none"><i class="bi bi-restaurant"></i> Menú</a></li>
          <li><a href="http://localhost/app-restaurante/public/index.php?url=pedido" class="text-white text-decoration-none"><i class="bi bi-bag"></i> Pedidos</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="bi bi-telephone"></i> Contáctanos</a></li>
        </ul>
      </div>

      <!-- Redes Sociales -->
      <div class="col-md-4 mb-3">
        <h6 class="fw-bold">Síguenos</h6>
        <div class="d-flex justify-content-center justify-content-md-start gap-3">
          <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-white fs-4"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="text-white fs-4"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
    </div>
  </div>
  <div class="bg-dark text-center py-2 small">
    © <?php echo date('Y'); ?> Restaurante Del Sabor — Todos los derechos reservados.
  </div>
</footer>
