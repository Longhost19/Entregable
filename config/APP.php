<?php
	/*=========================================================================
	  CONFIGURACIÓN DE URL Y PARÁMETROS GENERALES DE LA APLICACIÓN
	  Detección automática de URL base (funciona en localhost y en hosting).
	  Si desea fijar manualmente la URL de su hosting, descomente la siguiente
	  línea y coloque su dominio con barra final:
	=========================================================================*/
	// define("SERVERURL", "https://tudominio.com/");

	if (!defined("SERVERURL")) {
		$esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
			|| (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
			|| (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);

		$protocolo = $esHttps ? "https://" : "http://";
		$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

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
	}

	const COMPANY = "SISTEMA DE PRESTAMOS";

	const MONEDA = "$";

	date_default_timezone_set("America/Bogota");
