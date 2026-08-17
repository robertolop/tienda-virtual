# 🛒 Tienda Virtual

Tienda en línea desarrollada en PHP con arquitectura **MVC propia**, sin framework. Incluye catálogo de productos, carrito de compras, proceso de pago con PayPal y un panel administrativo con control de roles y permisos.

## ✨ Funcionalidades

**Tienda**
- Catálogo con categorías, búsqueda y paginación
- Carrito de compras persistente en sesión
- Checkout con PayPal o pago contra entrega
- Registro de clientes y notificaciones por correo

**Panel administrativo**
- Gestión de productos, categorías, clientes y pedidos
- Usuarios con roles y permisos por módulo
- Suscriptores, mensajes de contacto y páginas editables

## 🛠️ Tecnologías

`PHP 8.2` · `MySQL` · `JavaScript` · `Bootstrap` · `PDO` · `PHPMailer` · `API de PayPal`

## 📋 Requisitos

- PHP 8.0 o superior con las extensiones `pdo_mysql`, `openssl`, `curl`, `mbstring`
- MySQL 5.7 o superior
- Node.js (opcional, solo para el atajo `npm run dev`)

## 🚀 Instalación

**1. Clonar el repositorio**
```bash
git clone https://github.com/robertolop/tienda-virtual.git
cd tienda-virtual
```

**2. Crear la base de datos**
```bash
mysql -u root -p -e "CREATE DATABASE db_tiendavirtual;"
mysql -u root -p db_tiendavirtual < db_tiendavirtual.sql
```

**3. Configurar las credenciales**

Copia la plantilla y rellena tus datos:
```bash
cp tienda_virtual/Config/env.example.php tienda_virtual/Config/env.php
```

En `env.php` van las credenciales de la base de datos, las llaves de PayPal y los datos del servidor SMTP. **Este archivo no se versiona** — está en el `.gitignore`.

**4. Levantar el servidor**
```bash
npm run dev
```

O directamente con PHP, sin Node:
```bash
php -S localhost:8000 -t tienda_virtual tienda_virtual/router.php
```

Luego abre **http://localhost:8000**

## 📁 Estructura

```
tienda_virtual/
├── Config/         Configuración y credenciales (env.php)
├── Controllers/    Controladores
├── Models/         Modelos y acceso a datos
├── Views/          Vistas y plantillas
├── Libraries/      Núcleo MVC, PDO y PHPMailer
├── Helpers/        Funciones auxiliares
├── Assets/         CSS, JS e imágenes
├── router.php      Enrutador para el servidor embebido de PHP
└── index.php       Punto de entrada
```

## 📝 Notas

- `router.php` replica la reescritura de URLs del `.htaccess` para poder trabajar sin Apache.
- En `Config.php`, la constante `ENVIRONMENT` controla el envío de correo: `0` usa SMTP vía PHPMailer (desarrollo), `1` usa la función `mail()` de PHP (producción).
- Para desplegar en un servidor con Apache, ajusta `BASE_URL` en `Config.php`; el `.htaccess` ya está incluido.

---

Desarrollado por [Roberto López](https://github.com/robertolop)
