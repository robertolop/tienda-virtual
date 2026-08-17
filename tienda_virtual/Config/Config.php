<?php 
	//Carga de credenciales desde Config/env.php (fuera del control de versiones).
	if(!file_exists(__DIR__."/env.php")){
		die("<h3>Falta Config/env.php</h3>
			 <p>Copia <code>Config/env.example.php</code> a <code>Config/env.php</code> y pon tus credenciales.</p>");
	}
	$env = require __DIR__."/env.php";

	//Base de datos
	define('DB_HOST',     $env['DB_HOST']);
	define('DB_NAME',     $env['DB_NAME']);
	define('DB_USER',     $env['DB_USER']);
	define('DB_PASSWORD', $env['DB_PASSWORD']);
	define('DB_CHARSET',  $env['DB_CHARSET']);

	//Api PayPal
	define('URLPAYPAL', $env['URLPAYPAL']);
	define('IDCLIENTE', $env['IDCLIENTE']);
	define('SECRET',    $env['SECRET']);

	//Servidor SMTP
	define('SMTP_HOST',        $env['SMTP_HOST']);
	define('SMTP_PORT',        $env['SMTP_PORT']);
	define('SMTP_USER',        $env['SMTP_USER']);
	define('SMTP_PASSWORD',    $env['SMTP_PASSWORD']);
	define('SMTP_FROM_EMAIL',  $env['SMTP_FROM_EMAIL']);
	define('SMTP_FROM_NOMBRE', $env['SMTP_FROM_NOMBRE']);

	//Encriptado
	define('KEY',        $env['KEY']);
	define('SHAREDHASH', $env['SHAREDHASH']);

	const BASE_URL = "http://localhost:8000";
	//const BASE_URL = "http://localhost/tienda_virtual";
	//const BASE_URL = "https://abelosh.com/tiendavirtual";

	//Zona horaria
	date_default_timezone_set('America/Guatemala');

	//Datos de conexión, PayPal, SMTP y llaves: ver Config/env.php

	//Para envío de correo
	const ENVIRONMENT = 0; // Local: 0, Produccion: 1

	//Deliminadores decimal y millar Ej. 24,1989.00
	const SPD = ".";
	const SPM = ",";

	//Simbolo de moneda
	const SMONEY = "$";
	const CURRENCY = "USD";

	//Api PayPal
	//SANDBOX PAYPAL
	//LIVE PAYPAL
	//const URLPAYPAL = "https://api-m.paypal.com";
	//const IDCLIENTE = "";
	//const SECRET = "";

	//Datos envio de correo
	const NOMBRE_REMITENTE = "Tienda Virtual";
	const EMAIL_REMITENTE = "mr.jowade@gmail.com";
	const NOMBRE_EMPESA = "Elosware";
	const WEB_EMPRESA = "www.abelosh.com";

	const DESCRIPCION = "La mejor tienda en línea con artículos de moda.";

	//Datos Empresa
	const DIRECCION = "Avenida las Américas Zona 13, Guatemala";
	const TELEMPRESA = "+(503)78787845";
	const WHATSAPP = "+50278787845";
	const EMAIL_EMPRESA = "mr.jowade@gmail.com";
	const EMAIL_PEDIDOS = "mr.jowade@gmail.com"; 
	const EMAIL_SUSCRIPCION = "mr.jowade@gmail.com";
	const EMAIL_CONTACTO = "mr.jowade@gmail.com";

	const CAT_SLIDER = "1,2,3";
	const CAT_BANNER = "4,5,6";
	const CAT_FOOTER = "1,2,3,4,5";

	//Datos para Encriptar / Desencriptar
	const METHODENCRIPT = "AES-128-ECB";

	//Envío
	const COSTOENVIO = 5;

	//Módulos
	const MDASHBOARD = 1;
	const MUSUARIOS = 2;
	const MCLIENTES = 3;
	const MPRODUCTOS = 4;
	const MPEDIDOS = 5;
	const MCATEGORIAS = 6;
	const MSUSCRIPTORES = 7;
	const MDCONTACTOS = 8;
	const MDPAGINAS = 9;

	//Páginas
	const PINICIO = 1;
	const PTIENDA = 2;
	const PCARRITO = 3;
	const PNOSOTROS = 4;
	const PCONTACTO = 5;
	const PPREGUNTAS = 6;
	const PTERMINOS = 7;
	const PSUCURSALES = 8;
	const PERROR = 9;

	//Roles
	const RADMINISTRADOR = 1;
	const RSUPERVISOR = 2;
	const RCLIENTES = 3;

	const STATUS = array('Completo','Aprobado','Cancelado','Reembolsado','Pendiente','Entregado');

	//Productos por página
	const CANTPORDHOME = 8;
	const PROPORPAGINA = 4;
	const PROCATEGORIA = 4;
	const PROBUSCAR = 4;

	//REDES SOCIALES
	const FACEBOOK = "https://www.facebook.com/abelosh";
	const INSTAGRAM = "https://www.instagram.com/febel24/";

 ?>