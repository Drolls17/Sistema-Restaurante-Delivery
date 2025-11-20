<?php
/*
* El archivo layout.php es la plantilla principal para las vistas en la aplicación.
* Contiene la estructura HTML base y llama a los partials (header, sidebar, footer)
* para mantener consistencia en todo el diseño.
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Restaurante' ?></title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

    <!-- Header -->
    <?php require_once '../app/views/Partials/HeaderPublico.php'; ?>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <?php require_once '../app/views/Partials/SidebarPublico.php'; ?>

            <!-- Contenido principal -->
            <main class="col-12 p-0">
                <?php require_once "../app/views/$ruta.php"; ?>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <?php require_once '../app/views/Partials/FooterPublico.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
