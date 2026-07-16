<?php
/**
 * Shared helpers for building Elementor page content headlessly via `studio wp eval-file`.
 * See "Elementor Container Build Notes" in PROJECT_BRIEF.md for the reasoning behind these.
 *
 * Usage in a build script:
 *   require __DIR__ . '/helpers.php';
 *   wp_set_current_user(1);
 *   $existing = get_elementor_elements(8);
 *   $existing[] = $my_new_section;
 *   save_elementor_elements(8, $existing);
 */

function eid() {
	return substr( md5( uniqid( (string) mt_rand(), true ) ), 0, 7 );
}

// $val: scalar (all 4 sides equal) or [top, right, bottom, left]
function dim( $val, $unit = 'px', $linked = false ) {
	if ( is_array( $val ) ) {
		[$t, $r, $b, $l] = $val;
	} else {
		$t = $r = $b = $l = $val;
	}
	return [ 'unit' => $unit, 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => $linked ];
}

function gap( $col, $row = null ) {
	if ( $row === null ) $row = $col;
	return [ 'column' => (string) $col, 'row' => (string) $row, 'unit' => 'px', 'isLinked' => ( $col === $row ) ];
}

// ALWAYS use 'px' here for any nested (non-root) container width, including
// width_tablet/width_mobile. '%' widths chained through nested flex containers
// can fail to resolve to a definite size, causing content to render at its
// unwrapped intrinsic width instead of respecting the constraint (looks like
// text silently overflowing past a correctly-sized parent). See Container
// Build Notes #12 in PROJECT_BRIEF.md. Use Figma's own frame widths in px.
function width_px( $size ) {
	return [ 'unit' => 'px', 'size' => $size ];
}

function url_link( $href ) {
	return [ 'url' => $href, 'is_external' => '', 'nofollow' => '' ];
}

// Base settings every nested flex container should start from — content_width
// must be 'full' (never leave unset/'boxed') and _flex_size 'none' unless the
// container is meant to grow/shrink. Merge your own settings over this.
//
// padding:0 is also a default here. Elementor's base CSS gives every .e-con a
// default 10px padding on all sides UNLESS overridden — with several nested
// containers (e.g. a wrapper > row > item chain, common for nav/button rows)
// that default STACKS at every level, silently inflating the outer section's
// total height well past its intended size with no visible cause (the extra
// space isn't occupied by anything you can see or select — it just is
// padding on containers you forgot were containers). Cost real time on the
// header, which rendered 131px tall instead of the spec's 94px because
// nav_group > nav_links_row > nav_dropdown each carried the un-zeroed
// default. Pass your own `padding` in $extra when a container should
// actually have some.
function flex_container( $direction = 'row', $extra = [] ) {
	return array_merge( [
		'container_type' => 'flex',
		'content_width' => 'full',
		'flex_direction' => $direction,
		'_flex_size' => 'none',
		'padding' => dim( 0, 'px', true ),
	], $extra );
}

// Site-wide max-width cap (Figma canvas is 1440px). Apply to every top-level
// section root (header, hero, and each Phase 5 section) so the whole page
// matches Figma exactly on screens wider than 1440px, instead of stretching
// full-bleed. Deliberately only sets a DESKTOP-tier (unsuffixed) width —
// tablet/mobile are left alone since they already default correctly to
// width:100% (the base .e-con fallback), and that's a *single-level*
// percentage against the viewport so it's safe (unlike the nested-container
// % chains that failed — see Build Notes #12).
//
// Do NOT also pass an explicit 'margin' left/right:'auto' here — Elementor's
// own base CSS already has `.e-con{--margin-left:auto;--margin-right:auto}`
// built in for exactly this case, and setting it explicitly through the
// `dim()`/DIMENSIONS control BREAKS it: the control blindly concatenates
// size+unit with no awareness that 'auto' is a keyword, emitting the invalid
// CSS value `autopx`, which the browser then drops to margin:0 (flush-left)
// instead of falling back to the working base-CSS default. Just setting
// `width` alone gets you centering for free.
function site_max_width() {
	return [
		'width' => [ 'unit' => 'px', 'size' => 1440 ],
	];
}

// --- Read/write the page's Elementor content, preserving what's already there ---
// IMPORTANT: Document::save(['elements' => [...]]) REPLACES the entire elements
// array. Always read the existing tree, append/modify, then save the whole thing
// back — never save a single new section in isolation or you will wipe out every
// previously built section (header, hero, etc).

function get_elementor_elements( $post_id ) {
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document->get_elements_data();
}

function save_elementor_elements( $post_id, $elements ) {
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	$result = $document->save( [ 'elements' => $elements ] );
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	return $result;
}
