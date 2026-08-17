<?php
/**
 * Credenciales y datos sensibles.
 *
 * PLANTILLA. Copia este archivo a Config/env.php y pon los valores reales.
 * Si clonas el proyecto en otra maquina, copia Config/env.example.php
 * a Config/env.php y rellena los valores reales.
 */

return [

	// Base de datos
	'DB_HOST'     => 'CAMBIAR',
	'DB_NAME'     => 'CAMBIAR',
	'DB_USER'     => 'CAMBIAR',
	'DB_PASSWORD' => 'CAMBIAR',
	'DB_CHARSET'  => 'CAMBIAR',

	// API de PayPal
	'URLPAYPAL'   => 'CAMBIAR',
	'IDCLIENTE'   => 'CAMBIAR',
	'SECRET'      => 'CAMBIAR',

	// Servidor SMTP (se usa cuando ENVIRONMENT = 0)
	'SMTP_HOST'        => 'CAMBIAR',
	'SMTP_PORT'        => 587,
	'SMTP_USER'        => 'CAMBIAR',
	'SMTP_PASSWORD'    => 'CAMBIAR',
	'SMTP_FROM_EMAIL'  => 'CAMBIAR',
	'SMTP_FROM_NOMBRE' => 'CAMBIAR',

	// Clave de encriptado de IDs y hash compartido
	'KEY'        => 'CAMBIAR',
	'SHAREDHASH' => 'CAMBIAR',

];
