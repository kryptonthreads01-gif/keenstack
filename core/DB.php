<?php
declare(strict_types=1);

namespace Core;

use PDO;
use PDOException;

final class DB
{
	private static ?PDO $pdo = null;

	/**
	 * Initialize and return a shared PDO connection.
	 * @param array<string,mixed> $config
	 */
	public static function conn(array $config): PDO
	{
		if (self::$pdo instanceof PDO) {
			return self::$pdo;
		}
		$dsn = sprintf('%s:host=%s;port=%d;dbname=%s;charset=%s',
			$config['db']['driver'] ?? 'mysql',
			$config['db']['host'] ?? '127.0.0.1',
			(int)($config['db']['port'] ?? 3306),
			$config['db']['database'] ?? 'shoplite',
			$config['db']['charset'] ?? 'utf8mb4'
		);
		try {
			self::$pdo = new PDO($dsn, $config['db']['username'] ?? 'root', $config['db']['password'] ?? '', [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			]);
			return self::$pdo;
		} catch (PDOException $e) {
			http_response_code(500);
			echo 'Database connection failed';
			exit;
		}
	}
}

