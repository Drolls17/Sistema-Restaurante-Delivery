<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Administración'?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="sweetalert2.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    
    <?php require_once '../app/views/Partials/HeaderAdmin.php'; ?>
    <div class="container-fluid">
        <div class="row">
            <?php require_once '../app/views/Partials/SidebarAdmin.php'; ?>

            <main class="col-12 p-0 container my-5">
                <!-- Aqui se incluye el archivo de la vista ubicada en 'app/views'
                     seguido del valor de la variable $ruta y la extensión '.php'. -->
                <?php require_once "../app/views/$ruta.php" ?>
            </main>
        </div>
    </div>
    <?php require_once '../app/views/Partials/FooterAdmin.php'; ?>    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>