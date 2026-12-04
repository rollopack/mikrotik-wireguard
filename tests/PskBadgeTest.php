<?php

require_once __DIR__ . '/run_tests.php';

class PskBadgeTest extends TestCase {
    public function testPskBadgeIsConditionalAndAccessible(): void {
        $script = file_get_contents(__DIR__ . '/../assets/js/app.js');
        $start = strpos($script, 'function renderPeers(');
        $end = strpos($script, "\n}", $start);
        $renderPeers = substr($script, $start, $end - $start);

        $this->assertTrue(str_contains($renderPeers, 'peer.uses_psk === true'));
        $this->assertTrue(str_contains($renderPeers, "t('js.peer_uses_psk')"));
        $this->assertTrue(str_contains($renderPeers, 'aria-label="${pskBadgeLabel}"'));
        $this->assertTrue(str_contains($renderPeers, 'aria-hidden="true"'));
        $handshake = strpos($renderPeers, '<div class="handshake-cell">');
        $indicator = strpos($renderPeers, '${handshakeIndicator}', $handshake);
        $handshakeValue = strpos($renderPeers, 'class="handshake-value"', $handshake);
        $this->assertTrue($handshake !== false && $indicator !== false && $indicator > $handshake,
            'Status indicator must be rendered in the handshake column');
        $this->assertTrue($handshakeValue !== false && $indicator < $handshakeValue,
            'Status indicator must precede the handshake value');
        $this->assertTrue(str_contains($renderPeers, 'class="handshake-psk-indicator ${isActive ? \'active\' : \'inactive\'}"'),
            'Peers with PSK must show a shield with active/inactive state');
        $this->assertTrue(str_contains($renderPeers, 'class="handshake-pulse ${isActive ? \'active\' : \'\'}"'),
            'Peers without PSK must retain the existing handshake dot');
    }

    public function testQrCodeUsesTheCompleteConfExport(): void {
        $script = file_get_contents(__DIR__ . '/../assets/js/app.js');

        $this->assertTrue(str_contains($script, "renderQrCode('addQrCode', peer.config)"));
        $this->assertTrue(str_contains($script, "renderQrCode('exportQrCode', confContent)"));
    }

    public function testPskLabelAndReplacementWarningAreTranslated(): void {
        $en = require __DIR__ . '/../src/lang/en.php';
        $it = require __DIR__ . '/../src/lang/it.php';

        foreach (['en' => $en, 'it' => $it] as $locale => $translations) {
            $this->assertTrue(isset($translations['js.peer_uses_psk']), "$locale is missing the PSK badge label");
            $this->assertTrue(isset($translations['js.regenerate_confirm']), "$locale is missing the regeneration warning");
        }
        $this->assertTrue(
            stripos($en['js.regenerate_confirm'], 'old configuration') !== false
                || stripos($en['js.regenerate_confirm'], 'previous configuration') !== false,
            'English warning must explain that the old client configuration stops working'
        );
        $this->assertTrue(
            stripos($it['js.regenerate_confirm'], 'vecchia configurazione') !== false
                || stripos($it['js.regenerate_confirm'], 'configurazione precedente') !== false,
            'Italian warning must explain that the old client configuration stops working'
        );
    }
}
