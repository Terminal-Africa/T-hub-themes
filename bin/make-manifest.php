<?php
/**
 * Writes the updates.json that T-Hub Core reads (plugins/thub-core/inc/updates.php).
 * Usage: php bin/make-manifest.php <release-tag> > dist/updates.json
 */
if ( empty( $argv[1] ) ) {
	fwrite( STDERR, "Usage: php bin/make-manifest.php <release-tag>\n" );
	exit( 1 );
}
$root      = dirname( __DIR__ );
$changelog = file( $root . '/CHANGELOG.md', FILE_IGNORE_NEW_LINES );
$packages  = array();

$sources = array();
foreach ( glob( $root . '/themes/*/style.css' ) as $file ) {
	$sources[] = array( 'theme', basename( dirname( $file ) ), $file, 'Theme Name' );
}
foreach ( glob( $root . '/plugins/*', GLOB_ONLYDIR ) as $dir ) {
	$sources[] = array( 'plugin', basename( $dir ), $dir . '/' . basename( $dir ) . '.php', 'Plugin Name' );
}

foreach ( $sources as list( $type, $slug, $file, $name_header ) ) {
	$head   = file_get_contents( $file, false, null, 0, 8192 );
	$header = function ( $name ) use ( $head ) {
		return preg_match( '/^[ \t\/*]*' . preg_quote( $name, '/' ) . ':(.*)$/mi', $head, $m ) ? trim( $m[1] ) : '';
	};
	$version = $header( 'Version' );
	if ( ! preg_match( '/^\d+(\.\d+)+$/', $version ) ) {
		fwrite( STDERR, "$slug: missing or odd Version header\n" );
		exit( 1 );
	}
	// WordPress only offers updates for our own code, checked by author.
	if ( 'Terminal Africa' !== $header( 'Author' ) ) {
		fwrite( STDERR, "$slug: the Author header must be exactly \"Terminal Africa\"\n" );
		exit( 1 );
	}
	if ( 'https://github.com/Terminal-Africa/T-hub-themes' !== $header( 'Update URI' ) ) {
		fwrite( STDERR, "$slug: add this header: Update URI: https://github.com/Terminal-Africa/T-hub-themes\n" );
		exit( 1 );
	}
	$notes = preg_grep( '/^- .*\b' . preg_quote( $slug, '/' ) . ' ' . preg_quote( $version, '/' ) . '(?![\d.]*\d)/i', $changelog );
	$packages[] = array(
		'type'         => $type,
		'slug'         => $slug,
		'name'         => $header( $name_header ),
		'version'      => $version,
		'requires'     => $header( 'Requires at least' ),
		'requires_php' => $header( 'Requires PHP' ),
		'file'         => "$slug-$version.zip",
		'notes'        => array_values( array_map( function ( $line ) {
			return substr( $line, 2 );
		}, $notes ) ),
	);
}
echo json_encode( array( 'tag' => $argv[1], 'packages' => $packages ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ), "\n";
