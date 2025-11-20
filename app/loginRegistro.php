<main class="login-container d-flex justify-content-center align-items-center flex-grow-1">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h3 class="text-center mb-4 text-danger"><i class="bi bi-person-plus"></i> Crear cuenta</h3>

            <form action="" method="POST" id="formulario" onsubmit="creacion(event)">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="nombres" id="nombres" class="form-control" placeholder="Nombre">
                </div>
                <div id="mensaje_nombre" class="alert alert-info" role="alert">
                </div>
                <br>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-credit-card-2-front"></i></span>
                    <input type="text" name="nombres" id="dni" class="form-control" placeholder="DNI">
                </div>
                <div id="mensaje_dni" class="alert alert-info" role="alert">
                </div>
                <br>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                    <input type="text" name="apellido1" id="apellido1" class="form-control" placeholder="Apellido Paterno">
                </div>
                <br>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-vcard-fill"></i></span>
                    <input type="text" name="apellido2" id="apellido2" class="form-control" placeholder="Apellido Materno">
                </div>
                <br>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="text" name="telefono" id="telefono" class="form-control" placeholder="Teléfono">
                </div>
                <div id="mensaje_telefono" class="alert alert-info" role="alert">
                </div>
                <br>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" name="user" id="user" class="form-control" placeholder="Usuario">
                </div>
                <br>
                <div class="mb-4">
                    <label class="form-label fw-bold">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="clave" name="clave" placeholder="Ingrese su contraseña">
                        <span class="input-group-text"><i class="bi bi-eye"></i></span>
                    </div>
                </div>
                <div id="mensaje_contraseña" class="alert alert-info" role="alert">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Confirmar Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="pass" name="pass" placeholder="Repita su contraseña">
                        <span class="input-group-text"><i class="bi bi-eye"></i></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" name="registro"  onclick="">Registrar</button>

                <p class="mt-3 text-center">
                    ¿Ya tienes cuenta? <a href="<?=BASE_URL?>Login">Inicia sesión</a>
                </p>
            </form>
        </div>
    </div>
</div>
</main>
<script>
    function creacion(e){
        e.preventDefault();
        let nombre=document.getElementById("nombres").value;
        let apellido1=document.getElementById("apellido1").value;
        let apellido2=document.getElementById("apellido2").value;
        let dni=document.getElementById("dni").value;
        let usuario=document.getElementById("user").value;
        let telefono=document.getElementById("telefono").value;
        let clave=document.getElementById("clave").value;
        let clave2=document.getElementById("pass").value;
        let form=document.getElementById('formulario');
        let validarNombre=document.getElementById("mensaje_nombre");
        let validarDni=document.getElementById("mensaje_dni");
        let validarTelf=document.getElementById("mensaje_telefono");
        let validarClave=document.getElementById("mensaje_contraseña");
        if (nombre.length < 3 || !/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/.test(nombre) || !/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/.test(apellido1) || !/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/.test(apellido2)) {
            validarNombre.innerHTML = `<p>Rellene el campo correctamente...</p>`;
            return;
        } 
        else if (dni.length < 8 || dni.length>8 || !/^[0-9]+$/.test(dni) ) {
            validarDni.innerHTML = `<p>El dni solo debe contener 8 caracteres numericos</p>`;
            return;
        }
        else if (telefono.length < 9 || telefono.length > 9 || !/^[0-9]+$/.test(telefono)){
            validarTelf.innerHTML = `<p>El telefono solo debe contener 9 caracteres numericos</p>`;
            return;
        }
        else if (clave!==clave2) {
            validarClave.innerHTML = `<p>Las claves no coinciden</p>`;
            return;
        }
        else {
        fetch("http://localhost/app-restaurante/public/index.php?url=Login/crearPrivado", {
        method:'POST',
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            nombres: nombre,
            apellidoP: apellido1,
            apellidoM: apellido2,
            DNI: dni,
            user: usuario,
            telf: telefono,
            clave: clave
        })
    })
    .then(respuesta => respuesta.json())
    .then(value => {
    console.log(value)
    if (value.status == "success") {
        Swal.fire({
            title: "Registro exitoso",
            icon: "success",
            confirmButtonText: "Ok"
        }).then((result) => {
  /* Read more about isConfirmed, isDenied below */
  if (result.isConfirmed) {
    window.location.href="http://localhost/app-restaurante/public/index.php?url=Login";
  }});
    } else {
        Swal.fire({
            title: "Error",
            text: value.msg,
            icon: "error"
        });
    }
    })
    .catch(error => {
    Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "Algo salió muy mal, seguro te llamas José, vuelve a nacer mejor",
        footer: '<a href="#">Por que pasa este problema?</a>'
    });
    });
}
    }
</script>