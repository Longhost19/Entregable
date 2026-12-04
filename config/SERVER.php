<?php
	/*=========================================================================
	  CONFIGURACIÓN DE CONEXIÓN A LA BASE DE DATOS (LOCAL Y HOSTING)
	  - En localhost (XAMPP / Laragon / WAMP): usa el bloque local.
	  - En hosting (InfinityFree, Hostinger, cPanel, 000webhost, etc.):
	    actualice las constantes del bloque else con los datos de su hosting.
	=========================================================================*/
	$hostActual = $_SERVER['HTTP_HOST'] ?? 'localhost';
	$esLocal = in_array($hostActual, ['localhost', '127.0.0.1'], true)
		|| strpos($hostActual, 'localhost:') === 0
		|| strpos($hostActual, '127.0.0.1:') === 0;

	if ($esLocal) {
		define("SERVER", "localhost");
		define("DB", "prestamos");
		define("USER", "root");
		define("PASS", "");
	} else {
		// Parámetros para servidor de hosting (InfinityFree)
		define("SERVER", "sql106.infinityfree.com");
		define("DB", "if0_43609053_prestamos");
		define("USER", "if0_43609053");
		define("PASS", "qulHNldNrdEeo");
	}

	define("SGBD", "mysql:host=" . SERVER . ";dbname=" . DB . ";charset=utf8mb4");

	const METHOD = "AES-256-CBC";
	const SECRET_KEY = '$PRESTAMOS@2020';
	const SECRET_IV = '037970';
