<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class BlockchainService
{
    public function isConfigured(): bool
    {
        return filled(config('blockchain.rpc_endpoint'))
            && filled(config('blockchain.contract_address'))
            && filled(config('blockchain.private_key'));
    }

    public function keccak256Payload(array $payload): string
    {
        $canonicalJson = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );

        $response = Http::timeout(60)->post($this->bridgeUrl() . '/hash', [
            'canonical_json' => $canonicalJson,
        ]);

        if (! $response->successful()) {
            throw new Exception('Blockchain bridge hash failed: ' . $response->body());
        }

        $data = $response->json();

        if (! is_array($data) || empty($data['success']) || empty($data['hash'])) {
            throw new Exception('Failed to generate Keccak-256 payload hash.');
        }

        return $data['hash'];
    }

    public function registerCertificate(string $certificateId, string $certificateHash): array
    {
        $this->ensureConfigured();

        $response = Http::timeout(180)->post($this->bridgeUrl() . '/register', [
            'certificate_id' => $certificateId,
            'certificate_hash' => $certificateHash,
        ]);

        if (! $response->successful()) {
            throw new Exception('Blockchain bridge registration failed: ' . $response->body());
        }

        $data = $response->json();

        if (! is_array($data) || empty($data['success'])) {
            throw new Exception(
                'Blockchain certificate registration failed: ' .
                json_encode($data, JSON_UNESCAPED_SLASHES)
            );
        }

        return $data;
    }

    public function registerCertificateHash(string $certificateId, string $certificateHash): array
    {
        return $this->registerCertificate($certificateId, $certificateHash);
    }

    public function verifyCertificate(string $certificateId, string $certificateHash): array
    {
        $this->ensureConfigured();

        $response = Http::timeout(60)->post($this->bridgeUrl() . '/verify', [
            'certificate_id' => $certificateId,
            'certificate_hash' => $certificateHash,
        ]);

        if (! $response->successful()) {
            return [
                'success' => false,
                'verified' => false,
                'error' => $response->body(),
            ];
        }

        $data = $response->json();

        return is_array($data) ? $data : [
            'success' => false,
            'verified' => false,
            'error' => 'Invalid bridge response',
        ];
    }

    public function verifyCertificateHash(string $certificateId, string $certificateHash): array
    {
        return $this->verifyCertificate($certificateId, $certificateHash);
    }

    public function etherscanTxUrl(?string $txHash): ?string
    {
        if (! $txHash || str_starts_with($txHash, 'local-')) {
            return null;
        }

        return rtrim((string) config('blockchain.etherscan_base_url'), '/') . '/tx/' . $txHash;
    }

    public function etherscanAddressUrl(?string $address): ?string
    {
        if (! $address || $address === 'local-dev') {
            return null;
        }

        return rtrim((string) config('blockchain.etherscan_base_url'), '/') . '/address/' . $address;
    }

    private function bridgeUrl(): string
    {
        return rtrim(env('BLOCKCHAIN_BRIDGE_URL', 'http://127.0.0.1:7357'), '/');
    }

    private function ensureConfigured(): void
    {
        if (! $this->isConfigured()) {
            throw new Exception(
                'Blockchain is not configured. Set ETH_RPC_URL, ETH_CONTRACT_ADDRESS, and ETH_PRIVATE_KEY in .env.'
            );
        }
    }
}