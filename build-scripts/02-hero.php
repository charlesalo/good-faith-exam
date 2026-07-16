<?php
// Builds the hero section (Figma "Frame 33", node 1:247).
// Run via: studio wp eval-file build-scripts/02-hero.php
// Safe to re-run: replaces the element with _element_id 'hero-section' if present,
// otherwise appends after the header.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

// Use constants, not top-level $vars: `wp eval-file` runs this file's body
// inside a wrapper function, so top-level `$x = ...` assignments are NOT
// truly global and `global $x` inside a function silently resolves to null.
const GREEN = '#489737';
const NAVY  = '#18314F';
const WHITE = '#FFFFFF';

function cta_button( $text, $primary, $extra = [] ) {
	$base = [
		'text' => $text,
		'link' => url_link( '#' ),
		'size' => 'sm',
		'align' => 'center',
		'selected_icon' => [ 'value' => 'fas fa-arrow-right', 'library' => 'fa-solid' ],
		'icon_align' => 'row-reverse',
		'icon_indent' => [ 'unit' => 'px', 'size' => 6 ],
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 14 ],
		'typography_font_weight' => '500',
		'border_radius' => dim( 100, 'px', true ),
		'text_padding' => dim( [ 14, 20, 14, 20 ], 'px', false ),
		'text_padding_mobile' => dim( [ 10, 14, 10, 14 ], 'px', false ),
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 12 ],
		'_flex_size' => 'none',
		'_flex_size_mobile' => 'shrink',
	];

	$base['background_background'] = 'classic';

	if ( $primary ) {
		$base['background_color'] = WHITE;
		$base['button_text_color'] = NAVY;
	} else {
		$base['background_color'] = 'transparent';
		$base['button_text_color'] = WHITE;
		$base['border_border'] = 'solid';
		$base['border_width'] = dim( 1, 'px', true );
		$base['border_color'] = WHITE;
	}

	return [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'button',
		'settings' => array_merge( $base, $extra ),
		'elements' => [],
	];
}

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => '<span style="color:' . WHITE . '">Good Faith Exams</span><br>in Texas',
		'header_size' => 'h1',
		'title_color' => GREEN,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 56 ],
		'typography_font_size_tablet' => [ 'unit' => 'px', 'size' => 40 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 32 ],
		'typography_font_weight' => '800',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.1 ],
	],
	'elements' => [],
];

$subhead_widget = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Avoid inconsistent documentation that can create compliance risk with clear, documented Good Faith Exam workflows.',
		'header_size' => 'p',
		'title_color' => WHITE,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 22 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 18 ],
		'typography_font_weight' => '700',
	],
	'elements' => [],
];

// Wrapped in its own full-width container: widgets rely on flex-stretch to
// size correctly, which proved unreliable for long unwrapped text content;
// containers get an explicit `width` CSS property applied directly, so this
// guarantees the wrap boundary regardless of stretch/align-items ambiguity.
$subhead = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'width' => [ 'unit' => 'px', 'size' => 600 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( 0, 'px', true ),
	] ),
	'elements' => [ $subhead_widget ],
];

$button_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 16 ),
	] ),
	'elements' => [
		cta_button( 'Get started in Texas', true ),
		cta_button( 'See How it Works', false ),
		cta_button( 'View Pricing', false ),
	],
];

$hero_text_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => [ 'unit' => 'px', 'size' => 600 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ $heading, $subhead, $button_row ],
];

$hero_image = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'image',
	'settings' => [
		'image' => [ 'url' => home_url( '/wp-content/uploads/2026/07/hero_vector.png' ), 'id' => 30 ],
		'image_size' => 'full',
		'width' => [ 'unit' => 'px', 'size' => 511 ],
		'_flex_size' => 'none',
	],
	'elements' => [],
];

// Absolutely positioned wrapper (not a normal flex-flow sibling): Figma's own
// Frame 33 is only 530px tall, but the graphic is 503px tall starting near
// the top padding edge, so it visually bleeds ~60px past the section's
// bottom edge into the section below. That only happens if the image is
// taken out of normal flow — otherwise flexbox grows the parent to fit its
// tallest child and the "bleed" effect disappears (the navy box just gets
// taller instead). NOTE: `position`/`_offset_*` are controls registered on
// the CONTAINER element only — they don't exist on widgets, so they were
// silently dropped when set directly on the image widget. Fix: wrap the
// image in a container and put the absolute-positioning settings there.
// .e-con already defaults to position:relative (confirmed in base CSS), so
// hero_root needs no extra setting to serve as the containing block.
$hero_image_wrap = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', [
		'width' => [ 'unit' => 'px', 'size' => 511 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 340 ],
		'hide_tablet' => 'hidden-tablet',
		'hide_mobile' => 'hidden-mobile',
	] ), [
		'position' => 'absolute',
		// Figma "Vector" position: X=758, Y=87 from Frame 33's own top-left
		// corner (0,0) — not right/top-flush. Border-width is 0 on hero_root,
		// so the CSS padding-box offset origin coincides exactly with the
		// frame's true outer edge, meaning these values map 1:1 to Figma's.
		'_offset_orientation_h' => 'start',
		'_offset_x' => [ 'unit' => 'px', 'size' => 758 ],
		'_offset_orientation_v' => 'start',
		'_offset_y' => [ 'unit' => 'px', 'size' => 87 ],
		// Every .e-con defaults to position:relative, which means later
		// sibling sections (each a positioned stacking context of their own)
		// paint OVER this absolutely-positioned graphic by default document
		// order, hiding the part that's supposed to bleed into the section
		// below. Explicit z-index keeps it above subsequent sections.
		'z_index' => 10,
	] ),
	'elements' => [ $hero_image ],
];

$hero_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', array_merge( [
		'flex_justify_content' => 'space-between',
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 50 ),
		'background_background' => 'classic',
		'background_color' => NAVY,
		// Figma Frame 33: 1440x530, padding X=108 Y=87. min_height is a base
		// (desktop-tier) value only — reset to 0 (no constraint, size to
		// content) at tablet/mobile or it cascades down and leaves a lot of
		// empty navy space now that the image is hidden at those breakpoints.
		'min_height' => [ 'unit' => 'px', 'size' => 530 ],
		'min_height_tablet' => [ 'unit' => 'px', 'size' => 0 ],
		'min_height_mobile' => [ 'unit' => 'px', 'size' => 0 ],
		'padding' => dim( [ 87, 108, 87, 108 ], 'px', false ),
		'padding_tablet' => dim( [ 56, 40, 56, 40 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'hero-section' ] ),
	'elements' => [ $hero_text_col, $hero_image_wrap ],
];

// Replace if a 'hero-section' element already exists, else append after header.
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'hero-section' ) {
		$elements[ $i ] = $hero_root;
		$replaced = true;
		break;
	}
}
if ( ! $replaced ) {
	$elements[] = $hero_root;
}

$result = save_elementor_elements( PAGE_ID, $elements );
echo "Save result: " . var_export( $result, true ) . "\n";
echo "Total top-level elements on page: " . count( $elements ) . "\n";
