<?php
/**
 *
 * Footer Manager extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Vinny <https://github.com/vinny>
 * @license GNU General Public License, version 2 (GPL-2.0)
 * @German translation by raspifun.de for FM version 1.0.2 (12/2026)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_VINNY_FOOTERMANAGER'				=> 'Footer Manager',
	'ACP_VINNY_FOOTERMANAGER_SETTINGS'		=> 'Einstellungen',
	'ACP_VINNY_FOOTERMANAGER_BLOCKS'		=> 'Spalten und Blöcke verwalten',
	'ACP_VINNY_FOOTERMANAGER_EXPLAIN'		=> 'Footer des Boards mithilfe von Spaltenlayouts und benutzerdefinierten Inhaltsblöcken konfigurieren.',

	'FOOTERMANAGER_SUPPORT_STAR'			=> 'Wenn diese Erweiterung gefällt, bitte einen Stern auf <a href="https://github.com/vinny/phpbb-footermanager" target="_blank" rel="noopener"><i class="icon fa fa-github fa-fw" aria-hidden="true"></i>GitHub</a> geben.',
	'FOOTERMANAGER_SUPPORT_DONATE'			=> 'Die Entwicklung kann zudem mit einer freiwilligen <a href="https://ko-fi.com/vinny1" target="_blank" rel="noopener"><i class="icon fa fa-heart fa-fw" aria-hidden="true"></i>Spende</a> unterstützt werden.',

	// Logs
	'LOG_VINNY_FOOTERMANAGER_SETTINGS'		=> '<strong>Footer Manager Einstellungen aktualisiert</strong>',
	'LOG_VINNY_FOOTERMANAGER_BLOCK_ADDED'	=> '<strong>Footerblock hinzugefügt</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_BLOCK_EDITED'	=> '<strong>Footerblock aktualisiert</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_BLOCK_DELETED'	=> '<strong>Footerblock gelöscht</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_COL_ADDED'		=> '<strong>Footerspalte hinzugefügt</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_COL_EDITED'	=> '<strong>Footerspalte aktualisiert</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_COL_DELETED'	=> '<strong>Footerspalte gelöscht</strong><br />» %s',
]);
