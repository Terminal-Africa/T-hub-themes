<?php
/**
 * Stroke icons for services. The icon slug is picked per service in
 * T-Hub Core (Services > Icon); the drawing lives here with the rest of
 * the look. Add a path here and a choice in T-Hub Core to add an icon.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function thub_bole_service_icon_path( string $slug ): string {
	$paths = [
		'globe'   => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zM2 12h20M12 2c3 3 3 17 0 20M12 2c-3 3-3 17 0 20',
		'truck'   => 'M1 6h14v10H1zM15 10h4l3 3v3h-7zM5 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM18 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',
		'import'  => 'M12 3v12M7 10l5 5 5-5M4 21h16',
		'customs' => 'M9 12l2 2 4-4M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6z',
		'package' => 'M21 8l-9-5-9 5 9 5zM3 8v8l9 5 9-5V8M12 13v8',
		'consult' => 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z',
	];
	return $paths[ $slug ] ?? $paths['package'];
}
