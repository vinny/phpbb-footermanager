import js from '@eslint/js';
import globals from 'globals';

export default [
	{
		ignores: ['**/*.min.js'],
	},
	js.configs.recommended,
	{
		files: ['adm/style/js/**/*.js', 'styles/**/*.js'],
		languageOptions: {
			ecmaVersion: 2018,
			sourceType: 'script',
			globals: {
				...globals.browser,
				...globals.jquery,
				phpbb: 'readonly',
				Sortable: 'readonly',
			},
		},
		rules: {
			'no-unused-vars': ['error', { args: 'none' }],
			quotes: ['error', 'single', { avoidEscape: true }],
		},
	},
];
