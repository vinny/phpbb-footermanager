<?php
/**
 *
 * Footer Manager extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Vinny <https://github.com/vinny>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace vinny\footermanager\migrations\v101;

class v101_schema extends \phpbb\db\migration\migration
{
	/**
	 * Define migration dependencies.
	 *
	 * @return array
	 */
	public static function depends_on()
	{
		return [
			'\vinny\footermanager\migrations\v100\v100_schema',
		];
	}

	/**
	 * Updates the database schema
	 *
	 * @return array
	 */
	public function update_schema()
	{
		return [
			'change_columns' => [
				$this->table_prefix . 'vinny_footermanager_blocks' => [
					'block_content' => ['MTEXT_UNI', ''],
				],
			],
		];
	}

	/**
	 * Reverts the database schema
	 *
	 * @return array
	 */
	public function revert_schema()
	{
		return [
			'change_columns' => [
				$this->table_prefix . 'vinny_footermanager_blocks' => [
					'block_content' => ['TEXT_UNI', ''],
				],
			],
		];
	}
}
