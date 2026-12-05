<?php
/**
 * Turns an editor-friendly compass position ("north-east") into the x/y
 * coordinate on the hero map's 480x480 canvas, and builds the curved route
 * path between two points — so nobody filling in the Hero block ever has
 * to think in pixels or SVG path syntax, just "where roughly on the map".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function thub_bole_compass_point( string $position ): array {
	$points = [
		'center' => [ 240, 240 ],
		'n'      => [ 240, 70 ],
		'ne'     => [ 365, 115 ],
		'e'      => [ 410, 240 ],
		'se'     => [ 365, 365 ],
		's'      => [ 240, 410 ],
		'sw'     => [ 115, 365 ],
		'w'      => [ 70, 240 ],
		'nw'     => [ 115, 115 ],
	];
	return $points[ $position ] ?? $points['center'];
}

/**
 * Quadratic-bezier path string from (ox,oy) to (dx,dy), bowed outward so
 * routes read as curved flight paths rather than straight rulers — same
 * visual language as the original design, generated instead of hand-set.
 */
function thub_bole_route_path( array $origin, array $destination ): string {
	[ $ox, $oy ] = $origin;
	[ $dx, $dy ] = $destination;

	$mx = ( $ox + $dx ) / 2;
	$my = ( $oy + $dy ) / 2;

	$vx = $dx - $ox;
	$vy = $dy - $oy;
	$len = max( sqrt( $vx * $vx + $vy * $vy ), 1 );

	// Perpendicular unit vector, scaled to ~18% of the segment length.
	$bow = $len * 0.18;
	$px = -$vy / $len * $bow;
	$py = $vx / $len * $bow;

	$cx = round( $mx + $px, 1 );
	$cy = round( $my + $py, 1 );

	return "M {$ox} {$oy} Q {$cx} {$cy} {$dx} {$dy}";
}
