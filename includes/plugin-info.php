<?php
/**
 * Testi della finestra "Visualizza dettagli" (pagina Plugin e Aggiornamenti), in italiano e in inglese.
 * Si sceglie la lingua dell'utente: italiano se il suo pannello è in italiano, altrimenti inglese.
 *
 * @package Starter_Security
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'it' => array(
		'description'  => '<p><strong>Orub Security</strong> aggiunge le protezioni di base che ogni sito WordPress dovrebbe avere. Ogni protezione si accende e si spegne da <em>Impostazioni → Orub Security</em>. Disattivando il plugin, tutto torna com\'era.</p>
<h3>Cosa protegge</h3>
<ul>
<li><strong>Header di sicurezza:</strong> impediscono che il sito venga caricato dentro altri siti e che il browser interpreti male i file. HSTS facoltativo.</li>
<li><strong>Content Security Policy in solo segnalazione:</strong> non blocca nulla, ma raccoglie le segnalazioni nella pagina delle impostazioni.</li>
<li><strong>Accesso:</strong> messaggio d\'errore generico e blocco dell\'indirizzo IP dopo 5 tentativi sbagliati in 15 minuti (login di WordPress e di WooCommerce).</li>
<li><strong>Utenti nascosti:</strong> i nomi utente non si leggono da <code>/?author=</code>, dalle API e dalla sitemap.</li>
<li><strong>XML-RPC spento</strong> e versione di WordPress nascosta nel codice della pagina.</li>
<li><strong>Editor dei file rimosso</strong> dal pannello; gli aggiornamenti continuano a funzionare.</li>
<li><strong>Niente PHP nella cartella dei caricamenti</strong> (Apache e LiteSpeed).</li>
<li><strong>Limiti alle richieste:</strong> ricerca, lista dei desideri e invio dei moduli di contatto, per fermare gli abusi.</li>
</ul>
<h3>Il progetto</h3>
<p>Fa parte di <strong>Orub Starter</strong>, il sistema per costruire siti WordPress ideato e sviluppato da <a href="https://buranidenis.com">Denis Burani</a>: Orub Starter Theme, Orub Child Theme e i plugin Orub Blocks, Orub Live, Orub Security e Orub Lingue.</p>',
		'installation' => '<ol>
<li>Con Orub Starter Theme attivo, vai in <em>Aspetto → Installa plugin</em> e installa <strong>Orub Security</strong>.</li>
<li>In alternativa scarica <code>starter-security.zip</code> dall\'ultima release su GitHub e caricalo da <em>Plugin → Aggiungi nuovo → Carica plugin</em>.</li>
<li>Attiva il plugin e controlla le protezioni in <em>Impostazioni → Orub Security</em>.</li>
</ol>
<p><strong>Requisiti:</strong> WordPress 6.4 e PHP 7.4 o successivi. Funziona anche con altri temi.</p>
<p><strong>Aggiornamenti:</strong> arrivano da GitHub come per un plugin normale, con la notifica in <em>Bacheca → Aggiornamenti</em>.</p>',
		'faq'          => '<h4>Il sito è dietro Cloudflare: devo fare qualcosa?</h4>
<p>Sì: nelle impostazioni scegli da dove leggere l\'indirizzo IP, altrimenti i limiti contano tutti i visitatori come uno solo.</p>
<h4>Sono rimasto bloccato fuori dal login.</h4>
<p>Il blocco dura 15 minuti. Puoi entrare da un\'altra rete (per esempio dal telefono) oppure aspettare.</p>
<h4>La CSP può rompere il sito?</h4>
<p>No: è in solo segnalazione, quindi non blocca nulla.</p>
<h4>Sostituisce un plugin di sicurezza completo?</h4>
<p>No. Copre le protezioni di base senza appesantire il sito; firewall e scansioni restano compito dell\'hosting o di altri strumenti.</p>',
		'changelog'    => '<h4>0.2.7</h4><ul><li>Impostazioni in inglese quando WordPress non è in italiano.</li></ul><h4>0.2.6</h4><ul><li>Indirizzo di accesso personalizzato: wp-login.php e wp-admin diventano "pagina non trovata".</li></ul><h4>0.2.5</h4><ul><li>Dietro un proxy, il blocco dei tentativi di accesso non si aggira più falsificando l\'indirizzo IP; per IPv6 conta la rete.</li><li>Limite alle API valido anche per gli indirizzi scritti in maiuscolo.</li><li>Nomi utente tolti anche dalla sitemap e dai dati di incorporamento delle pagine.</li></ul>
<h4>0.2.4</h4><ul><li>Finestra dei dettagli completa, in italiano e in inglese: descrizione, installazione, domande frequenti e novità.</li></ul>
<h4>0.2.3</h4><ul><li>Nuovo nome Orub Security, con icona e banner.</li></ul>
<h4>0.2.2</h4><ul><li>"Verifica di nuovo" trova subito la versione nuova.</li></ul>
<h4>0.2.1</h4><ul><li>Gli aggiornamenti arrivano anche ai siti online installati con git.</li></ul>
<h4>0.2.0</h4><ul><li>Aggiornamenti da GitHub.</li></ul>
<h4>0.1.0</h4><ul><li>Prima versione.</li></ul>',
	),
	'en' => array(
		'description'  => '<p><strong>Orub Security</strong> adds the basic protections every WordPress site should have. Each protection is switched on and off in <em>Settings → Orub Security</em>. Deactivating the plugin puts everything back as it was.</p>
<h3>What it protects</h3>
<ul>
<li><strong>Security headers:</strong> they stop the site from being loaded inside other sites and the browser from misreading files. Optional HSTS.</li>
<li><strong>Report-only Content Security Policy:</strong> it blocks nothing, but collects reports in the settings page.</li>
<li><strong>Login:</strong> generic error message and IP block after 5 failed attempts in 15 minutes (WordPress and WooCommerce login).</li>
<li><strong>Hidden users:</strong> usernames cannot be read from <code>/?author=</code>, the APIs or the sitemap.</li>
<li><strong>XML-RPC off</strong> and WordPress version hidden in the page source.</li>
<li><strong>File editor removed</strong> from the admin; updates keep working.</li>
<li><strong>No PHP in the uploads folder</strong> (Apache and LiteSpeed).</li>
<li><strong>Request limits:</strong> search, wishlist and contact form submissions, to stop abuse.</li>
</ul>
<h3>The project</h3>
<p>Part of <strong>Orub Starter</strong>, the system for building WordPress sites designed and developed by <a href="https://buranidenis.com">Denis Burani</a>: Orub Starter Theme, Orub Child Theme and the Orub Blocks, Orub Live, Orub Security and Orub Lingue plugins.</p>',
		'installation' => '<ol>
<li>With Orub Starter Theme active, go to <em>Appearance → Install Plugins</em> and install <strong>Orub Security</strong>.</li>
<li>Or download <code>starter-security.zip</code> from the latest release on GitHub and upload it in <em>Plugins → Add New → Upload Plugin</em>.</li>
<li>Activate the plugin and check the protections in <em>Settings → Orub Security</em>.</li>
</ol>
<p><strong>Requires:</strong> WordPress 6.4 and PHP 7.4 or later. It works with other themes too.</p>
<p><strong>Updates:</strong> they come from GitHub like for a normal plugin, with the notice in <em>Dashboard → Updates</em>.</p>',
		'faq'          => '<h4>The site is behind Cloudflare: do I need to do anything?</h4>
<p>Yes: in the settings choose where to read the IP address from, otherwise the limits count all visitors as one.</p>
<h4>I got locked out of the login.</h4>
<p>The block lasts 15 minutes. You can log in from another network (for example your phone) or wait.</p>
<h4>Can the CSP break the site?</h4>
<p>No: it is report-only, so it blocks nothing.</p>
<h4>Does it replace a full security plugin?</h4>
<p>No. It covers the basic protections without weighing the site down; firewall and scans are left to the hosting or to other tools.</p>',
		'changelog'    => '<h4>0.2.7</h4><ul><li>Settings in English when WordPress is not in Italian.</li></ul><h4>0.2.6</h4><ul><li>Custom login address: wp-login.php and wp-admin become "page not found".</li></ul><h4>0.2.5</h4><ul><li>Behind a proxy, the login block can no longer be bypassed by forging the IP address; for IPv6 the network counts.</li><li>The API limit also applies to addresses written in capitals.</li><li>Usernames also removed from the sitemap and from the page embed data.</li></ul>
<h4>0.2.4</h4><ul><li>Complete details window, in Italian and English: description, installation, FAQ and changes.</li></ul>
<h4>0.2.3</h4><ul><li>New name Orub Security, with icon and banner.</li></ul>
<h4>0.2.2</h4><ul><li>"Check again" finds the new version right away.</li></ul>
<h4>0.2.1</h4><ul><li>Updates also reach live sites installed with git.</li></ul>
<h4>0.2.0</h4><ul><li>Updates from GitHub.</li></ul>
<h4>0.1.0</h4><ul><li>First version.</li></ul>',
	),
);
