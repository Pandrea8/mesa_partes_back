<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/cons.php';
require_once __DIR__ . '/../app/helpers/helpers.php';
date_default_timezone_set('America/Lima');

$ruta = !empty($_GET['url']) ? urldecode($_GET['url']) : 'Home/index';
$arrayRuta = explode("/", $ruta);

function convertToPascalCase($string)
{
	return str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
}

$controller = convertToPascalCase($arrayRuta[0]);
$method = "index";
$params = [];

if (!empty($arrayRuta[1])) {
	if ($arrayRuta[1] != "") {
		$method = $arrayRuta[1];
	}
}

if (!empty($arrayRuta[2])) {
	if ($arrayRuta[2] != "") {
		for ($i = 2; $i < count($arrayRuta); $i++) {
			$params[] = $arrayRuta[$i];
		}
	}
}

require_once(__DIR__ . '/../app/libraries/Core/Autoload.php');
require_once(__DIR__ . '/../app/libraries/Core/Load.php');