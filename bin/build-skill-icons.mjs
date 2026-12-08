/**
 * Generates assets/skill-icons.json from the CC0 `simple-icons` package.
 *
 * The manifest is the single source of truth for the Skill block: PHP renders
 * from it on the front end and the editor receives it as inline data.
 *
 * Add a slug to SKILLS (see https://simpleicons.org for slugs) and run
 * `npm run icons` to make it available in the block.
 */
import { writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import * as simpleIcons from 'simple-icons';

const SKILLS = [
	// WordPress.
	'wordpress',
	'gutenberg',
	'woocommerce',
	'wpengine',
	// Languages.
	'php',
	'javascript',
	'typescript',
	'html5',
	'css',
	'sass',
	'python',
	'json',
	'markdown',
	'graphql',
	// Frameworks & libraries.
	'react',
	'nextdotjs',
	'vuedotjs',
	'jquery',
	'tailwindcss',
	'bootstrap',
	// Tooling.
	'nodedotjs',
	'npm',
	'composer',
	'webpack',
	'vite',
	'jest',
	'vitest',
	'eslint',
	'prettier',
	'biome',
	'zod',
	'pnpm',
	'gnubash',
	'git',
	'github',
	'githubactions',
	'docker',
	'phpstorm',
	'figma',
	// Data & servers.
	'mysql',
	'postgresql',
	'redis',
	'nginx',
	'apache',
	'linux',
	'pantheon',
	'newrelic',
	// Data & UI libraries.
	'redux',
	'reacthookform',
	'apacheecharts',
	'chartdotjs',
	'leaflet',
	// AI.
	'claude',
	'anthropic',
];

const relativeLuminance = ( hex ) => {
	const [ r, g, b ] = [ 0, 2, 4 ].map( ( i ) => {
		const c = parseInt( hex.slice( i, i + 2 ), 16 ) / 255;
		return c <= 0.03928 ? c / 12.92 : ( ( c + 0.055 ) / 1.055 ) ** 2.4;
	} );
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
};

const manifest = {};
const missing = [];

for ( const slug of SKILLS ) {
	const key = 'si' + slug.charAt( 0 ).toUpperCase() + slug.slice( 1 );
	const icon = simpleIcons[ key ];
	if ( ! icon ) {
		missing.push( slug );
		continue;
	}
	manifest[ slug ] = {
		title: icon.title,
		hex: icon.hex,
		path: icon.path,
		// Near-black brand colors are unreadable on a dark background; the
		// block falls back to the text color for these.
		dark: relativeLuminance( icon.hex ) < 0.05,
	};
}

if ( missing.length ) {
	console.error( `Unknown simple-icons slugs: ${ missing.join( ', ' ) }` );
	process.exit( 1 );
}

const out = fileURLToPath( new URL( '../assets/skill-icons.json', import.meta.url ) );
writeFileSync( out, JSON.stringify( manifest ) + '\n' );
console.log( `Wrote ${ Object.keys( manifest ).length } skill icons to assets/skill-icons.json` );
