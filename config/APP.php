<?php
	/*=========================================================================
	  CONFIGURACIÓN GENERAL DE LA APLICACIÓN (RENDER / PRODUCCIÓN)
	  Usa APP_URL si está definida en las variables de entorno; de lo contrario
	  detecta automáticamente protocolo (incluyendo proxy HTTPS de Render),
	  dominio y ruta raíz.
	=========================================================================*/
	$appUrlEnv = getenv("APP_URL");
	if ($appUrlEnv !== false && trim($appUrlEnv) !== "") {
		define("SERVERURL", rtrim(trim($appUrlEnv), "/") . "/");
	} elseif (!defined("SERVERURL")) {
		$esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
			|| (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
			|| (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

		$host = $_SERVER['HTTP_HOST'] ?? '';
		if ($host !== '') {
			$protocolo = $esHttps ? "https://" : "http://";
			$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
			$appRoot = realpath(__DIR__ . '/..');
			$subPath = '';

			if ($docRoot !== false && $appRoot !== false) {
				$docRootNorm = str_replace('\\', '/', $docRoot);
				$appRootNorm = str_replace('\\', '/', $appRoot);
				if (strpos($appRootNorm, $docRootNorm) === 0) {
					$subPath = trim(substr($appRootNorm, strlen($docRootNorm)), '/');
				}
			}

			$baseUrl = $protocolo . $host . ($subPath !== '' ? '/' . $subPath . '/' : '/');
			define("SERVERURL", $baseUrl);
		} else {
			define("SERVERURL", "/");
		}
	}

	const COMPANY = "SISTEMA DE PRESTAMOS";

	const MONEDA = "$";

	date_default_timezone_set("America/Bogota");
