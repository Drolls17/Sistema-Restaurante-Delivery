<?php

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['agregar'])) {
    # code...
    $empleadoController = new EmpleadoController();
    $empleadoController->nuevoEmpleado();
}
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h4 class="mb-4 text-center">Añadir registro de empleado</h4>
<form class="row g-3" method="POST" action="">
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombres" aria-label="First name" value="">
    </div>
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="apellido1" name="apellido1" placeholder="Apellido paterno" aria-label="Last name">
    </div>
    <div class="mb-3">
        <input type="text" class="form-control" id="apellido2" name="apellido2" placeholder="Apellido materno" aria-label="Last name">
    </div>
    <div class="col-md-6">
        <label for="dni" class="form-label">DNI</label>
        <input type="text" class="form-control" id="dni" name="dni" placeholder="DNI del empleado">
    </div>
    <div class="col-md-6">
        <label for="telf" class="form-label">Telfono</label>
        <input type="text" class="form-control" id="telf" name="telf" placeholder="Teléfono del empleado">
    </div>
    <div class="col-md-4">
        <label for="user" class="form-label">Nombre de Usuario</label>
        <input type="text" class="form-control" id="user" name="user" placeholder="ex. 'pilco-sanchez'">
    </div>
    <div class="mb-3">
        <label for="fecha" class="form-label">Fecha de ingreso</label>
        <input type="date" class="form-control" id="fecha" name="fecha" value="<?php echo date('Y-m-d')?>">
    </div>
    <div class="form-floating mb-3 position-relative">
          <input type="password" class="form-control" id="clave" name="clave" placeholder="Contraseña">
          <label for="password"><i class="bi bi-lock"></i> Contraseña</label>
          <button type="button" id="togglePassword" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-3 text-secondary border-0 bg-transparent">
            <i class="bi bi-eye-fill" id="iconoOjo"></i>
          </button>
    </div>
    <div class="col-12">
        <select class="form-select" id="rol" name="rol" aria-label="Disabled select example">
            <option selected>Selecciona un rol</option>
            <?php foreach($roles as $rol):?>
            <option value="<?=$rol['id_rol']?>"><?=$rol['nombre_rol']?></option>
            <?php endforeach?>
        </select>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary" name="agregar">Agregar Empleado</button>
        <button type="reset"class="btn btn-secondary" >Limpiar</button>
    </div>
</form>
        </div>
        </div>
    </div>
</div>
