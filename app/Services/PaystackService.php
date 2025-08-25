<?php
declare(strict_types=1);

namespace App\Services;

final class PaystackService
{
	/**
	 * Verify a Paystack transaction reference.
	 * Returns associative array or null on failure.
	 * Note: Requires network and valid secret key in production.
	 * @param array<string,mixed> $config
	 * @return array<string,mixed>|null
	 */
	public static function verify(array $config, string $reference): ?array
	{
		$secret = $config['paystack']['secret_key'] ?? '';
		if (!$secret) {
			// In local dev without secret, simulate success
			return [ 'status' => true, 'data' => [ 'reference' => $reference, 'amount' => 100, 'status' => 'success' ] ];
		}
		$ch = curl_init();
		curl_setopt_array($ch, [
			CURLOPT_URL => 'https://api.paystack.co/transaction/verify/' . rawurlencode($reference),
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_HTTPHEADER => [ 'Authorization: Bearer ' . $secret ],
		]);
		$response = curl_exec($ch);
		if ($response === false) { return null; }
		$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		if ($code !== 200) { return null; }
		return json_decode($response, true) ?: null;
	}
}

