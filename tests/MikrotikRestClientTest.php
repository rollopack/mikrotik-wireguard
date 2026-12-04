<?php

require_once __DIR__ . '/run_tests.php';
require_once __DIR__ . '/../src/MikrotikRestClient.php';

class PskAwareRestClient extends MikrotikRestClient {
    public array $calls = [];
    public array $peerResponse = [];

    public function __construct(array $peerResponse = []) {
        parent::__construct('router.example.com', 'admin', 'pass');
        $this->peerResponse = $peerResponse;
    }

    public function request(string $method, string $path, ?array $data = null, array $query = []): array {
        $this->calls[] = compact('method', 'path', 'data', 'query');
        if (strtoupper($method) === 'GET' && $path === '/interface/wireguard/peers') {
            return $this->peerResponse;
        }
        return [];
    }
}

class MikrotikRestClientTest extends TestCase {
    private function readBaseUrl(MikrotikRestClient $client): string {
        $ref = new ReflectionClass($client);
        $prop = $ref->getProperty('baseUrl');
        return $prop->getValue($client);
    }

    public function testBaseUrlWithBareHost(): void {
        $client = new MikrotikRestClient('192.168.88.1', 'admin', 'pass');
        $this->assertEquals('https://192.168.88.1/rest', $this->readBaseUrl($client));
    }

    public function testBaseUrlWithHttpsScheme(): void {
        $client = new MikrotikRestClient('https://192.168.88.1', 'admin', 'pass');
        $this->assertEquals('https://192.168.88.1/rest', $this->readBaseUrl($client));
    }

    public function testBaseUrlWithHttpScheme(): void {
        $client = new MikrotikRestClient('http://192.168.88.1', 'admin', 'pass');
        $this->assertEquals('http://192.168.88.1/rest', $this->readBaseUrl($client));
    }

    public function testBaseUrlWithTrailingSlash(): void {
        $client = new MikrotikRestClient('https://192.168.88.1/', 'admin', 'pass');
        $this->assertEquals('https://192.168.88.1/rest', $this->readBaseUrl($client));
    }

    public function testBaseUrlDoesNotDuplicateRest(): void {
        $client = new MikrotikRestClient('https://192.168.88.1/rest', 'admin', 'pass');
        $this->assertEquals('https://192.168.88.1/rest', $this->readBaseUrl($client));
    }

    public function testBaseUrlWithHostname(): void {
        $client = new MikrotikRestClient('router.example.com', 'admin', 'pass');
        $this->assertEquals('https://router.example.com/rest', $this->readBaseUrl($client));
    }

    public function testGetInterface(): void {
        $client = new MikrotikRestClient('192.168.88.1', 'admin', 'pass', false, 10, 'WG-Interface');
        $this->assertEquals('WG-Interface', $client->getInterface());
    }

    private function buildUrl(MikrotikRestClient $client, string $path, array $query = []): string {
        $method = new ReflectionMethod($client, 'buildUrl');
        return $method->invoke($client, $path, $query);
    }

    public function testBuildUrlWithoutQueryIsUnchanged(): void {
        $client = new MikrotikRestClient('192.168.88.1', 'admin', 'pass');

        $this->assertEquals(
            'https://192.168.88.1/rest/interface/wireguard/peers',
            $this->buildUrl($client, '/interface/wireguard/peers')
        );
    }

    public function testBuildUrlEncodesQueryValuesButKeepsParameterNames(): void {
        $client = new MikrotikRestClient('192.168.88.1', 'admin', 'pass');

        $this->assertEquals(
            'https://192.168.88.1/rest/interface/wireguard/peers?.proplist=.id%2Cname%2Cdisabled&interface=wg-users',
            $this->buildUrl($client, '/interface/wireguard/peers', [
                '.proplist' => '.id,name,disabled',
                'interface' => 'wg-users',
            ])
        );
    }

    public function testPeerProjectionCoversEveryFieldTheDashboardRenders(): void {
        $fields = (new ReflectionClass(MikrotikRestClient::class))->getConstant('PEER_FIELDS');

        foreach (['.id', 'name', 'interface', 'allowed-address', 'last-handshake',
                  'current-endpoint-address', 'disabled', 'rx', 'tx', 'preshared-key'] as $field) {
            $this->assertTrue(in_array($field, $fields, true), "PEER_FIELDS is missing {$field}");
        }
        $this->assertFalse(in_array('public-key', $fields, true),
            'The dashboard peer list must not request a public key it does not render');
    }

    public function testPeerListReturnsOnlyBooleanPskState(): void {
        $client = new PskAwareRestClient([
            [
                '.id' => '*1',
                'interface' => 'WireGuard-ResNovae',
                'name' => 'Protected',
                'allowed-address' => '10.0.0.2/32',
                'preshared-key' => 'do-not-expose-this-key',
            ],
            [
                '.id' => '*2',
                'interface' => 'WireGuard-ResNovae',
                'name' => 'Legacy',
                'allowed-address' => '10.0.0.3/32',
            ],
        ]);

        $peers = $client->getPeers();

        $this->assertTrue($peers[0]['uses_psk']);
        $this->assertFalse($peers[1]['uses_psk']);
        $this->assertFalse(array_key_exists('preshared-key', $peers[0]));
        $this->assertFalse(array_key_exists('preshared_key', $peers[0]));
        $this->assertFalse(str_contains(json_encode($peers), 'do-not-expose-this-key'));
        $this->assertTrue(str_contains($client->calls[0]['query']['.proplist'], 'preshared-key'));
    }

    public function testAddAndUpdateForwardTheRequiredPskAttribute(): void {
        $client = new PskAwareRestClient();
        $payload = ['interface' => 'wg0', 'public-key' => 'pub', 'preshared-key' => 'psk'];
        $client->addPeer($payload);
        $client->updatePeer('*1', ['public-key' => 'new-pub', 'preshared-key' => 'new-psk']);

        $this->assertEquals($payload, $client->calls[0]['data']);
        $this->assertEquals('new-psk', $client->calls[1]['data']['preshared-key']);
    }

    public function testCreateAndKeyRotationRejectMissingPsk(): void {
        $client = new PskAwareRestClient();

        foreach ([
            fn() => $client->addPeer(['interface' => 'wg0', 'public-key' => 'pub']),
            fn() => $client->updatePeer('*1', ['public-key' => 'new-pub']),
        ] as $operation) {
            $threw = false;
            try {
                $operation();
            } catch (InvalidArgumentException $e) {
                $threw = true;
                $this->assertTrue(str_contains($e->getMessage(), 'preshared-key'));
            }
            $this->assertTrue($threw, 'REST client must reject create/key rotation without a PSK');
        }
        $this->assertEquals([], $client->calls, 'No RouterOS request may be sent without the mandatory PSK');
    }

    public function testPeersAndInterfaceCombinesBothPayloads(): void {
        $client = new class('192.168.88.1', 'admin', 'pass') extends MikrotikRestClient {
            public function getPeers(): array {
                return [['name' => 'Peer1']];
            }
            public function getInterfaceStatus(): array {
                return ['name' => 'wg-users', 'running' => true];
            }
        };

        $snapshot = $client->getPeersAndInterface();

        $this->assertCount(1, $snapshot['peers']);
        $this->assertEquals('wg-users', $snapshot['interface']['name']);
    }

    public function testRequestThrowsOnNetworkError(): void {
        $client = new MikrotikRestClient('192.0.2.1', 'admin', 'pass', false, 1);
        $threw = false;
        try {
            $client->request('GET', '/test');
        } catch (Exception $e) {
            $threw = true;
            $this->assertTrue(str_contains($e->getMessage(), 'Network request failed'),
                "Expected network error, got: " . $e->getMessage());
        }
        if (!$threw) {
            $this->assertTrue(false, "Expected network error exception");
        }
    }
}
