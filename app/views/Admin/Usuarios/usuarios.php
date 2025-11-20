<style>
.admin-hero {
    position: relative;
    background: url('https://img.freepik.com/foto-gratis/vista-superior-deliciosa-comida-mexicana-lista-ser-servida_23-2148614425.jpg?w=740&t=st=1677101845~exp=1677102445~hmac=5f9353a8ad508ffce8f4b321581272ecb7d72b536e812a8cb774c52eada96822') center center/cover no-repeat;
    border-radius: 20px;
    overflow: hidden;
    width: 100%;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    margin: 0;
}

/* Capa oscura encima del fondo */
.admin-hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.55);
}

.admin-hero .container {
    position: absolute;
    z-index: 2;
}

/* Suavizado del botón */
.btn-warning {
    font-weight: 600;
    border-radius: 10px;
    transition: 0.3s;
}

.btn-warning:hover {
    transform: scale(1.05);
}
</style>

<div class="hero-section admin-hero">
        <div class="container">
            <h1 class="fw-bold text-white display-4">
                Bienvenido al Panel de usuarios administrativos
            </h1>
            <p class="text-white-50 fs-5 mb-4">
                Gestión completa del sistema: usuarios, reportes, productos y más.
            </p>
            <a href="#" class="btn btn-warning btn-lg shadow-sm">
                Ir al Panel
            </a>
        </div>
</div>