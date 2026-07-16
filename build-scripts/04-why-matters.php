<?php
// Builds "Why This Matters in Texas" (Figma "Frame 99", node 1:266).
// Run via: studio wp eval-file build-scripts/04-why-matters.php
// Safe to re-run: replaces the element with _element_id 'why-matters' if
// present, otherwise appends after "what-is-gfe".

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY = '#18314F';
const GRAY = '#282828';

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Why This Matters in Texas',
		'header_size' => 'h2',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 48 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		// Figma: lineHeightPx/fontSize is a consistent 1.26 ratio across
		// every text style in this design — confirmed from real node data.
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$body = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Texas regulators expect clear provider involvement and consistent documentation across all patient interactions. For Texas med spas and healthcare practices, unclear workflows can quickly lead to gaps in oversight and increased compliance risk. A defined good faith exam Texas process helps ensure decisions are properly supported, especially in fast-moving environments like aesthetic services and telehealth-based care.',
		'header_size' => 'p',
		'title_color' => GRAY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
		'typography_font_weight' => '700',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

// Same wrap-per-widget pattern as Section 1 (build-scripts/03-what-is-gfe.php)
// — a container's own `width` reliably constrains it; a bare widget doesn't.
function text_wrap( $widget ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => [ 'unit' => 'px', 'size' => 604 ],
			'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		] ),
		'elements' => [ $widget ],
	];
}

$text_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => [ 'unit' => 'px', 'size' => 604 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $heading ), text_wrap( $body ) ],
];

$image_col = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'image',
	'settings' => [
		'image' => [ 'url' => home_url( '/wp-content/uploads/2026/07/frame99_photo.png' ), 'id' => 66 ],
		'image_size' => 'full',
		'width' => [ 'unit' => 'px', 'size' => 561 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'height' => [ 'unit' => 'px', 'size' => 582 ],
		'height_mobile' => [ 'unit' => 'px', 'size' => 300 ],
		'object-fit' => 'cover',
		'image_border_radius' => dim( 12, 'px', true ),
		'_flex_size' => 'none',
	],
	'elements' => [],
];

// No intermediate "row" wrapper — section_root holds text_col/image_col
// directly (3 levels max to the widget). See Container Build Notes #20.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', array_merge( [
		'flex_justify_content' => 'center',
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 60 ),
		'background_background' => 'classic',
		// Page canvas background (#F6F5F3) — Frame 99 itself has no fill in
		// Figma, so the canvas color shows through. Confirmed via the top-
		// level Figma frame's own fill, not a guess. Frame 103 (Section 1)
		// looks white only because IT has its own explicit #FFFFFF fill on
		// top of this same canvas — sections without one show this gray.
		'background_color' => '#F6F5F3',
		// Figma Frame 99: 1225x582, positioned at Left=108 — NOT symmetric,
		// right margin is 1440-108-1225=107. Confirmed via Figma inspector
		// (user-supplied), not assumed. Getting this exactly right matters:
		// content (604+60+561=1225) fits the 1225 available width with zero
		// slack, so a symmetric 108/108 guess (1224 available) was enough to
		// wrongly trigger flex-wrap and stack the columns at full desktop
		// width — this is why the gap got wrongly "fixed" to 58 last time.
		// Frame 99 has NO padding of its own (paddingTop/paddingBottom are
		// both unset in the source) — its 582px height already equals its
		// tallest child (the image) with zero added vertical space. BUT
		// there IS a real 61px gap between the two FRAMES on the Figma
		// canvas: Frame 103 (Section 1) ends at y=615+720=1335, Frame 99
		// starts at y=1396 (confirmed both via node data and the user's
		// Figma inspector screenshot showing Y:1396) — 1396-1335=61. That
		// gap isn't Frame 99's own padding, it's empty canvas space, but
		// since Frame 99 has no fill and the canvas shows through as the
		// same #F6F5F3 gray, it reads as extra gray space above the row
		// content. A prior revision wrongly zeroed ALL vertical padding
		// here on the theory that "Frame 99 has no padding" — true for the
		// frame itself, but it missed this inter-frame gap. Modeled as
		// top-only padding (gray bg already matches). Bottom stays 0 until
		// Section 3 is built and its own gap above it can be measured the
		// same way — don't guess it should also be 61.
		'padding' => dim( [ 61, 107, 0, 108 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'why-matters' ] ),
	'elements' => [ $text_col, $image_col ],
];

// Replace if this section already exists, else append after "what-is-gfe".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'why-matters' ) {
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
