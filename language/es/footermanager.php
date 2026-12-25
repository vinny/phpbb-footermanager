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
	// General / Titles
	'FOOTER_BLOCKS_EXPLAIN'					=> 'Organice las columnas y los bloques para crear su pie de página. Arrastre y suelte los bloques entre columnas para reorganizarlos.',

	// Settings Mode
	'FOOTER_ENABLE'							=> 'Activar el gestor del pie de página',
	'FOOTER_ENABLE_EXPLAIN'					=> 'Active o desactive el pie de página personalizado en todo el foro.',

	// Columns Management
	'FOOTER_COLUMNS'						=> 'Columnas del pie de página',
	'FOOTER_ADD_COLUMN'						=> 'Añadir columna',
	'FOOTER_EDIT_COLUMN'					=> 'Editar columna',
	'FOOTER_DELETE_COLUMN'					=> 'Eliminar columna',
	'FOOTER_CONFIRM_DELETE_COLUMN'			=> '¿Desea eliminar esta columna? También se eliminarán todos los bloques que contiene.',
	'FOOTER_COLUMN_TITLE'					=> 'Título de la columna',
	'FOOTER_COLUMN_TITLE_EXPLAIN'			=> 'Título que se muestra encima de la columna.',
	'FOOTER_COLUMN_WIDTH'					=> 'Anchura de la columna',
	'FOOTER_COLUMN_WIDTH_EXPLAIN'			=> 'Indique la anchura de la columna para compartir una fila hasta el 100 %. Seleccione «Automática» para ocupar el espacio restante (o toda la fila si las anchuras fijas ya suman el 100 %).',
	'FOOTER_WIDTH_AUTO'						=> 'Automática (reparto equitativo)',
	'FOOTER_WIDTH_1_4'						=> '1/4 (25%)',
	'FOOTER_WIDTH_1_3'						=> '1/3 (33%)',
	'FOOTER_WIDTH_1_2'						=> '1/2 (50%)',
	'FOOTER_WIDTH_2_3'						=> '2/3 (66%)',
	'FOOTER_WIDTH_3_4'						=> '3/4 (75%)',
	'FOOTER_COLUMN_ENABLED'					=> 'Activada',
	'FOOTER_COLUMN_EMPTY'					=> 'Esta columna aún está vacía. Arrastre bloques aquí o seleccione «Añadir bloque».',
	'FOOTER_COLUMN_SAVED'					=> 'Se ha guardado la columna.',
	'FOOTER_COLUMN_DELETED'					=> 'Se ha eliminado la columna.',
	'FOOTER_MAX_COLUMNS_REACHED'			=> 'Puede crear un máximo de 8 columnas.',
	'COLUMN_NAME_TOO_LONG'					=> 'El título de la columna no puede superar los 255 caracteres.',

	// Blocks Management
	'FOOTER_BLOCKS'							=> 'Bloques',
	'FOOTER_ADD_BLOCK'						=> 'Añadir bloque',
	'FOOTER_EDIT_BLOCK'						=> 'Editar bloque',
	'FOOTER_DELETE_BLOCK'					=> 'Eliminar bloque',
	'FOOTER_CONFIRM_DELETE_BLOCK'			=> '¿Desea eliminar este bloque?',
	'FOOTER_BLOCK_NAME'						=> 'Título del bloque',
	'FOOTER_BLOCK_COLUMN'					=> 'Columna',
	'FOOTER_BLOCK_ENABLED'					=> 'Activado',
	'FOOTER_HIDE_FOR_GROUPS'				=> 'Ocultar a grupos de usuarios',
	'FOOTER_HIDE_FOR_GROUPS_EXPLAIN'		=> 'Seleccione los grupos que no deben ver este bloque.',
	'BLOCK_CONTENT'							=> 'Contenido',
	'BLOCK_CONTENT_EXPLAIN'					=> 'Introduzca el contenido del bloque. Si activa el procesamiento de BBCode, puede usar BBCode estándar, emoticonos y enlaces. Si lo desactiva, el HTML se muestra directamente, así que introduzca solo código de fuentes de confianza.',
	'PARSE_BBCODE'							=> 'Procesar BBCode',
	'FOOTER_BLOCK_SAVED'					=> 'Se ha guardado el bloque.',
	'FOOTER_BLOCK_DELETED'					=> 'Se ha eliminado el bloque.',
	'FOOTER_BLOCK_EMPTY'					=> 'No se han encontrado bloques. Añada un bloque para empezar.',
	'FOOTER_LIVE_PREVIEW'					=> 'Vista previa del pie de página',
	'FOOTER_PREVIEW_EXPLAIN'				=> 'Compruebe cómo se muestra este bloque dentro de su columna.',
	'FOOTER_DRAG_DROP_HINT'					=> 'Arrastre los bloques para reordenarlos dentro de una columna o moverlos a otra.',
	'FOOTER_DRAG_DROP_COL_HINT'				=> 'Arrastre las columnas para cambiar su orden.',

	// Block Validation
	'BLOCK_NAME_EMPTY'						=> 'Debe indicar un título para el bloque.',
	'BLOCK_NAME_TOO_LONG'					=> 'El título del bloque no puede superar los 255 caracteres.',
	'BLOCK_CONTENT_EMPTY'					=> 'Debe introducir el contenido del bloque.',

	// HTML Security and Analysis
	'BLOCK_TRUSTED_HTML_WARNING'			=> 'El HTML que introduzca aquí se muestra directamente en el pie de página. Introduzca solo código de fuentes de confianza.',
	'BLOCK_ANALYSE_HTML'					=> 'Analizar HTML',
	'BLOCK_ANALYSIS'						=> 'Análisis de HTML',
	'BLOCK_PREVIEW'							=> 'Vista previa',
	'BLOCK_ANALYSIS_NO_ISSUES'				=> 'No se ha detectado ningún problema habitual en el HTML.',
	'BLOCK_ANALYSIS_ALERT_USAGE'			=> 'El HTML contiene una llamada a alert(). Se suele usar para depurar y conviene eliminarla.',
	'BLOCK_ANALYSIS_LOCATION_CHANGE'		=> 'El HTML modifica location.href y puede redirigir a los visitantes. Asegúrese de que el código sea de confianza.',
	'BLOCK_ANALYSIS_SCRIPT_WITHOUT_ASYNC'	=> 'El HTML carga un script externo sin el atributo async. Considere añadirlo para evitar que el script bloquee la carga de la página.',
	'BLOCK_ANALYSIS_UNTRUSTED_CONNECTION'	=> 'El foro usa HTTPS, pero este HTML carga recursos mediante HTTP sin cifrar. Use URL con HTTPS para evitar avisos de contenido mixto.',
	'BLOCK_ANALYSIS_EXTERNAL_RESOURCE'		=> 'El HTML carga recursos externos. Compruebe que la fuente sea de confianza.',
	'BLOCK_ANALYSIS_IFRAME'					=> 'El HTML contiene un iframe. Compruebe que el contenido incrustado proceda de una fuente de confianza.',
	'BLOCK_ANALYSIS_FORM'					=> 'El HTML contiene un formulario. Compruebe que solo envíe datos a un destino de confianza.',
	'BLOCK_ANALYSIS_INLINE_EVENT'			=> 'El HTML contiene eventos de JavaScript en línea (como onclick u onload). Asegúrese de que el código sea de confianza.',
	'BLOCK_ANALYSIS_JAVASCRIPT_URI'			=> 'El HTML contiene un enlace javascript:. Antes de guardar, asegúrese de que el código sea de confianza.',
]);
