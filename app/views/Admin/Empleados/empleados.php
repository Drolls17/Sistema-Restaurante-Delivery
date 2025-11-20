<!-- <style>
    .empleados-contenedor{
        position: relative; border-radius: 15px; padding:20px; width:100%; background:#f8f9fa;
    }
</style> -->
<main class="empleados-contenedor">
<div class="d-flex justify-content-center align-items-center mb-4">
    <h1 class="text-center">Listado de todos los empleados</h1>
</div>
<hr>
<div class="col-10 mx-auto mb-3">
    <div class="btn-group" role="group">
        <a href="<?=BASE_URL?>empleados/agregar" class="btn btn-primary">Agrega un nuevo empleado</a>
    </div>
    <br>
    <br>
    <form method="POST">
        <input id="buscando" class="form-control form-control-sm me-2" type="text" name="buscando" oninput="busquedaDinamica()" placeholder="Buscar empleado...">
        <button class="btn btn-outline-dark btn-sm" type="submit" name="buscar"><i class="bi bi-search"></i></button>
        <button class="btn btn-secondary btn-sm">Cancelar</button>
    </form>
    <br>
    <hr>
<div class="table-responsive" style="">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Primer Apellido</th>
                <th>Segundo Apellido</th>
                <th>DNI</th>
                <th>Teléfono</th>
                <th>Nombre_usuario</th>
                <th>Fecha de ingreso</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <?php foreach ($data['empleados'] as $empleados):?>
                    <td><?=$empleados['id_empleado'] ?? 'No existe oe' ?></td>
                    <td><?=$empleados['nombre_empleado'] ?></td>
                    <td><?=$empleados['apellido_paterno_empleado'] ?></td>
                    <td><?=$empleados['apellido_materno_empleado'] ?></td>
                    <td><?=$empleados['dni_empleado'] ?></td>
                    <td><?=$empleados['telefono_empleado'] ?></td>
                    <td><?=$empleados['nombre_usuario'] ?></td>
                    <td><?=$empleados['fecha_ingreso'] ?></td>
                    <td><?=$empleados['nombre_rol'] ?></td>
                    <td style="width: 1%; white-space: nowrap">
                        <form action="<?=BASE_URL?>empleados/actualizar" method="POST">
                            <input type="hidden" name="id" value="<?=$empleados['id_empleado']?>">
                            <button class="btn btn-info" type="submit" name="edit"><i class="bi bi-pencil"></i></button>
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
<script>    
    function busquedaDinamica(){
        let error = document.getElementById('excepcion');
        let busca = document.getElementById('buscando').value;
        fetch("http://localhost/app-restaurante/public/index.php?url=empleados/busqueda",{
            method: 'POST',
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify({
                busqueda: busca
            })
        }).then(resultado => {
            if(resultado.ok){
                return resultado.json();
            }
            throw new Error('No se ejecuto correctamente la consulta...');
        }).then(data => {
            let contenido = document.querySelector("#dgvListado tbody");
            contenido.innerHTML="";
            error.innerHTML = "";
            if(data.length===0){
                error.innerHTML=<p>No hay coincidencias con la busqueda</p>;
                return
            }
            data.forEach(empleado => {
                contenido.innerHTML += `
                <tr>
                    <td>${empleado.id_empleado}</td>
                    <td>${empleado.nombre_empleado}</td>
                    <td>${empleado.dni_empleado}</td>
                    <td>${empleado.telefono_empleado}</td>
                    <td>${empleado.apellido_paterno_empleado}</td>
                    <td>${empleado.apellido_materno_empleado}</td>
                    <td>${empleado.nombre_usuario}</td>
                    <td>${empleado.fecha_ingreso}</td>
                    <td>${empleado.nombre_rol}</td>
                    <td>${empleado.clave}</td>
                    <td>${empleado.estado}</td>
                    <td style="width: 1%; white-space: nowrap">
                    <form action="<?=BASE_URL?>empleados/actualizar" method="POST">
                            <input type="hidden" name="id" value="${empleado.id_empleado}">
                            <button class="btn btn-info" type="submit" name="edit"><i class="bi bi-pencil"></i></button>
                    </form>
                    <a class="btn btn-danger" href="" name=""><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                `
            });
        }).catch(error => {
            error.innerHTML = <p>Ocurrio un error inesperado</p>;
        })
}
</script>