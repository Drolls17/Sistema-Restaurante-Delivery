<?php

$rutas = [
    '' => [
        'controller' => 'PublicoController',
        'method' => 'index'
    ],
    'publico/index' => [
        'controller' => 'PublicoController',
        'method' => 'index'
    ],
    'menu' => [
        'controller' => 'MenuController',
        'method' => 'index'
    ],
    'pedido' => [
        'controller' => 'PedidoController',
        'method' => 'index'
    ],
    'pedido/agregar' => [
        'controller' => 'PedidoController',
        'method' => 'agregar'
    ],
    'pedido/eliminar' => [
        'controller' => 'PedidoController',
        'method' => 'eliminar'
    ],
    'pedido/vaciar' => [
        'controller' => 'PedidoController',
        'method' => 'vaciar'
    ],
    'Delivery' => [
        'controller' => 'DeliveryController',
        'method' => 'index'
    ],
    'Delivery/guardar' => [
        'controller' => 'DeliveryController',
        'method' => 'guardarPedido'
    ],
    'Mesa' => [
        'controller' => 'MesaController',
        'method' => 'index'
    ],

    'Mesa/guardar' => [
        'controller' => 'MesaController',
        'method' => 'guardarPedido'
    ],
    'Ordenes' => [
    'controller' => 'OrdenController',
    'method' => 'index'
    ],
    'ordenes/guardar' => [
        'controller' => 'OrdenController',
        'method' => 'guardar'
    ],

    'Login' => [
        'controller' => 'LoginController',
        'method' => 'index'
    ],
    'Login/cerrarPrivado' => [
        'controller' => 'LoginController',
        'method' => 'cerrarSesión'
    ],
    'Login/crearPrivado' => [
        'controller' => 'LoginController',
        'method' => 'crearCuenta'
    ],
    'Login/crear' => [
        'controller' => 'LoginController',
        'method' => 'crearUsuario'
    ],
    'Login/autenticar' => [
        'controller' => 'LoginController',
        'method' => 'autenticar'
    ],
    'adminInicio' => [
        'controller' => 'AdminController',
        'method' => 'index'
    ],
    'empleados' => [
        'controller' => 'EmpleadoController',
        'method' => 'index'
    ],
    'empleados/actualizar' => [
        'controller' => 'EmpleadoController',
        'method' => 'actualizar'
    ],
    'empleados/agregar' => [
        'controller' => 'EmpleadoController',
        'method' => 'agregar'
    ],
    'empleados/busqueda' => [
        'controller' => 'EmpleadoController',
        'method' => 'busquedaEmpleado'
    ],
    'productos' => [
        'controller' => 'ProductoController',
        'method' => 'index'
    ],
    'productos/agregar' => [
        'controller' => 'ProductoController',
        'method' => 'agregar'
    ],
    'productos/actualizar' => [
        'controller' => 'ProductoController',
        'method' => 'actualizar'
    ],
    'combos' => [
    'controller' => 'ComboController',
    'method' => 'index'
    ],
    'combos/mostrar' => [
    'controller' => 'ComboController',
    'method' => 'mostrar'
    ],
    'combos/agregar' => [
        'controller' => 'ComboController',
        'method' => 'agregar'
    ],
    'combos/actualizar' => [
        'controller' => 'ComboController',
        'method' => 'actualizar'
    ],
    'combo/getComboAjax' => [
    'controller' => 'ComboController',
    'method' => 'getComboAjax'
    ],
    'tipoProductos' => [
        'controller' => 'TipoProductosController',
        'method' => 'index'
    ],
    'tipoProductos/agregar' => [
        'controller' => 'TipoProductosController',
        'method' => 'agregar'
    ],
    'tipoProductos/actualizar' => [
        'controller' => 'TipoProductosController',
        'method' => 'actualizar'
    ],
    'roles' => [
        'controller' => 'RolController',
        'method' => 'index'
    ],
    'roles/agregar' => [
        'controller' => 'RolController',
        'method' => 'agregar'
    ],
    'roles/actualizar' => [
        'controller' => 'RolController',
        'method' => 'actualizar'
    ],
    'metodoPago' => [
        'controller' => 'MetodoPagoController',
        'method' => 'index'
    ],
    'metodoPago/agregar' => [
        'controller' => 'MetodoPagoController',
        'method' => 'agregar'
    ],
    'metodoPago/actualizar' => [
        'controller' => 'MetodoPagoController',
        'method' => 'actualizar'
    ],
    'metodoPago/cambioEstado' => [
        'controller' => 'MetodoPagoController',
        'method' => 'cambioEstado'
    ],
    'numMesa' => [
        'controller' => 'NumMesaController',
        'method' => 'index'
    ],
    'NumeroMesa/agregar' => [
        'controller' => 'NumMesaController',
        'method' => 'agregar'
    ],
    'NumeroMesa/actualizar' => [
        'controller' => 'NumMesaController',
        'method' => 'actualizar'
    ],
    'NumeroMesa/cambioEstado' => [
        'controller' => 'NumMesaController',
        'method' => 'cambioEstado'
    ],
    'tipoPedido' => [
        'controller' => 'TipoPedidoController',
        'method' => 'index'
    ],
    'tipoPedido/cambioEstado' => [
        'controller' => 'TipoPedidoController',
        'method' => 'cambioEstado'
    ],
    'tipoPedido/agregar' => [
        'controller' => 'TipoPedidoController',
        'method' => 'agregar'
    ],
    'tipoPedido/actualizar' => [
        'controller' => 'TipoPedidoController',
        'method' => 'actualizar'
    ],
    'historial' => [
        'controller' => 'HistorialController',
        'method' => 'index'
    ],
    'comprobante' => [
        'controller' => 'PdfController',
        'method' => 'generar'
    ]
];
