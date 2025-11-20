<?php
// Mostrar mensaje si existe en sesión
if(isset($_SESSION['mensaje'])) {
    echo '<div class="alert alert-success text-center">'.$_SESSION['mensaje'].'</div>';
    unset($_SESSION['mensaje']);
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menú - Restaurante Del Sabor</title>
<style>
body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; margin:0; padding:0; color:#212529;}
.menu-container { position: relative; border-radius: 15px; padding:20px; width:100%; background:#f8f9fa;}
.categoria-seccion { margin-bottom: 40px;}
.categoria-titulo { font-size:1.8rem; font-weight:700; color:#212529; margin-bottom:15px;}
.productos { display:grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap:20px;}
.card { border-radius:12px; overflow:hidden; text-align:center; transition: transform 0.3s; background-color:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.card:hover { transform: scale(1.03);}
.card img { width:100%; height:180px; object-fit:cover; border-bottom:1px solid rgba(0,0,0,0.1);}
.card h3 { font-size:1.2em; margin:10px 0; color:#212529;}
.card p { color:#555; font-size:0.9em; padding:0 10px;}
.precio { font-weight:bold; color:#212529; margin:10px 0;}
.btn-pedido { background:#e63946; border:none; padding:10px 15px; border-radius:8px; color:white; cursor:pointer; transition: background 0.3s; margin-bottom:15px;}
.btn-pedido:hover { background:#ff4757;}
.resaltado {
  background-color: yellow;
  transition: background-color 0.5s ease;
  padding: 2px 4px;
  border-radius: 4px;
}
</style>
</head>
<body>

<div class="menu-container" id="menuContainer">

<?php foreach ($categorias as $categoria => $productos): ?>
<div class="categoria-seccion" data-categoria="<?= htmlspecialchars($categoria) ?>">
    <div class="categoria-titulo"><?= htmlspecialchars($categoria) ?></div>
    <div class="productos">
        <?php foreach ($productos as $p): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                <p><?= htmlspecialchars($p['descripcion']) ?></p>
                <div class="precio">S/ <?= number_format($p['precio'], 2) ?></div>

                <!-- Botón de pedido con ID único -->
                <button class="btn-pedido" 
                        data-id="<?= htmlspecialchars($p['id']) ?>"
                        data-tipo="<?= htmlspecialchars($p['tipo'] ?? 'producto') ?>"
                        data-categoria="<?= htmlspecialchars($categoria) ?>"
                        data-nombre="<?= htmlspecialchars($p['nombre']) ?>"
                        data-precio="<?= htmlspecialchars($p['precio']) ?>"
                        data-imagen="<?= htmlspecialchars($p['imagen']) ?>">
                    Hacer pedido
                </button>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

</div>

<script>
const BASE_URL = 'http://localhost/app-restaurante/public/index.php?url=';

// Filtrar categorías
function filtrarCategoria(categoria) {
    const secciones = document.querySelectorAll('.categoria-seccion');
    if(categoria === 'Todos') secciones.forEach(sec => sec.style.display='block');
    else secciones.forEach(sec => sec.style.display = (sec.dataset.categoria === categoria) ? 'block':'none');
}

// Botones de categoría
document.querySelectorAll('.category-btn').forEach(btn=>{
    if(btn.textContent.trim() !== 'Combos'){
        btn.addEventListener('click', e=>{
            e.preventDefault();
            filtrarCategoria(btn.textContent.trim());
        });
    }
});

// Agregar al carrito vía AJAX con ID único (tipo + categoría)
document.querySelectorAll('.btn-pedido').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        const data = new FormData();
        data.append('id', btn.dataset.id);
        data.append('tipo', btn.dataset.tipo);
        data.append('categoria', btn.dataset.categoria);
        data.append('nombre', btn.dataset.nombre);
        data.append('precio', btn.dataset.precio);
        data.append('imagen', btn.dataset.imagen);
        data.append('cantidad', 1);

        fetch(BASE_URL+'pedido/agregar',{
            method:'POST',
            body:data
        })
        .then(res=>res.json())
        .then(res=>{
            if(res.success){
                alert(res.mensaje);
            } else {
                alert('Error al agregar al carrito');
            }
        })
        .catch(err=>console.error(err));
    });
});

</script>

</body>
</html>
