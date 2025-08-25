<?php
declare(strict_types=1);

namespace Core;

final class Storage
{
	public static function putJson(string $path, array $data): void
	{
		$full = self::fullPath($path);
		self::ensureDir(dirname($full));
		file_put_contents($full, json_encode($data, JSON_PRETTY_PRINT));
	}

	/** @return array<string,mixed>|null */
	public static function getJson(string $path): ?array
	{
		$full = self::fullPath($path);
		if (!is_file($full)) { return null; }
		$content = file_get_contents($full) ?: '';
		return json_decode($content, true) ?: null;
	}

	public static function exists(string $path): bool
	{
		return is_file(self::fullPath($path));
	}

	public static function listFiles(string $dir): array
	{
		$full = self::fullPath($dir);
		if (!is_dir($full)) { return []; }
		$files = array_values(array_filter(scandir($full) ?: [], fn($f) => $f !== '.' && $f !== '..'));
		return array_map(fn($f) => $full . '/' . $f, $files);
	}

	private static function ensureDir(string $dir): void
	{
		if (!is_dir($dir)) { mkdir($dir, 0777, true); }
	}

	private static function fullPath(string $path): string
	{
		return BASE_PATH . '/storage/' . ltrim($path, '/');
	}
}

