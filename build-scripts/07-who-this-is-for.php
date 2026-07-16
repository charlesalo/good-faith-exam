<?php
// Builds "Who This Is (and Isn't) For" (Figma "Frame 46", node 1:526).
// Run via: studio wp eval-file build-scripts/07-who-this-is-for.php
// Safe to re-run: replaces the element with _element_id 'who-this-is-for' if
// present, otherwise appends after "how-it-works".
//
// SOURCING NOTE: both /v1/files/{key}/nodes AND (this time) /v1/images went
// rate-limited before this section could be built the way Sections 3-4
// were (image-export pixel measurement). Built instead from the pre-existing
// Phase 2 structural outline (scratchpad/outlines/Frame46.txt), which gives
// exact child box WIDTHxHEIGHT for every nested frame, with padding/gaps
// derived by exact arithmetic the same way Section 3 was:
//   - Frame 46 root: 1238x353, no `fill=` in the outline (unlike Frame 32,
//     which explicitly showed `fill=#FFFFFF`) -> confirmed no fill of its
//     own, so this section uses the shared #F6F5F3 canvas gray like
//     Sections 2-3. Children total 364+470+364=1198; 1238-1198=40, /2 gaps
//     = 20 (clean, matches the recurring 20px unit seen in Sections 3-4).
//   - White "fit" card (Frame 14): 470x353, white bg, radius 20. Child
//     checklist (Frame 45) is 410 wide -> 470-410=60 -> 30px padding each
//     side (same 30px card-padding unit as Section 3's Frame 15/Frame 14).
//     4 items, total item height 50+50+50+28=178; Frame 45 is 238 tall,
//     238-178=60 over 3 gaps = 20 each (clean).
//   - Navy "not fit" card (Frame 15): 364x353, bg #0A1D34 (Figma's "Navy
//     Alt", already a confirmed named color in PROJECT_BRIEF's palette
//     table). 3 items, 304 wide -> same 60/30 padding pattern. Item
//     heights 50+50+50=150 in a 190-tall Frame 45 -> 40 over 2 gaps = 20
//     each (clean, consistent).
//   - Root horizontal padding = (1440-1238)/2 = 101 (derived exactly).
//
// NOT derived (Figma doesn't give position data via the outline, and both
// APIs needed to get it were down): root vertical padding, the header
// column's internal title-to-subtext gap, and each card's title-to-
// checklist gap. Estimated at reasonable values consistent with this
// design's recurring 12/16/20/24 spacing units — flagged here and in
// PROJECT_BRIEF for re-verification once API access returns.
//
// ICONS: the outline shows each checklist row's icon as a real exported
// Figma vector group (`fi_14090371` for the green check, `fi_15526491` for
// the red X — Flaticon-style asset names, 28x28, with visible inner-fill
// vectors at #489737 / #CF1F25 + #FFFFFF respectively), but with the images
// endpoint also rate-limited there was no way to export the actual SVGs
// this time. Substituted Font Awesome `fa-circle-check` / `fa-circle-xmark`
// solid icons at the same 28px size and confirmed colors as a stand-in —
// same visual concept (circle + check / circle + X) as the real assets,
// but not a pixel-identical shape. **Should be swapped for the real
// exported SVGs once Figma access is available again.**

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY      = '#18314F';
const NAVY_ALT  = '#0A1D34';
const GREEN     = '#489737';
const RED       = '#CF1F25';
const GRAY      = '#282828';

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

function checklist_item( $text, $icon, $icon_color, $text_color, $weight, $row_width ) {
	$icon_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'icon',
		'settings' => [
			'selected_icon' => [ 'value' => $icon, 'library' => 'fa-solid' ],
			'view' => 'default',
			'primary_color' => $icon_color,
			'size' => [ 'unit' => 'px', 'size' => 28 ],
			'_flex_size' => 'none',
		],
		'elements' => [],
	];

	$text_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $text,
			'header_size' => 'p',
			'title_color' => $text_color,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
			'typography_font_weight' => $weight,
			'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		],
		'elements' => [],
	];

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'row', [
			'flex_align_items' => 'center',
			'flex_gap' => gap( 12 ),
			'width' => [ 'unit' => 'px', 'size' => $row_width ],
		] ),
		'elements' => [ $icon_widget, text_wrap( $text_widget, $row_width - 28 - 12 ) ],
	];
}

// --- Header column (Frame 130, 364x180) ---

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => "Who This Is<br>(and Isn't) For",
		'header_size' => 'h2',
		'title_color' => NAVY,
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
		'title' => 'This clarity helps protect both your business and your patients.',
		'header_size' => 'p',
		'title_color' => GRAY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$header_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 16 ),
		'width' => [ 'unit' => 'px', 'size' => 364 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $heading, 364 ), text_wrap( $subtext, 364 ) ],
];

// --- White "fit" card (Frame 14, 470x353) ---

$fit_title = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'This is a great fit if:',
		'header_size' => 'h3',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$fit_checklist = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => [ 'unit' => 'px', 'size' => 410 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
	] ),
	'elements' => [
		checklist_item( 'You operate a regulated healthcare or medical spa in Texas', 'fas fa-check-circle', GREEN, GREEN, '700', 410 ),
		checklist_item( 'You want a clear good faith exam Texas workflow', 'fas fa-check-circle', GREEN, GREEN, '700', 410 ),
		checklist_item( 'You need TX telehealth compliance support', 'fas fa-check-circle', GREEN, GREEN, '700', 410 ),
		checklist_item( 'You value provider independence', 'fas fa-check-circle', GREEN, GREEN, '700', 410 ),
	],
];

$fit_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => [ 'unit' => 'px', 'size' => 470 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( 30, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ text_wrap( $fit_title, 410 ), $fit_checklist ],
];

// --- Navy "not fit" card (Frame 15, 364x353) ---

$notfit_title = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'This may not be a fit if:',
		'header_size' => 'h3',
		'title_color' => '#FFFFFF',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$notfit_checklist = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => [ 'unit' => 'px', 'size' => 304 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
	] ),
	'elements' => [
		checklist_item( "You're looking for legal advice", 'fas fa-times-circle', RED, '#FFFFFF', '600', 304 ),
		checklist_item( 'You want automatic approvals', 'fas fa-times-circle', RED, '#FFFFFF', '600', 304 ),
		checklist_item( 'You need bundled compliance subscriptions', 'fas fa-times-circle', RED, '#FFFFFF', '600', 304 ),
	],
];

$notfit_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => [ 'unit' => 'px', 'size' => 364 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( 30, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => NAVY_ALT,
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ text_wrap( $notfit_title, 304 ), $notfit_checklist ],
];

// Root: horizontal padding 101/101 derived exactly ((1440-1238)/2). Vertical
// padding is an ESTIMATE (no position data available) — see file header.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', array_merge( [
		'flex_justify_content' => 'center',
		'flex_align_items' => 'stretch',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 20 ),
		'background_background' => 'classic',
		'background_color' => '#F6F5F3',
		'padding' => dim( [ 64, 101, 64, 101 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'who-this-is-for' ] ),
	'elements' => [ $header_col, $fit_card, $notfit_card ],
];

// Replace if this section already exists, else append after "how-it-works".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'who-this-is-for' ) {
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
