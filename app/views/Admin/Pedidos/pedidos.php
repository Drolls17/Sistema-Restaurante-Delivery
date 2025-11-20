<main class="h-contenedor">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Listado de todos los pedidos</h1>
    <a class="" href="<?= BASE_URL ?>comprobante" class="btn btn-primary"><i class="bi bi-filetype-pdf"></i></a>
</div>
<hr>
<div class="col-10 mx-auto mb-3">
    <br>
    <br>
    <form class="d-flex ms-lg-3" role="search">
        <input class="form-control form-control-sm me-2" type="search" placeholder="Buscar empleado..." aria-label="Search">
        <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-search"></i></button>
    </form>
    <br>
    <hr>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nombre</th>
                <th>DNI</th>
                <th>Numero</th>
                <th>Tipo Atencion</th>
                <th>Metodo de pago</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <?php foreach ($data['historial'] as $h):?>
                    <td><?=$h['numero'] ?></td>
                    <td><?=$h['nombre'] ?></td>
                    <td><?=$h['dni'] ?></td>
                    <td>Ticket N°-<?=$h['pedido'] ?></td>
                    <td><?=$h['tipo'] ?></td>
                    <td><?=$h['metodo'] ?></td>
                    <td><?=$h['fecha'] ?></td>
                    <td style="width: 1%; white-space: nowrap">
                    <form action="<?= BASE_URL ?>comprobante" method="POST">
                            <input type="hidden" name="id" value="<?= $h['pedido'] ?>">
                            <button class="btn btn-info mt-3" type="submit" name="comprobante"><i class="bi bi-filetype-pdf"></i></button>
                        </form>
                    <a class="btn btn-danger" href="" name=""><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach;?>
        </tbody>
    </table>

</div>
</div>
</main>