<?php
// Builds "What Is a Good Faith Exam in Texas?" (Figma "Frame 103", node 1:81).
// Run via: studio wp eval-file build-scripts/03-what-is-gfe.php
// Safe to re-run: replaces the element with _element_id 'what-is-gfe' if
// present, otherwise appends after the hero.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY = '#18314F';
const GREEN = '#489737';

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'What Is a Good Faith Exam <span style="color:' . GREEN . '">in Texas?</span>',
		'header_size' => 'h2',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 48 ],
		'typography_font_size_tablet' => [ 'unit' => 'px', 'size' => 36 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		// Figma: lineHeightPx/fontSize is a consistent 1.26 ratio across
		// every text style in this design — confirmed from real node data,
		// not picked for visual taste. See Container Build Notes.
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$lead = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'A good faith exam in Texas is a medical evaluation performed by a licensed healthcare provider to determine whether a treatment or service is medically appropriate for a patient.',
		'header_size' => 'p',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 22 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 18 ],
		'typography_font_weight' => '700',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$body = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'This good faith evaluation includes reviewing the patient&#8217;s medical history, current health conditions, and overall patient&#8217;s health before proceeding with any medical spa treatments or other services.<br><br>Under Texas law and guidance from the Texas Medical Board, the exam must reflect independent clinical judgment. It is part of the practice of medicine and must be performed by a licensed medical provider such as a physician, nurse practitioner, or other licensed healthcare professional.<br><br>It is not a checkbox. A properly conducted good faith examination supports patient safety in medical spas, ensures treatments are appropriate, and helps practices stay compliant.',
		'header_size' => 'p',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

// Wrap each text widget in its own full-width container: relying solely on
// the parent's flex_align_items:'stretch' proved unreliable for long
// unwrapped text in Phase 4 (hero subhead) — a container gets an explicit
// `width` CSS property applied directly, which reliably forces the wrap
// boundary; a bare widget does not. See Container Build Notes #12/#15.
function text_wrap( $widget ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => [ 'unit' => 'px', 'size' => 624 ],
			'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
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
		'width' => [ 'unit' => 'px', 'size' => 624 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $heading ), text_wrap( $lead ), text_wrap( $body ) ],
];

$image_col = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'image',
	'settings' => [
		'image' => [ 'url' => home_url( '/wp-content/uploads/2026/07/frame103_photo.png' ), 'id' => 54 ],
		'image_size' => 'full',
		'width' => [ 'unit' => 'px', 'size' => 552 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'height' => [ 'unit' => 'px', 'size' => 520 ],
		'height_tablet' => [ 'unit' => 'px', 'size' => 420 ],
		'height_mobile' => [ 'unit' => 'px', 'size' => 260 ],
		'object-fit' => 'cover',
		'image_border_radius' => dim( 20, 'px', true ),
		'_flex_size' => 'none',
	],
	'elements' => [],
];

// No intermediate "row" wrapper here (deliberately) — section_root holds
// image_col/text_col directly. An earlier version wrapped them in an extra
// container, putting the widget 4 levels deep (section_root > row > text_col
// > text_wrap > widget) vs. the hero's proven-working 3 levels (hero_root >
// hero_text_col > subhead > widget); at 4 levels, `--width` on the deepest
// wrapper stopped constraining its widget child (text overflowed past a
// correctly-sized parent, confirmed via debug border — the parent's own box
// was right, its child just didn't respect it). Root cause unconfirmed, but
// removing the redundant level fixed it outright. Keep new sections at 3
// levels of container nesting max before a widget; if a 4th feels needed,
// look for a level to eliminate first (see Container Build Notes #20).
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', array_merge( [
		'flex_justify_content' => 'center',
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 48 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		// Figma Frame 103: 1436x720, padding X=106 Y=100.
		'min_height' => [ 'unit' => 'px', 'size' => 720 ],
		'min_height_tablet' => [ 'unit' => 'px', 'size' => 0 ],
		'min_height_mobile' => [ 'unit' => 'px', 'size' => 0 ],
		'padding' => dim( [ 100, 106, 100, 106 ], 'px', false ),
		'padding_tablet' => dim( [ 60, 40, 60, 40 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'what-is-gfe' ] ),
	'elements' => [ $image_col, $text_col ],
];

// Replace if this section already exists, else append after the hero.
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'what-is-gfe' ) {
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
