<?php

require_once __DIR__ . '/run_tests.php';

class SensitiveDataRedactorTest extends TestCase {
    public function testPskAndPrivateKeyAreRedactedFromRouterErrors(): void {
        $psk = 'base64-psk-value';
        $privateKey = 'base64-private-key';
        $message = "Router rejected preshared-key=$psk and private-key=$privateKey";
        $context = [
            'payload' => [
                'preshared-key' => $psk,
                'nested' => ['private-key' => $privateKey],
            ],
        ];

        $redacted = SensitiveDataRedactor::redact($message, $context);

        $this->assertFalse(str_contains($redacted, $psk));
        $this->assertFalse(str_contains($redacted, $privateKey));
        $this->assertTrue(str_contains($redacted, '[REDACTED]'));
    }
}
