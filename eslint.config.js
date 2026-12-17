/**
 * ESLint: WordPress JavaScript coding standards for the theme's scripts.
 * Run: npm run lint:js (or npm run lint:js:fix).
 */
const wordpress = require( '@wordpress/eslint-plugin' );

module.exports = [
	...wordpress.configs[ 'recommended-with-formatting' ],
	{
		files: [ 'assets/js/**/*.js' ],
		languageOptions: {
			sourceType: 'script',
			globals: {
				jQuery: 'readonly',
				wp: 'readonly',
				nrdsSettings: 'readonly',
			},
		},
	},
];
