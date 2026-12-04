<?php

require_once __DIR__ . '/run_tests.php';

class PskContractTest extends TestCase {
    public function testPublicApiKeepsItsDocumentedInputAndResponseShape(): void {
        $apiDocs = file_get_contents(__DIR__ . '/../API.md');
        $endpoint = file_get_contents(__DIR__ . '/../src/public-api.php');

        $this->assertTrue(str_contains($apiDocs, '{"name": "peer-name"}'));
        $this->assertTrue(str_contains($apiDocs, '"config":'));
        $this->assertTrue(str_contains($apiDocs, '"script":'));
        $this->assertFalse(str_contains($apiDocs, 'preshared_key'));
        $this->assertFalse(str_contains($endpoint, "'preshared_key'"));
        $this->assertFalse(str_contains($endpoint, "'preshared-key'"));
        $this->assertTrue(str_contains($endpoint, "header('Cache-Control: no-store')"));
    }
}
