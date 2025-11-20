# Sistema de Delivery / Restaurante "Del Sabor"

## Portada

**Título**: Sistema de Delivery / Restaurante

**Fecha**: 17/11/2025 

## Índice

1. Introducción
2. Tecnologías Utilizadas
3. Requerimientos del Sistema
4. Arquitectura del Sistema
5. Funcionalidades del Proyecto
6. Proceso de Desarrollo
7. Conclusiones
8. Referencias

---

# 1. INTRODUCCIÓN

### Descripción General 

El proyecto consiste en el desarrollo de una **plataforma web integral** destinada a la gestión de ventas y pedidos para el restaurante "**Del Sabor**". Esta aplicación está diseñada para modernizar y optimizar los procesos de servicio, cubriendo tres áreas principales:

* **Pedidos a Domicilio (Delivery):** Permite a los clientes hacer pedidos en línea con seguimiento del estado.
* **Servicio en Mesa:** Facilita a los meseros la toma rápida de pedidos a través de dispositivos móviles/tabletas.
* **Gestión de Operaciones:** Proporciona a los administradores herramientas para manejar el menú, el inventario, el personal y la generación de reportes.

### Objetivos 

* **Objetivo Principal:** Desarrollar una plataforma web completa y eficiente que automatice la gestión de pedidos (delivery y en mesa) del restaurante "Del Sabor" para aumentar la velocidad del servicio y la satisfacción del cliente.
* **Objetivos Secundarios:**
    * Integrar un sistema de pago seguro que acepte transacciones electrónicas (tarjeta, códigos QR como Yape/Plin, etc.) además de pagos en efectivo.
    * Implementar un panel de cocina dinámico que muestre los pedidos en tiempo real.
    * Ofrecer herramientas de administración robustas para gestionar el inventario en tiempo real.

### Justificación 

* **Crecimiento del Mercado Delivery:** Exige una solución propia y eficiente para no depender de plataformas de terceros.
* **Digitalización del Servicio en Mesa:** Elimina el uso de comandas en papel, reduciendo errores.
* **Selección Tecnológica:** **MySQL** fue seleccionada como tecnología principal debido a su facilidad de desarrollo, escalabilidad y rendimiento.

---

# 2. TECNOLOGÍAS UTILIZADAS

* **Backend (Lógica de Negocio):** Se ha seleccionado el lenguaje **PHP nativo**  para el desarrollo del backend, evitando el *overhead* de un *framework* de alto nivel.
* **Frontend (Interfaz de Usuario):**
    * **HTML5 y CSS3** para la estructura y presentación visual.
    * **JavaScript (Vanilla JS)** para la interactividad dinámica y peticiones asíncronas.
* **Estilos y Layout:** **Bootstrap** como librería principal, garantizando un **Diseño Responsivo** y **Desarrollo Acelerado**.
* **Autenticación:** **Sistema de Autenticación Propio**.Esto permitió personalizar rigurosamente las políticas de *hashing* y *salting* de contraseñas.
* **Base de Datos:** **MySQL**.Elegido por su robustez, rendimiento y capacidad para manejar grandes volúmenes de transacciones.
* **Herramientas Adicionales:** El proyecto se mantuvo *lean* (ligero), y la **gestión de dependencias fue manual**.

---

# 3. REQUERIMIENTOS DEL SISTEMA

### Funcionales

1.  **Gestión de Empleados:** Permite al Administrador visualizar, agregar, actualizar y deshabilitar (`suspender`) cuentas de empleados.
2.  **Gestión de Productos y Menú:** Permite el CRUD (visualizar, agregar, actualizar, deshabilitar) de platos individuales y gestionar su disponibilidad.
3.  **Gestión de Combos/Ofertas:** Permite gestionar (visualizar, agregar, actualizar y deshabilitar) combos especiales que asocian múltiples productos.
4.  **Visualización y Gestión de Pedidos:** Permite visualizar el historial de pedidos, detalles (productos solicitados, monto) y actualizar el estado (Pendiente, En Preparación, etc.).
5.  **Dashboard e Indicadores Clave (KPIs):** Implementar un *Dashboard* que muestre métricas en tiempo real (ventas, pedidos activos).
6.  **Autenticación de Usuario (Público - por implementar):** Permitir al cliente crear cuenta e iniciar/cerrar sesión.
7.  **Proceso de Pedido (Público):** Permite agregar productos/combos a un carrito y seleccionar la modalidad de pedido (**Delivery o Recojo en Local**).

### No Funcionales
1.  **Seguridad en Autenticación y Datos:** Implementar políticas rigurosas de *hashing* y *salting* para la `clave` (contraseña) y un estricto control de acceso basado en roles.
2.  **Interfaz Responsiva:** La interfaz se debe adaptar a todos los dispositivos (escritorio, *tablet* y *smartphone*).
3.  **Rendimiento Óptimo:** La arquitectura debe ser ligera y optimizada para la alta concurrencia en horas pico.

---

# 4. ARQUITECTURA DEL SISTEMA

### Estructura MVC del Proyecto

El sistema está estructurado en torno al patrón **Modelo-Vista-Controlador (MVC)**.

* **Models:** Incluyen `Usuario.php`, `Inventario.php`, `Menu.php`, `Pedido.php`, `Repartidor.php`.
* **Controllers:** Incluyen `AuthController.php`, `InventarioController.php`, `MenuController.php`, `PedidoController.php`, `UsuarioController.php`.
* **Views:** Organizadas en `admin/` (dashboard, inventario, pedidos) y `public/` (home, menu, promociones).

### Diagramas UML

1.  **Diagrama de Casos de Uso (CUN):** Muestra cómo los **Admin** y **Empleado** usan funcionalidades clave como **Login**, **Modificar Menú**, y **Atender Pedidos**.
2.  **Diagrama de Clases:** Define la estructura de las tablas (`cliente`, `pedido`, `producto`, `combo`, `empleado`, `rol`) y sus relaciones de composición y agregación.
3. **Diagrama de Despliegue:** Muestra la arquitectura física de **3 Nodos**: **Empleado Web** (Vistas HTML/JS), **Servidor de Aplicación** (Código PHP/Apache), y **Servidor de Base de Datos** (MySQL BD).
4.  **Diagrama de Secuencia:** Ilustra el flujo dinámico, como el proceso de **Consulta y Selección de Menú** por parte del Empleado o Cliente.

---

# 5. FUNCIONALIDADES DEL PROYECTO

### Sistema de Autenticación
**Registro de Usuarios:** Campo obligatorio para nombre, correo, contraseña, con opción a agregar teléfono.
**Login/Logout:** Formulario con credenciales y mecanismo de cierre de sesión seguro.
* **Recuperación de Contraseña:** Envío de enlace de restablecimiento al correo.

### Perfil de Usuario
**Edición de datos personales:** Permite modificar nombre, correo electrónico y contraseña.
**Eliminación de cuenta:** Permite al usuario eliminar su cuenta de forma permanente con mecanismo de confirmación.

### Sistema de Pedido
**Atender Pedido:** Permite buscar y explorar platillos en el menú, mostrando nombre, precio, promociones, cantidad disponible e imagen. 

### Acceso al sistema
**Para acceder al sistema se le proporcionara las siguientes credenciales:** Usuario: admin, Contraseña: 1234, desde el rol de administrador es posible acceder a la vista publica en la seccion de ventas, para demostrar que el rol de trabajador tiene acceso limitado le recomendamos realizar la creación de una cuenta para la vista de trabajador.
