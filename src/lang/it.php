<?php

return [

    // ── HTML <head> ────────────────────────────────────────────
    'site.title'             => 'WireGuard Peer Manager - ResNovae',
    'site.description'       => 'Gestore web per peer WireGuard su MikroTik RouterOS 7.',

    // ── Banners ────────────────────────────────────────────────

    // ── Header ─────────────────────────────────────────────────
    'header.title'           => 'WireGuard Peer Manager',
    'header.subtitle'        => 'Amministrazione WireGuard per MikroTik RouterOS 7',
    'header.router_chr'      => 'Router CHR:',
    'header.api_mode'        => 'Modalità API:',
    'header.api_rest'        => 'REST (porta 443)',
    'header.api_native'      => 'Nativa (porta %s)',
    'header.server_select'   => 'Seleziona server',
    'header.about'           => 'Informazioni',

    // ── About ──────────────────────────────────────────────────
    'about.title'            => 'Informazioni',
    'about.version'          => 'Versione',
    'about.repository'       => 'Repository GitHub',
    'about.readme_unavailable' => 'README non disponibile.',

    // ── Stats ──────────────────────────────────────────────────
    'stats.total_peers'      => 'Total Peers',
    'stats.total_peers_desc' => 'Configurati sull\'interfaccia',
    'stats.subnet'           => 'Subnet WireGuard',
    'stats.subnet_prefix'    => 'IP Server:',
    'stats.endpoint'         => 'Endpoint Pubblico',
    'stats.endpoint_desc'    => 'Indirizzo per la connessione client',
    'stats.active_peers'     => 'Peer Attivi',
    'stats.active_peers_desc'=> 'Handshake effettuato entro %d min',


    // ── Search / Toolbar ───────────────────────────────────────
    'search.placeholder'          => 'Cerca peer per nome o indirizzo IP...',
    'search.hide_offline_title'   => 'Nascondi peer offline',
    'search.add_peer'             => 'Aggiungi Nuovo Peer',

    // ── Table ──────────────────────────────────────────────────
    'table.name'        => 'Nome',
    'table.aria_label'  => 'Elenco peer WireGuard',
    'table.ip'               => 'IP Assegnato',
    'table.handshake'        => 'Handshake',
    'table.endpoint'         => 'Endpoint',
    'table.traffic'          => 'Traffico',
    'table.dnat_port'        => 'DNAT',
    'table.actions'          => 'Azioni',

    // ── Empty state (filled by JS) ─────────────────────────────

    // ── Add Peer Modal ─────────────────────────────────────────
    'modal.add.title'            => 'Aggiungi Nuovo Peer WireGuard',
    'modal.add.description'      => 'Verranno generate automaticamente le chiavi client e una chiave precondivisa (PSK) obbligatoria; sarà assegnato il primo indirizzo IP libero disponibile nella subnet.',
    'modal.add.label_name'       => 'Nome Peer / Cliente',
    'modal.add.placeholder_name' => 'es. Enrico-Casa',
    'modal.add.success_title'    => 'Peer Creato con Successo',
    'modal.add.success_desc'     => 'Salva i dettagli o scarica subito il file di configurazione. Per ragioni di sicurezza, la chiave privata e la PSK non saranno più disponibili dopo aver chiuso questa finestra.',
    'modal.add.label_ip'         => 'Indirizzo IP Assegnato',
    'modal.add.tab_conf'         => 'Configurazione (.conf)',
    'modal.add.tab_script'       => 'Script RouterOS (.rsc)',
    'modal.add.tab_qrcode'       => 'QR Code',
    'modal.add.copy_title'       => 'Copia codice',
    'modal.close'                => 'Chiudi',
    'modal.add.download_conf'    => 'Scarica file .conf',
    'modal.add.download_script'  => 'Scarica script .rsc',
    'modal.add.cancel'           => 'Annulla',
    'modal.add.submit'           => 'Crea Peer',

    // ── Edit Peer Modal ────────────────────────────────────────
    'modal.edit.title'       => 'Modifica Nome Peer',
    'modal.edit.label_name'  => 'Nome Peer / Commento',
    'modal.edit.cancel'      => 'Annulla',
    'modal.edit.submit'      => 'Salva Modifiche',

    // ── Delete Peer Modal ──────────────────────────────────────
    'modal.delete.title'       => 'Elimina Peer WireGuard',
    'modal.delete.confirm'     => 'Sei sicuro di voler eliminare il peer <strong>%s</strong>?',
    'modal.delete.description' => 'Questa azione è irreversibile e rimuoverà la configurazione di accesso al server per il client.',
    'modal.delete.cancel'      => 'Annulla',
    'modal.delete.submit'      => 'Elimina Ora',

    'modal.confirm.title'  => 'Conferma',
    'modal.confirm.cancel' => 'Annulla',
    'modal.confirm.submit' => 'Continua',

    // ── Export Modal ───────────────────────────────────────────
    'modal.export.title'           => 'Esporta Configurazione Client',
    'modal.export.label_ip'        => 'Indirizzo IP',
    'modal.export.label_port'      => 'Porta Winbox (DNAT)',
    'modal.export.regenerate_btn'  => 'Rigenera Chiave & Scarica Config',
    'modal.export.regenerate_desc' => 'Genera una nuova chiave privata e una nuova PSK, aggiorna il peer sul CHR e scarica la configurazione sostitutiva completa.',
    'modal.export.tab_conf'        => 'Configurazione (.conf)',
    'modal.export.tab_script'      => 'Script RouterOS (.rsc)',
    'modal.export.tab_qrcode'      => 'QR Code',
    'modal.export.download_conf'   => 'Scarica file .conf',
    'modal.export.download_script' => 'Scarica script .rsc',
    'modal.export.close'           => 'Chiudi',
    'modal.qrcode.description'     => 'Scansiona questo codice con l\'app WireGuard mobile.',

    // ── Export VPN IPs Modal ───────────────────────────────────
    'modal.export_vpn.title'         => 'Esporta IP VPN',
    'modal.export_vpn.description'   => 'Esporta gli indirizzi IP dei peer WireGuard (e opzionalmente degli utenti SSTP) in un file di testo.',
    'modal.export_vpn.include_sstp'  => 'Includi IP segreti SSTP',
    'modal.export_vpn.include_pptp'  => 'Includi IP segreti PPTP',
    'modal.export_vpn.download'      => 'Scarica',
    'modal.export_vpn.cancel'        => 'Annulla',
    'modal.export_vpn.success_title' => 'Esportazione completata',
    'modal.export_vpn.stats_wg'      => 'IP WireGuard:',
    'modal.export_vpn.stats_sstp' => 'SSTP:',
    'modal.export_vpn.stats_pptp' => 'PPTP:',

    // ── Toast ──────────────────────────────────────────────────
    'toast.default'          => 'Operazione completata con successo!',

    // ── Auth ───────────────────────────────────────────────────
    'auth.login_title'       => 'Accesso',
    'auth.password_label'    => 'Password',
    'auth.login_btn'         => 'Accedi',
    'auth.invalid_password'  => 'Password non valida.',
    'auth.logout_btn'        => 'Esci',
    'auth.setup_title'       => 'Imposta Password Admin',
    'auth.setup_desc'        => 'Scegli una password per proteggere la dashboard.',
    'auth.setup_info'        => 'Nessuna password impostata. Creane una ora.',
    'auth.setup_new_password' => 'Nuova Password',
    'auth.setup_confirm'     => 'Conferma Password',
    'auth.setup_btn'         => 'Imposta Password',
    'auth.too_many_attempts' => 'Troppi tentativi di accesso. Riprova tra 5 minuti.',
    'auth.setup_csrf_error'  => 'Token di sicurezza non valido. Riprova.',
    'auth.setup_minlength'   => 'La password deve essere di almeno 8 caratteri.',
    'auth.setup_mismatch'    => 'Le password non coincidono.',
    'auth.user_menu'         => 'Menu utente',

    // ── API error messages ─────────────────────────────────────
    'api.action_required'    => 'Azione non specificata.',
    'api.name_required'      => 'Il nome del peer non può essere vuoto.',
    'api.id_required'        => 'ID obbligatorio.',
    'api.id_name_required'   => 'ID e nome sono obbligatori.',
    'api.unknown_action'     => 'Azione sconosciuta: %s',
    'api.duplicate_name'     => 'Un peer con nome "%s" esiste già.',

    // ── JavaScript UI strings ──────────────────────────────────
    'js.col_name'             => 'Nome & Commento',
    'js.col_ip'               => 'IP Assegnato',
    'js.col_handshake'        => 'Handshake',
    'js.col_endpoint'         => 'Endpoint',
    'js.col_traffic'          => 'Traffico',
    'js.col_dnat_port'        => 'Porta DNAT',
    'js.col_actions'          => 'Azioni',
    'js.export_vpn_download'    => 'Scarica',
    'js.exporting'              => 'Esportazione...',
    'js.export_error'           => 'Errore esportazione: %s',
    'js.export_warn_sstp'       => 'Segreti non disponibili (modalità API nativa)',
    'js.disabled_badge'       => 'Disattivo',
    'js.peer_uses_psk'        => 'Peer protetto con chiave precondivisa (PSK)',
    'js.toggle_disable_title' => 'Disattiva peer',
    'js.toggle_enable_title'  => 'Attiva peer',
    'js.toggle_disable_confirm' => 'Disattivando questo peer la VPN verrà immediatamente interrotta per questo cliente. Continuare?',
    'js.peer_disabled'        => 'Peer disattivato con successo!',
    'js.peer_enabled'         => 'Peer attivato con successo!',
    'js.toggle_error'         => 'Errore durante l\'attivazione/disattivazione: %s',
    'js.interface_disabled'   => 'Interfaccia disabilitata',
    'js.interface_listen_port' => 'Porta in ascolto',

    'js.regenerate_btn'       => 'Rigenera Chiave & Scarica Config',
    'js.regenerate_error'     => 'Errore: %s',
    'js.dnat_copied'          => 'Porta Winbox (DNAT): %d copiata!',
    'js.code_copy_failed'     => 'Impossibile copiare il codice automaticamente.',
    'js.hide_offline'         => 'Nascondi offline',
    'js.show_all'             => 'Mostra tutti',
    'js.load_error'           => 'Errore nel caricamento dei dati: %s',
    'js.api_error'            => 'Impossibile caricare i peer dal router MikroTik: %s',
    'js.connection_error'     => 'Errore di connessione al server backend.',
    'js.endpoint_na'          => 'Non Connesso',
    'js.unnamed'              => 'Senza Nome',
    'js.copy_port_title'      => 'Copia Porta Winbox (DNAT)',
    'js.download_title'       => 'Scarica configurazione client',
    'js.edit_title'           => 'Modifica Nome',
    'js.delete_title'         => 'Elimina peer',
    'js.creating'             => 'Creazione...',
    'js.saving'               => 'Salvataggio...',
    'js.peer_created'         => 'Peer WireGuard aggiunto con successo!',
    'js.create_error'         => 'Errore durante la creazione: %s',
    'js.file_downloaded'      => 'File %s scaricato!',
    'js.peer_updated'         => 'Nome peer aggiornato con successo!',
    'js.update_error'         => 'Errore durante la modifica: %s',
    'js.peer_deleted'         => 'Peer WireGuard rimosso con successo!',
    'js.delete_error'         => 'Errore durante la cancellazione: %s',
    'js.regenerate_confirm'   => 'ATTENZIONE: La rigenerazione sostituisce la chiave del peer e la PSK. La vecchia configurazione client smetterà immediatamente di funzionare: sostituiscila con quella nuova per ripristinare la VPN. Procedere?',
    'js.regenerating'         => 'Rigenerazione...',
    'js.key_regenerated'      => 'Chiave rigenerata con successo!',
    'js.qrcode_title'         => 'QR code della configurazione client WireGuard',
    'js.qrcode_alt'           => 'QR code contenente la configurazione client WireGuard',
    'js.qrcode_error'         => 'Impossibile generare il QR code.',
    'js.modal_load_error'     => 'Impossibile aprire la finestra. Riprova.',
    'js.config_updated'       => 'Configurazione Aggiornata',
    'js.pagination_info'      => 'Pagina %d di %d (%d totali)',
    'js.empty_title'          => 'Nessun peer trovato',
    'js.empty_description'    => 'Non è presente alcun client configurato su questa interfaccia WireGuard.',
    'js.empty_no_results_title' => 'Nessun risultato',
    'js.empty_no_results_desc'  => 'Nessun peer corrisponde alla ricerca o al filtro corrente.',

    'js.copy_failed'          => 'Impossibile copiare.',
    'js.name_copied'          => 'Nome copiato negli appunti!',
    'js.ip_copied'            => 'IP copiato negli appunti!',
    'js.copy_name_title'      => 'Copia Nome',
    'js.copy_ip_title'        => 'Copia IP',
    'js.code_copied'          => 'Codice copiato negli appunti!',
    'js.code_auto_copied'     => 'Configurazione copiata negli appunti!',
];
