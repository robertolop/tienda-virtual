<?php
/**
 * Router para el servidor embebido de PHP (php -S).
 * Replica la regla de reescritura del .htaccess:
 * si el archivo existe se sirve tal cual, si no todo va a index.php?url=...
 *
 * Uso:  php -S localhost:8000 -t . router.php
 */

// El proyecto usa require relativos (Config/Config.php, Libraries/...),
// asi que el directorio de trabajo debe ser la raiz del proyecto sin importar
// desde donde se haya lanzado el servidor.
chdir(__DIR__);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Archivos reales (Assets, imagenes, css, js) se sirven directo.
$archivo = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $uri);
if ($uri !== '/' && is_file($archivo)) {
	return false;
}

// El resto entra al front controller.
$_GET['url'] = ltrim($uri, '/');
$_SERVER['SCRIPT_NAME'] = '/index.php';

require __DIR__ . '/index.php';
