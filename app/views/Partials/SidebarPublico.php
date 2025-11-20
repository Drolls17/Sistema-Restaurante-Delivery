<!-- app/views/partials/sidebar_publico.php -->
<nav class="bg-light border-top border-bottom py-3 shadow-sm">
    <div class="container d-flex justify-content-center flex-wrap gap-3">
        <a href="<?= BASE_URL ?>menu" class="btn category-btn btn-outline-danger">
            <i ></i> Todos
        </a>
        <a href="<?= BASE_URL ?>menu" class="btn category-btn btn-outline-danger">
            <i class="bi bi-cup-straw me-1"></i> Postres
        </a>
        <a href="<?= BASE_URL ?>menu" class="btn category-btn btn-outline-danger">
            <i class="bi bi-cup-fill me-1"></i> Bebidas
        </a>
        <a href="<?= BASE_URL ?>combos/mostrar" class="btn category-btn btn-outline-danger">
            <i class="bi bi-basket2-fill me-1"></i> Combos
        </a>
        <a href="<?= BASE_URL ?>menu" class="btn category-btn btn-outline-danger">
            <i class="bi bi-egg-fried me-1"></i> Platillos
        </a>
    </div>
</nav>

<!-- Estilos personalizados -->
<style>
.category-btn {
    border-radius: 30px;
    font-weight: 500;
    padding: 0.5rem 1.5rem;
    transition: all 0.3s ease-in-out;
    position: relative;
    overflow: hidden;
}

.category-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(220, 53, 69, 0.15);
    transition: all 0.4s ease-in-out;
    border-radius: 30px;
}

.category-btn:hover::before {
    left: 0;
}

.category-btn:hover {
    background-color: #dc3545;
    color: white !important;
    box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
    transform: translateY(-3px);
}

.category-btn i {
    font-size: 1.1rem;
    vertical-align: middle;
}

/* Responsivo: reduce padding en pantallas pequeñas */
@media (max-width: 576px) {
    .category-btn {
        padding: 0.4rem 1rem;
        font-size: 0.9rem;
    }
}
</style>
