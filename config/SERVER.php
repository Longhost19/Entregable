<?php
	/*=========================================================================
	  CONFIGURACIÓN DE CONEXIÓN A POSTGRESQL (SUPABASE / RENDER)
	  Lee variables de entorno: DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
	  y opcionalmente DB_SSLMODE (por defecto: require para Supabase).
	  Si existe un archivo .env en la raíz (desarrollo local), lo carga.
	=========================================================================*/
	$envFile = dirname(__DIR__) . '/.env';
	if (is_file($envFile) && is_readable($envFile)) {
		$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		foreach ($lines as $line) {
			$line = trim($line);
			if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
				continue;
			}
			list($key, $value) = explode('=', $line, 2);
			$key = trim($key);
			$value = trim($value, " \t\n\r\0\x0B\"'");
			if ($key !== '' && getenv($key) === false) {
				putenv("$key=$value");
				$_ENV[$key] = $value;
			}
		}
	}

	define("SERVER", getenv("DB_HOST") ?: "aws-0-us-east-1.pooler.supabase.com");
	define("PORT", getenv("DB_PORT") ?: "5432");
	define("DB", getenv("DB_NAME") ?: "postgres");
	define("USER", getenv("DB_USER") ?: "postgres");
	define("PASS", getenv("DB_PASS") ?: "");
	define("SSLMODE", getenv("DB_SSLMODE") ?: "require");

	define(
		"SGBD",
		"pgsql:host=" . SERVER . ";port=" . PORT . ";dbname=" . DB . ";sslmode=" . SSLMODE
	);

	const METHOD = "AES-256-CBC";
	const SECRET_KEY = '$PRESTAMOS@2020';
	const SECRET_IV = '037970';
