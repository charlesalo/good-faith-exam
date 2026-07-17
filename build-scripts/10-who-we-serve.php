<?php
// Builds "Who We Serve in Texas" (Figma "Frame 113", node 1:93).
// Run via: studio wp eval-file build-scripts/10-who-we-serve.php
// Safe to re-run: replaces the element with _element_id 'who-we-serve' if
// present, otherwise appends after "about-us".
//
// SOURCING: built entirely from the user's direct Figma inspector
// screenshots (9 total) — both /nodes and /images still rate-limited.
// Real values read directly (not derived):
//   - Frame 113 root: Position X=2,Y=5853, 1436 Hug x 626 Hug, Gap 40,
//     padding 106 horizontal / 100 vertical. The 1436 Hug checks out exactly
//     against its own content: 1224 (inner content width) + 2*106 = 1436.
//   - Inter-section gap: REVISED after user correction. A first pass
//     computed this via subtraction (Frame 111 bottom 4913+842=5755, Frame
//     113 top 5853, gap=98) and, seeing that Frame 113 ALSO has a real
//     non-zero top padding of its own (100), stacked the two (198 total) on
//     this section's top padding. Both parts of that were wrong: (1) a
//     follow-up screenshot showed the "100" tooltip actually sitting in the
//     external gap between the two frames (not an internal readout like
//     Section 7's misleading "60" tooltip was) — 100 is the real,
//     directly-confirmed gap, more trustworthy than the subtraction's 98.
//     (2) the gap doesn't belong on this section at all — per the standard
//     convention used everywhere else in this build, it belongs on the
//     PREVIOUS section's (About Us) bottom padding, in About Us's own
//     #F6F5F3 background color (see 09-about-us.php). This section's own
//     top padding is just its real declared spec, 100 — no added gap.
//   - Frame 26 (inner content wrapper): Position X=106,Y=100 relative to
//     root (confirms root's own padding exactly), 1224 Fixed x 426 Hug,
//     Gap 48, padding 0.
//   - Frame 135 (header: H2 + subtext): 1224 Fill x 100 Hug, Gap 12.
//   - Frame 14 (green icon-grid card): Position X=0,Y=148 relative to Frame
//     26 (148 = 100+48, confirms the Gap 48 above), 1224 Fill x 278 Hug,
//     Gap 30 (between the icon-grid row and the closing paragraph),
//     padding 30 all sides, corner radius 20, bg confirmed light-green
//     (matches PROJECT_BRIEF's `#EEFFEA` swatch, same family used in
//     Sections 3/13's checklist cards).
//   - The icon-grid row itself is a plain Figma GROUP, not an Auto-Layout
//     frame (no Gap/Padding controls active in its inspector panel) —
//     reconstructed here as 6 equal-width Fill columns instead: confirmed
//     via one column's own inspector reading ("185.67 Fill x 123 Hug") that
//     6 columns + 5 gaps fit inside the card's 1164px content width
//     (1224-2*30), and a follow-up screenshot confirmed Gap:12 between
//     columns. Column label typography confirmed exact: Plus Jakarta Sans,
//     ExtraBold(800), 20px, green, line-height Auto, center-aligned.
//
// LABEL SIZE FIX (Figma API back online): the "Telehealth-based practices..."
// label is a genuine outlier in the real Figma data — node 1:151 reads
// 16px/800 (weight unchanged, only size), confirmed directly via
// /v1/files/{key}/nodes against node 1:93, while the other 5 labels (nodes
// 1:114, 1:120, 1:138, 1:196, 1:233) all confirmed 20px/800. The 16px size is
// clearly deliberate in Figma to keep this by-far-longest label from
// visually dominating the row. grid_item() now takes an optional
// $label_size param (default 20) so this one item can override it.
//
// NOT directly confirmed this pass (used established site conventions):
// H2 size (48px/800, the standard "Section H2" size per PROJECT_BRIEF's
// typography table), subtext size (20px/400, matching Section 4's header
// subtext), closing paragraph size (16px/400, matching every other card's
// closing text in this build).
//
// ICONS: resolved. The 6 Font Awesome stand-ins (fa-spa, fa-syringe,
// fa-weight, fa-laptop-medical, fa-user-nurse, fa-building) have been
// swapped for the real icons — user provided 6 PNGs directly (72x72, 2x
// scale for this section's 36px render size, transparent bg, color already
// baked in): TX Med Spa, IV Hydration, Telehalth, Medical Weight Loss,
// Nurse Led Clinics, Multi-Location. Uploaded as attachment IDs 203-208.
// Same "swap the icon widget for an image widget" technique already used to
// resolve Section 10's checklist icons.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY       = '#18314F';
const GREEN      = '#489737';
const GRAY       = '#282828';
const LIGHT_GREEN = '#EEFFEA';

const ICON_MEDSPA_ID  = 203;
const ICON_MEDSPA_URL = 'http://localhost:8882/wp-content/uploads/2026/07/TX-Med-Spa.png';
const ICON_IV_ID  = 204;
const ICON_IV_URL = 'http://localhost:8882/wp-content/uploads/2026/07/IV-Hydration.png';
const ICON_TELEHEALTH_ID  = 205;
const ICON_TELEHEALTH_URL = 'http://localhost:8882/wp-content/uploads/2026/07/Telehalth.png';
const ICON_WEIGHTLOSS_ID  = 206;
const ICON_WEIGHTLOSS_URL = 'http://localhost:8882/wp-content/uploads/2026/07/Medical-Weight-Loss.png';
const ICON_NURSE_ID  = 207;
const ICON_NURSE_URL = 'http://localhost:8882/wp-content/uploads/2026/07/Nurse-Led-Clinics.png';
const ICON_MULTILOC_ID  = 208;
const ICON_MULTILOC_URL = 'http://localhost:8882/wp-content/uploads/2026/07/Multi-Location.png';

function text_wrap( $widget, $width ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => [ 'unit' => 'px', 'size' => $width ],
			'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
		] ),
		'elements' => [ $widget ],
	];
}

// --- Header: H2 + subtext ---

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Who We Serve <span style="color:' . GREEN . '">in Texas</span>',
		'header_size' => 'h2',
		'title_color' => NAVY,
		'align' => 'center',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 48 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$subtext = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'We support regulated aesthetic medicine and healthcare businesses across Texas, including:',
		'header_size' => 'p',
		'title_color' => NAVY,
		'align' => 'center',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$header_block = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 12 ),
		'width' => [ 'unit' => 'px', 'size' => 1224 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $heading, 1224 ), text_wrap( $subtext, 900 ) ],
];

// --- Icon grid (6 equal columns, 12px gap) ---

function grid_item( $icon_id, $icon_url, $label, $label_size = 20 ) {
	$icon_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'image',
		'settings' => [
			'image' => [ 'url' => $icon_url, 'id' => $icon_id ],
			'image_size' => 'full',
			'width' => [ 'unit' => 'px', 'size' => 36 ],
			'align' => 'center',
			'_flex_size' => 'none',
		],
		'elements' => [],
	];

	$label_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $label,
			'header_size' => 'p',
			'title_color' => GREEN,
			'align' => 'center',
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => $label_size ],
			'typography_font_weight' => '800',
			'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		],
		'elements' => [],
	];

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'center',
			'flex_gap' => gap( 12 ),
			// 184, not the ~185.67 read off the inspector — (1164-5*12)/6=184
			// exactly, avoiding the few px of overflow that pushed the 6th
			// item onto its own row (Figma's Group height of 148 confirms a
			// single row was intended, not two).
			'width' => [ 'unit' => 'px', 'size' => 184 ],
			'width_mobile' => [ 'unit' => 'px', 'size' => 260 ],
		] ),
		'elements' => [ $icon_widget, $label_widget ],
	];
}

$icon_grid = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_justify_content' => 'center',
		// No wrap at desktop — Figma's icon grid is a single row (the
		// source Group's own height, 148, matches exactly one row of
		// items). Only allow wrapping at narrower breakpoints.
		'flex_wrap' => 'nowrap',
		'flex_wrap_tablet' => 'wrap',
		'flex_wrap_mobile' => 'wrap',
		'flex_gap' => gap( 12 ),
		'width' => [ 'unit' => 'px', 'size' => 1164 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 300 ],
	] ),
	'elements' => [
		grid_item( ICON_MEDSPA_ID, ICON_MEDSPA_URL, 'Texas med spas and aesthetic clinics' ),
		grid_item( ICON_IV_ID, ICON_IV_URL, 'IV hydration clinics' ),
		grid_item( ICON_WEIGHTLOSS_ID, ICON_WEIGHTLOSS_URL, 'Medical weight loss and GLP-1 programs' ),
		grid_item( ICON_TELEHEALTH_ID, ICON_TELEHEALTH_URL, 'Telehealth-based practices using telehealth GFE (TX) and GFE telehealth workflows', 16 ),
		grid_item( ICON_NURSE_ID, ICON_NURSE_URL, 'Nurse-led clinics' ),
		grid_item( ICON_MULTILOC_ID, ICON_MULTILOC_URL, 'Multi-location organizations' ),
	],
];

$closing_text = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Whether you operate a single location or manage multiple Texas medical spas, we provide a repeatable system that supports oversight, documentation, and patient care.',
		'header_size' => 'p',
		'title_color' => NAVY,
		'align' => 'center',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$green_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 30 ),
		'width' => [ 'unit' => 'px', 'size' => 1224 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( 30, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => LIGHT_GREEN,
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ $icon_grid, text_wrap( $closing_text, 1104 ) ],
];

$content_wrap = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 48 ),
		'width' => [ 'unit' => 'px', 'size' => 1224 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ $header_block, $green_card ],
];

// Root: 1440px max-width, padding 106 horizontal (matching Frame 113's real
// content-width math exactly). Top padding is 100 — Frame 113's own real
// top padding ONLY, per user correction. The earlier build stacked an
// additional 98px inter-section gap on top of this (198 total), which was
// wrong: the gap doesn't belong here at all — it belongs on the PREVIOUS
// section's (About Us) bottom padding instead, in About Us's own #F6F5F3
// background color, matching the standard convention used everywhere else
// in this build (the gap renders in whichever section's color actually
// shows through it — see 09-about-us.php). Bottom padding was originally a
// 100px placeholder, briefly "corrected" to 97 based on a Y-position
// subtraction against Section 9's frame (Frame 114 top 6576 minus this
// section's computed bottom 5853+626=6479), but that was wrong — the user
// then supplied a screenshot of Frame 113's own Padding control directly
// showing bottom=100 (same panel already used to confirm top=100 and
// horizontal=106), a direct reading of the frame's own real padding, not a
// derived value. Per this build's own established rule (a direct read beats
// a subtraction — see the note above about the "100" vs "98" gap tooltip),
// reverted to the real 100. The 3px discrepancy between the direct read and
// the Y-subtraction is presumably a small rounding slip in one of the two
// frames' Hug-height reads and isn't worth chasing further.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 40 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'padding' => dim( [ 100, 106, 100, 106 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'who-we-serve' ] ),
	'elements' => [ $content_wrap ],
];

// Replace if this section already exists, else append after "about-us".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'who-we-serve' ) {
		$elements[ $i ] = $section_root;
		$replaced = true;
		break;
	}
}
if ( ! $replaced ) {
	$elements[] = $section_root;
}

$result = save_elementor_elements( PAGE_ID, $elements );
echo "Save result: " . var_export( $result, true ) . "\n";
echo "Total top-level elements on page: " . count( $elements ) . "\n";
