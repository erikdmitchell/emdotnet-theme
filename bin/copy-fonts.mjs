/**
 * Copies the self-hosted font files from node_modules into assets/fonts.
 * Run `npm run fonts` after updating the @fontsource packages.
 */
import { copyFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const files = {
	'@fontsource-variable/inter/files/inter-latin-wght-normal.woff2': 'inter-latin-wght-normal.woff2',
	'@fontsource-variable/inter/files/inter-latin-wght-italic.woff2': 'inter-latin-wght-italic.woff2',
	'@fontsource-variable/jetbrains-mono/files/jetbrains-mono-latin-wght-normal.woff2': 'jetbrains-mono-latin-wght-normal.woff2',
};

const root = new URL( '../', import.meta.url );
for ( const [ from, to ] of Object.entries( files ) ) {
	copyFileSync(
		fileURLToPath( new URL( `node_modules/${ from }`, root ) ),
		fileURLToPath( new URL( `assets/fonts/${ to }`, root ) )
	);
	console.log( `Copied ${ to }` );
}
