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
	// General / Titles
	'FOOTER_BLOCKS_EXPLAIN'					=> 'Spalten und Blöcke anordnen, um den Footer zu erstellen. Blöcke per Drag-and-Drop zwischen den Spalten verschieben, um sie neu anzuordnen.',

	// Settings Mode
	'FOOTER_ENABLE'							=> 'Footer Manager aktivieren',
	'FOOTER_ENABLE_EXPLAIN'					=> 'Aktivieren oder Deaktivieren des benutzerdefinierten Footers für den gesamten Bereich.',

	// Columns Management
	'FOOTER_COLUMNS'						=> 'Footer Spalten',
	'FOOTER_ADD_COLUMN'						=> 'Spalte hinzufügen',
	'FOOTER_EDIT_COLUMN'					=> 'Spalte bearbeiten',
	'FOOTER_DELETE_COLUMN'					=> 'Spalte löschen',
	'FOOTER_CONFIRM_DELETE_COLUMN'			=> 'Spalte wirklich löschen? Alle darin enthaltenen Blöcke werden ebenfalls gelöscht.',
	'FOOTER_COLUMN_TITLE'					=> 'Spaltentitel',
	'FOOTER_COLUMN_TITLE_EXPLAIN'			=> 'Über der Spalte angezeigter Titel.',
	'FOOTER_COLUMN_WIDTH'					=> 'Spaltenbreite',
	'FOOTER_COLUMN_WIDTH_EXPLAIN'			=> 'Spaltenbreite so festlegen, dass die Spalten gemeinsam bis zu 100% einer Zeile einnehmen. Auto wählen, um den verbleibenden Platz auszufüllen (oder eine vollständige Zeile, falls diese bereits durch feste Breiten zu 100% belegt ist).',
	'FOOTER_WIDTH_AUTO'						=> 'Auto (gleiche Aufteilung)',
	'FOOTER_WIDTH_1_4'						=> '1/4 (25%)',
	'FOOTER_WIDTH_1_3'						=> '1/3 (33%)',
	'FOOTER_WIDTH_1_2'						=> '1/2 (50%)',
	'FOOTER_WIDTH_2_3'						=> '2/3 (66%)',
	'FOOTER_WIDTH_3_4'						=> '3/4 (75%)',
	'FOOTER_COLUMN_ENABLED'					=> 'Aktiviert',
	'FOOTER_COLUMN_EMPTY'					=> 'Diese Spalte enthält noch keine Blöcke. Blöcke hierher ziehen oder „Block hinzufügen“ auswählen.',
	'FOOTER_COLUMN_SAVED'					=> 'Spalte gespeichert.',
	'FOOTER_COLUMN_DELETED'					=> 'Spalte gelöscht.',
	'FOOTER_MAX_COLUMNS_REACHED'			=> 'Es können maximal 8 Spalten erstellt werden.',
	'COLUMN_NAME_TOO_LONG'					=> 'Der Spaltentitel darf nicht länger als 255 Zeichen sein.',

	// Blocks Management
	'FOOTER_BLOCKS'							=> 'Blöcke',
	'FOOTER_ADD_BLOCK'						=> 'Block hinzufügen',
	'FOOTER_EDIT_BLOCK'						=> 'Block bearbeiten',
	'FOOTER_DELETE_BLOCK'					=> 'Block löschen',
	'FOOTER_CONFIRM_DELETE_BLOCK'			=> 'Block wirklich löschen?',
	'FOOTER_BLOCK_NAME'						=> 'Blocktitel',
	'FOOTER_BLOCK_COLUMN'					=> 'Spalte',
	'FOOTER_BLOCK_ENABLED'					=> 'Aktiviert',
	'FOOTER_HIDE_FOR_GROUPS'				=> 'Für Benutzergruppen ausblenden',
	'FOOTER_HIDE_FOR_GROUPS_EXPLAIN'		=> 'Gruppen auswählen, die diesen Block nicht sehen sollen.',
	'BLOCK_CONTENT'							=> 'Inhalt',
	'BLOCK_CONTENT_EXPLAIN'					=> 'Inhalt für diesen Block eingeben. Standard-BBCode, Smileys und Links werden unterstützt, sofern die BBCode-Verarbeitung aktiviert ist. Ist sie deaktiviert, wird reiner HTML-Code direkt ausgegeben, daher nur Code aus vertrauenswürdigen Quellen eingeben.',
	'PARSE_BBCODE'							=> 'BBCode parsen',
	'FOOTER_BLOCK_SAVED'					=> 'Block gespeichert.',
	'FOOTER_BLOCK_DELETED'					=> 'Block gelöscht.',
	'FOOTER_BLOCK_EMPTY'					=> 'Keine Blöcke gefunden. Einen Block hinzufügen, um zu beginnen.',
	'FOOTER_LIVE_PREVIEW'					=> 'Footer-Vorschau',
	'FOOTER_PREVIEW_EXPLAIN'				=> 'Eine Vorschau ansehen, um zu prüfen, wie dieser Block innerhalb seines Spaltenlayouts dargestellt wird.',
	'FOOTER_DRAG_DROP_HINT'					=> 'Blöcke verschieben, um sie innerhalb von Spalten oder zwischen Spalten neu anzuordnen.',
	'FOOTER_DRAG_DROP_COL_HINT'				=> 'Spalten per Drag-and-Drop neu anordnen.',

	// Block Validation
	'BLOCK_NAME_EMPTY'						=> 'Ein Blocktitel muss angegeben werden.',
	'BLOCK_NAME_TOO_LONG'					=> 'Der Blocktitel darf nicht länger als 255 Zeichen sein.',
	'BLOCK_CONTENT_EMPTY'					=> 'Blockinhalte müssen eingegeben werden.',

	// HTML Security and Analysis
	'BLOCK_TRUSTED_HTML_WARNING'			=> 'Hier eingegebenes HTML wird direkt im Footer ausgegeben. Nur Code aus vertrauenswürdigen Quellen verwenden.',
	'BLOCK_ANALYSE_HTML'					=> 'HTML analysieren',
	'BLOCK_ANALYSIS'						=> 'HTML-Analyse',
	'BLOCK_PREVIEW'							=> 'Vorschau',
	'BLOCK_ANALYSIS_NO_ISSUES'				=> 'Es wurden keine gängigen HTML-Probleme festgestellt.',
	'BLOCK_ANALYSIS_ALERT_USAGE'			=> 'Das HTML enthält einen alert()-Aufruf. Dieser wird üblicherweise zum Debuggen verwendet und sollte entfernt werden.',
	'BLOCK_ANALYSIS_LOCATION_CHANGE'		=> 'Das HTML ändert location.href, was dazu führen kann, dass Besucher weitergeleitet werden. Sicherstellen, dass dieser Code vertrauenswürdig ist.',
	'BLOCK_ANALYSIS_SCRIPT_WITHOUT_ASYNC'	=> 'Das HTML lädt ein externes Skript ohne async-Attribut. Erwägen, async hinzuzufügen, um eine Blockierung des Seitenladevorgangs zu verhindern.',
	'BLOCK_ANALYSIS_UNTRUSTED_CONNECTION'	=> 'Das Forum verwendet HTTPS, doch dieses HTML lädt Ressourcen über unsicheres HTTP. HTTPS-URLs verwenden, um Warnungen wegen Mixed Content zu vermeiden.',
	'BLOCK_ANALYSIS_EXTERNAL_RESOURCE'		=> 'Das HTML lädt externe Ressourcen. Sicherstellen, dass die externe Quelle vertrauenswürdig ist.',
	'BLOCK_ANALYSIS_IFRAME'					=> 'Das HTML enthält ein iFrame. Sicherstellen, dass die eingebetteten Inhalte aus einer vertrauenswürdigen Quelle stammen.',
	'BLOCK_ANALYSIS_FORM'					=> 'Das HTML enthält ein Formular. Sicherstellen, dass Daten nur an ein vertrauenswürdiges Ziel übermittelt werden.',
	'BLOCK_ANALYSIS_INLINE_EVENT'			=> 'Das HTML enthält Inline-JavaScript-Ereignisse (wie etwa onclick oder onload). Sicherstellen, dass dieser Code vertrauenswürdig ist.',
	'BLOCK_ANALYSIS_JAVASCRIPT_URI'			=> 'Das HTML enthält einen javascript:-Link. Sicherstellen, dass dieser Code vertrauenswürdig ist, bevor er gespeichert wird.',
]);
