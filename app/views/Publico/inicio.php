<!-- app/views/Publico/inicio.php -->
<style>
    .hero-section {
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

    /* Evita que el fondo se meta debajo del sidebar */
    main.col-md-9,
    main.col-lg-10 {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.55);
    }

    .hero-content {
        position: relative;
        z-index: 1;
        padding: 60px 20px;
    }

    .hero-content h1 {
        font-size: 4rem;
        font-weight: 800;
    }

    .hero-content p {
        font-size: 1.3rem;
    }

    .hero-content .btn {
        background-color: #ffc107;
        color: black;
        font-weight: 600;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        transition: 0.3s;
    }

    .hero-content .btn:hover {
        background-color: #ffb300;
        transform: scale(1.05);
    }
</style>

<div class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Bienvenido a <span style="color: #ffc107;">Del Sabor</span></h1>
        <p>Descubre los mejores platos, postres y bebidas en un ambiente único.</p>
        <a href="<?= BASE_URL ?>menu" class="btn btn-warning btn-lg px-4 py-2">
            <i class="bi bi-bag-check"></i> Hacer una orden
        </a>
    </div>
</div>
