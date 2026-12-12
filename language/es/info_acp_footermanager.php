<?php
/**
 *
 * Footer Manager extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Vinny <https://github.com/vinny>
 * @license GNU General Public License, version 2 (GPL-2.0)
 * @Spanish translation by andares (https://www.phpbb-es.com) (1.0.1) (12.2026)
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
	'ACP_VINNY_FOOTERMANAGER'				=> 'Gestor del pie de página',
	'ACP_VINNY_FOOTERMANAGER_SETTINGS'		=> 'Configuración',
	'ACP_VINNY_FOOTERMANAGER_BLOCKS'		=> 'Administrar columnas y bloques',
	'ACP_VINNY_FOOTERMANAGER_EXPLAIN'		=> 'Configure el pie de página de su foro con columnas y bloques de contenido personalizados.',

	'FOOTERMANAGER_SUPPORT_STAR'			=> 'Si le gusta esta extensión, dele una estrella en <a href="https://github.com/vinny/phpbb-footermanager" target="_blank" rel="noopener"><i class="icon fa fa-github fa-fw" aria-hidden="true"></i>GitHub</a>.',
	'FOOTERMANAGER_SUPPORT_DONATE'			=> 'También puede apoyar su desarrollo con una <a href="https://ko-fi.com/vinny1" target="_blank" rel="noopener"><i class="icon fa fa-heart fa-fw" aria-hidden="true"></i>donación</a> voluntaria.',

	// Logs
	'LOG_VINNY_FOOTERMANAGER_SETTINGS'		=> '<strong>Se ha actualizado la configuración del gestor del pie de página</strong>',
	'LOG_VINNY_FOOTERMANAGER_BLOCK_ADDED'	=> '<strong>Se ha añadido un bloque al pie de página</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_BLOCK_EDITED'	=> '<strong>Se ha actualizado un bloque del pie de página</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_BLOCK_DELETED'	=> '<strong>Se ha eliminado un bloque del pie de página</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_COL_ADDED'		=> '<strong>Se ha añadido una columna al pie de página</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_COL_EDITED'	=> '<strong>Se ha actualizado una columna del pie de página</strong><br />» %s',
	'LOG_VINNY_FOOTERMANAGER_COL_DELETED'	=> '<strong>Se ha eliminado una columna del pie de página</strong><br />» %s',
]);
