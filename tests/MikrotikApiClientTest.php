<?php

require_once __DIR__ . '/run_tests.php';

class TestableMikrotikApiClient extends MikrotikApiClient {
    public array $queryCalls = [];
    private array $mockResponses = [];

    public function setMockResponse(string $action, array $response): void {
        $this->mockResponses[$action] = $response;
    }

    protected function queryNativeApi(array $peerNames = [], string $action = 'get_peers', array $extraData = []): array {
        $this->queryCalls[] = [
            'peerNames' => $peerNames,
            'action' => $action,
            'extraData' => $extraData,
        ];
        return $this->mockResponses[$action] ?? [];
    }
}

class MikrotikApiClientTest extends TestCase {
    private array $baseConfig = [
        'host' => '192.168.88.1',
        'username' => 'admin',
        'password' => 'pass',
        'interface' => 'WG-Test',
        'native_api' => [
            'port' => 8728,
            'tls' => false,
            'python_script' => __DIR__ . '/../src/get_peer_data.py',
        ],
    ];

    // ── getPeers ────────────────────────────────────────────────────

    public function testGetPeersReturnsEmptyWhenNoData(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $this->assertEquals([], $client->getPeers());
    }

    public function testGetPeersFiltersInterfaceEntry(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_peers', [
            'WG-Test' => ['public-key' => 'server_pub_key'],
            'Peer1' => [
                '.id' => '*1',
                'allowed-address' => '10.0.0.2/32',
                'last-handshake' => '5s',
                'public-key' => 'peer1_pub_key',
                'uses_psk' => true,
                'preshared-key' => 'do-not-expose-this-key',
                'rx' => 1024,
                'tx' => 2048,
            ],
            'Peer2' => [
                '.id' => '*2',
                'allowed-address' => '10.0.0.3/32',
                'last-handshake' => 'never',
                'public-key' => 'peer2_pub_key',
                'rx' => 0,
                'tx' => 0,
            ],
        ]);

        $peers = $client->getPeers();
        $this->assertCount(2, $peers);
        $this->assertEquals('Peer1', $peers[0]['name']);
        $this->assertEquals('Peer2', $peers[1]['name']);
        $this->assertEquals('10.0.0.2/32', $peers[0]['allowed-address']);
        $this->assertTrue($peers[0]['uses_psk']);
        $this->assertFalse($peers[1]['uses_psk']);
        $this->assertFalse(array_key_exists('preshared-key', $peers[0]));
        $this->assertFalse(str_contains(json_encode($peers), 'do-not-expose-this-key'));
    }

    public function testGetPeersFormatsHandshake(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_peers', [
            'Peer1' => [
                '.id' => '*1',
                'allowed-address' => '10.0.0.2/32',
                'last-handshake' => '20h44m42s',
                'public-key' => 'pk1',
                'rx' => 0,
                'tx' => 0,
            ],
        ]);

        $peers = $client->getPeers();
        $this->assertEquals('20h 44m 42s', $peers[0]['handshake_formatted']);
    }

    public function testGetPeersFormatsBytes(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_peers', [
            'Peer1' => [
                '.id' => '*1',
                'allowed-address' => '10.0.0.2/32',
                'last-handshake' => '5s',
                'public-key' => 'pk1',
                'rx' => 5976883,
                'tx' => 491827,
            ],
        ]);

        $peers = $client->getPeers();
        $this->assertEquals('5.70 MiB', $peers[0]['rx_formatted']);
        $this->assertEquals('480.30 KiB', $peers[0]['tx_formatted']);
    }

    // ── getPeersAndInterface ───────────────────────────────────────

    public function testGetPeersAndInterfaceUsesASingleBridgeCall(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_peers', [
            'WG-Test' => [
                'name' => 'WG-Test',
                'public-key' => 'server_pub_key',
                'running' => 'true',
                'disabled' => 'false',
                'listen-port' => '13231',
                'mtu' => '1420',
                'comment' => 'main',
            ],
            'Peer1' => [
                '.id' => '*1',
                'allowed-address' => '10.0.0.2/32',
                'last-handshake' => '5s',
                'public-key' => 'pk1',
                'rx' => 0,
                'tx' => 0,
            ],
        ]);

        $snapshot = $client->getPeersAndInterface();

        $this->assertCount(1, $client->queryCalls);
        $this->assertEquals('get_peers', $client->queryCalls[0]['action']);
        $this->assertCount(1, $snapshot['peers']);
        $this->assertEquals('Peer1', $snapshot['peers'][0]['name']);
        $this->assertEquals('WG-Test', $snapshot['interface']['name']);
        $this->assertTrue($snapshot['interface']['running']);
        $this->assertFalse($snapshot['interface']['disabled']);
        $this->assertEquals(13231, $snapshot['interface']['listen-port']);
        $this->assertEquals('main', $snapshot['interface']['comment']);
    }

    public function testGetPeersAndInterfaceReturnsNullInterfaceWhenMissing(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_peers', [
            'Peer1' => [
                '.id' => '*1',
                'allowed-address' => '10.0.0.2/32',
                'public-key' => 'pk1',
                'rx' => 0,
                'tx' => 0,
            ],
        ]);

        $snapshot = $client->getPeersAndInterface();

        $this->assertCount(1, $snapshot['peers']);
        $this->assertEquals(null, $snapshot['interface']);
    }

    // ── getServerPublicKey ───────────────────────────────────────

    public function testGetServerPublicKey(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_interface', [
            'WG-Test' => ['public-key' => 'SERVER_PUB_KEY'],
        ]);

        $key = $client->getServerPublicKey();
        $this->assertEquals('SERVER_PUB_KEY', $key);
    }

    public function testGetServerPublicKeyFallbackToFirst(): void {
        $client = new TestableMikrotikApiClient([
            'host' => '192.168.88.1',
            'username' => 'admin',
            'password' => 'pass',
            'interface' => 'NonExistent',
            'native_api' => [
                'port' => 8728,
                'tls' => false,
                'python_script' => __DIR__ . '/../src/get_peer_data.py',
            ],
        ]);
        $client->setMockResponse('get_interface', [
            'WG-Real' => ['public-key' => 'FALLBACK_KEY'],
        ]);

        $key = $client->getServerPublicKey();
        $this->assertEquals('FALLBACK_KEY', $key);
    }

    public function testGetServerPublicKeyThrowsWhenNotFound(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_interface', []);

        $threw = false;
        try {
            $client->getServerPublicKey();
        } catch (Exception $e) {
            $threw = true;
            $this->assertTrue(str_contains($e->getMessage(), 'not found'));
        }
        if (!$threw) {
            $this->assertTrue(false, 'Expected exception when interface not found');
        }
    }

    // ── getAllPeers ────────────────────────────────────────────────

    public function testGetAllPeers(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        // The Python bridge returns peers keyed by name for get_all_peers.
        $client->setMockResponse('get_all_peers', [
            'Peer1' => ['name' => 'Peer1'],
        ]);

        $result = $client->getAllPeers();
        $this->assertCount(1, $result);
        $this->assertEquals('Peer1', $result[0]['name']);
    }

    // ── addPeer ────────────────────────────────────────────────────

    public function testAddPeer(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('add_peer', ['.id' => '*99']);

        $result = $client->addPeer([
            'interface' => 'WG-Test',
            'public-key' => 'new_pub_key',
            'allowed-address' => '10.0.0.5/32',
            'name' => 'NewPeer',
            'preshared-key' => 'generated-psk',
        ]);

        $this->assertCount(1, $client->queryCalls);
        $this->assertEquals('add_peer', $client->queryCalls[0]['action']);
        $this->assertEquals('NewPeer', $client->queryCalls[0]['extraData']['payload']['name']);
        $this->assertEquals('generated-psk', $client->queryCalls[0]['extraData']['payload']['preshared-key']);
    }

    // ── updatePeer ─────────────────────────────────────────────────

    public function testUpdatePeer(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('update_peer', []);

        $client->updatePeer('*1', ['name' => 'Updated', 'public-key' => 'new-pub', 'preshared-key' => 'new-psk']);

        $this->assertCount(1, $client->queryCalls);
        $this->assertEquals('update_peer', $client->queryCalls[0]['action']);
        $this->assertEquals('*1', $client->queryCalls[0]['extraData']['peer_id']);
        $this->assertEquals('Updated', $client->queryCalls[0]['extraData']['update_data']['name']);
        $this->assertEquals('new-psk', $client->queryCalls[0]['extraData']['update_data']['preshared-key']);
    }

    public function testNativeClientRejectsCreateAndKeyRotationWithoutPsk(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);

        foreach ([
            fn() => $client->addPeer(['interface' => 'WG-Test', 'public-key' => 'pub']),
            fn() => $client->updatePeer('*1', ['public-key' => 'new-pub']),
        ] as $operation) {
            $threw = false;
            try {
                $operation();
            } catch (InvalidArgumentException $e) {
                $threw = true;
                $this->assertTrue(str_contains($e->getMessage(), 'preshared-key'));
            }
            $this->assertTrue($threw, 'Native client must reject create/key rotation without a PSK');
        }
        $this->assertEquals([], $client->queryCalls, 'No native bridge request may omit the mandatory PSK');
    }

    public function testNativeManagerCreatesAndRegeneratesPeersWithExportedPsk(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_all_peers', []);
        $client->setMockResponse('get_interface', [
            'WG-Test' => ['public-key' => 'SERVER_PUBLIC_KEY'],
        ]);
        $client->setMockResponse('add_peer', ['.id' => '*9']);

        $config = [
            'interface' => 'WG-Test',
            'subnet' => '10.0.0.0/24',
            'server_ip' => '10.0.0.1',
            'endpoint' => 'vpn.example.com:13231',
            'client_allowed_ips' => '10.0.0.0/24',
        ];
        $manager = new WireGuardManager($client, $config);
        $created = $manager->addPeer('Native-Peer');

        $createCall = $client->queryCalls[2];
        $psk = $createCall['extraData']['payload']['preshared-key'];
        $this->assertTrue(strlen(base64_decode($psk, true)) === 32);
        $this->assertTrue(str_contains($created['config'], "PresharedKey = $psk"));
        $this->assertTrue(str_contains($created['script'], "preshared-key=\"$psk\""));

        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_peers', [
            'Native-Peer' => [
                '.id' => '*9',
                'allowed-address' => '10.0.0.9/32',
                'uses_psk' => false,
            ],
        ]);
        $client->setMockResponse('get_interface', [
            'WG-Test' => ['public-key' => 'SERVER_PUBLIC_KEY'],
        ]);
        $client->setMockResponse('update_peer', []);
        $manager = new WireGuardManager($client, $config);
        $regenerated = $manager->regeneratePeer('Native-Peer');

        $updateCall = $client->queryCalls[2];
        $rotatedPsk = $updateCall['extraData']['update_data']['preshared-key'];
        $this->assertTrue(strlen(base64_decode($rotatedPsk, true)) === 32);
        $this->assertTrue(isset($updateCall['extraData']['update_data']['public-key']));
        $this->assertTrue(str_contains($regenerated['config'], "PresharedKey = $rotatedPsk"));
        $this->assertTrue(str_contains($regenerated['script'], "preshared-key=\"$rotatedPsk\""));
    }

    public function testNativeBridgeRequestsPskButOnlyReturnsItsPresence(): void {
        $bridge = file_get_contents(__DIR__ . '/../src/get_peer_data.py');

        $this->assertTrue(str_contains($bridge, "Key('preshared-key')"));
        $this->assertTrue(str_contains($bridge, "'uses_psk': bool(p.get('preshared-key'))"));
        $this->assertTrue(str_contains($bridge, "if not payload['preshared-key']:"));
        $this->assertTrue(str_contains($bridge, "if 'public-key' in update_data and not update_data.get('preshared-key'):"));
        $this->assertFalse(
            preg_match("/'preshared-key'\\s*:\\s*p\\.get\\('preshared-key'\\)/", $bridge) === 1,
            'The bridge must not serialize the PSK value in peer-list results'
        );
        $this->assertTrue(
            str_contains($bridge, "query = api.path('/interface/wireguard/peers').select(*allocation_fields)"),
            'IP-allocation reads should not depend on PSK property support'
        );
    }

    public function testBridgeErrorsAndLogsNeverContainPskValues(): void {
        $scriptPath = tempnam(sys_get_temp_dir(), 'wg-bridge-');
        $logPath = tempnam(sys_get_temp_dir(), 'wg-log-');
        $psk = 'test-psk-must-not-leak';
        $previousErrorLog = ini_get('error_log');

        try {
            file_put_contents($scriptPath, <<<'PY'
import json
import sys

request = json.load(sys.stdin)
print(json.dumps({"error": "Router echoed " + request["payload"]["preshared-key"]}))
sys.exit(1)
PY
            );
            ini_set('error_log', $logPath);

            $client = new MikrotikApiClient([
                'host' => '127.0.0.1',
                'username' => 'test',
                'password' => 'test-password',
                'interface' => 'WG-Test',
                'native_api' => [
                    'port' => 8728,
                    'tls' => false,
                    'python_script' => $scriptPath,
                ],
            ]);

            $threw = false;
            try {
                $client->addPeer([
                    'interface' => 'WG-Test',
                    'public-key' => 'public-key',
                    'preshared-key' => $psk,
                    'allowed-address' => '10.0.0.2/32',
                    'name' => 'Peer',
                ]);
            } catch (Exception $e) {
                $threw = true;
                $this->assertFalse(str_contains($e->getMessage(), $psk));
            }
            $this->assertTrue($threw, 'The bridge should report its failure');

            $log = file_get_contents($logPath);
            $this->assertFalse(str_contains($log, $psk), 'Bridge errors must be redacted before error_log');
        } finally {
            if ($previousErrorLog !== false) {
                ini_set('error_log', $previousErrorLog);
            }
            @unlink($scriptPath);
            @unlink($logPath);
        }
    }

    // ── deletePeer ─────────────────────────────────────────────────

    public function testDeletePeer(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('delete_peer', []);

        $client->deletePeer('*1');

        $this->assertCount(1, $client->queryCalls);
        $this->assertEquals('delete_peer', $client->queryCalls[0]['action']);
        $this->assertEquals('*1', $client->queryCalls[0]['extraData']['peer_id']);
    }

    // ── getInterface ───────────────────────────────────────────────

    public function testGetInterfaceFromConfig(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $this->assertEquals('WG-Test', $client->getInterface());
    }

    public function testGetInterfaceDefault(): void {
        $client = new TestableMikrotikApiClient([
            'host' => '192.168.88.1',
            'username' => 'admin',
            'password' => 'pass',
            'native_api' => [
                'port' => 8728,
                'tls' => false,
                'python_script' => __DIR__ . '/../src/get_peer_data.py',
            ],
        ]);
        $this->assertEquals('WireGuard-ResNovae', $client->getInterface());
    }

    // ── getPppSecrets / getPppActive ───────────────────────────────

    public function testGetPppSecrets(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_ppp_secrets', [
            ['.id' => '*1', 'name' => 'user1', 'service' => 'sstp'],
        ]);

        $result = $client->getPppSecrets();
        $this->assertCount(1, $result);
        $this->assertEquals('user1', $result[0]['name']);
    }

    public function testGetPppActive(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $client->setMockResponse('get_ppp_active', [
            ['.id' => '*1', 'name' => 'user1', 'service' => 'sstp'],
        ]);

        $result = $client->getPppActive();
        $this->assertCount(1, $result);
        $this->assertEquals('user1', $result[0]['name']);
    }

    // ── request method ─────────────────────────────────────────────

    public function testRequestThrowsInNativeMode(): void {
        $client = new TestableMikrotikApiClient($this->baseConfig);
        $threw = false;
        try {
            $client->request('GET', '/test');
        } catch (Exception $e) {
            $threw = true;
            $this->assertTrue(str_contains($e->getMessage(), 'not supported in native mode'));
        }
        if (!$threw) {
            $this->assertTrue(false, 'Expected exception when calling request() in native mode');
        }
    }
}
