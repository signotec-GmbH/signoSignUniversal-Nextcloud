import { recommended } from '@nextcloud/eslint-config'

export default [
	...recommended,
	{
		ignores: ['l10n/**', 'js/**', 'css/**', 'vendor/**', 'vendor-bin/**'],
	},
	{
		// Project overrides carried over from the former .eslintrc.cjs
		rules: {
			'jsdoc/require-jsdoc': 'off',
			'vue/first-attribute-linebreak': 'off',
			'vue/max-attributes-per-line': 'off',
			'vue/html-indent': 'off',
			'no-console': ['error', { allow: ['error', 'info'] }],
		},
	},
]
