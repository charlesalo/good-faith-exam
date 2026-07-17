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

// $circle_bg: when set, builds a genuine two-color icon (a colored circle
// container + a plain white glyph centered inside it, same technique as
// Section 4's numbered step badges) instead of a single-color Font Awesome
// "circle" glyph. Needed for the red X: fa-times-circle/circle-xmark is a
// single-fill glyph where the X is a HOLE in the path, not a separate white
// shape — on a white background that hole happens to read as a white X (used
// for the green checks below, which sit on the white "fit" card and look
// correct by coincidence), but on the navy "not fit" card the same hole
// reveals the navy background instead of white, so the X reads as invisible/
// dark rather than a crisp white X. A real two-layer icon sidesteps this.
function checklist_item( $text, $icon, $icon_color, $text_color, $weight, $row_width, $circle_bg = null ) {
	if ( $circle_bg ) {
		$icon_widget = [
			'id' => eid(),
			'elType' => 'container',
			'settings' => array_merge( flex_container( 'row', [
				'width' => [ 'unit' => 'px', 'size' => 28 ],
				// Every container defaults to width:100% (Build Notes #2) unless
				// EVERY breakpoint gets an explicit px override — without these,
				// this circle stretched to the full row width on mobile (no
				// width_mobile set), and with border-radius:100 rendered as an
				// elongated pill instead of a circle. Caught via mobile screenshot.
				'width_tablet' => [ 'unit' => 'px', 'size' => 28 ],
				'width_mobile' => [ 'unit' => 'px', 'size' => 28 ],
				'height' => [ 'unit' => 'px', 'size' => 28 ],
				'flex_justify_content' => 'center',
				'flex_align_items' => 'center',
				'_flex_size' => 'none',
				'_flex_size_mobile' => 'none',
			] ), [
				'background_background' => 'classic',
				'background_color' => $circle_bg,
				'border_radius' => dim( 100, 'px', true ),
			] ),
			'elements' => [ [
				'id' => eid(),
				'elType' => 'widget',
				'widgetType' => 'icon',
				'settings' => [
					'selected_icon' => [ 'value' => $icon, 'library' => 'fa-solid' ],
					'view' => 'default',
					'primary_color' => '#FFFFFF',
					'size' => [ 'unit' => 'px', 'size' => 14 ],
					'_flex_size' => 'none',
				],
				'elements' => [],
			] ],
		];
	} else {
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
	}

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
		'title' => 'This clarity helps protect both your business and your patients.',
		'header_size' => 'p',
		'title_color' => GRAY,
		'align' => 'center',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

// flex_justify_content:'center' vertically centers this column's own
// content (heading+subtext) within its available height — header_col is a
// child of the root ROW, which has flex_align_items:'stretch' (below), so
// it's already stretched to match the row's tallest sibling (the fit/
// not-fit cards, 353px); without this, the text block sat anchored to the
// top of that stretched space instead of centered, per the user's Figma
// reference (its Y position, 86.5, is exactly (353-180)/2 — proof the real
// design centers this block rather than top-aligning it).
$header_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'center',
		'flex_justify_content' => 'center',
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
	// 'fas fa-times' is the plain X glyph (no circle) — the red circle is now
	// its own container built in checklist_item(), so the icon here only
	// needs to supply the mark, always rendered white via $circle_bg.
	'elements' => [
		checklist_item( "You're looking for legal advice", 'fas fa-times', RED, '#FFFFFF', '600', 304, RED ),
		checklist_item( 'You want automatic approvals', 'fas fa-times', RED, '#FFFFFF', '600', 304, RED ),
		checklist_item( 'You need bundled compliance subscriptions', 'fas fa-times', RED, '#FFFFFF', '600', 304, RED ),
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

// Root: horizontal padding 101/101 derived exactly ((1440-1238)/2). Top
// padding confirmed exact via the user's inspector screenshot for Frame 46
// itself (Position X=96, Y=3569) cross-referenced against Frame 32's
// already-confirmed Position/Height (Top=2672, Height=750 -> bottom=3422):
// gap = 3569-3422 = 147, modeled as this section's top padding (was the
// 64px estimate) since Frame 46 has no fill of its own and shows the shared
// #F6F5F3 canvas, same gray-side convention as Sections 2-3's inter-frame
// gaps.
// Bottom padding confirmed exact via Figma's own on-canvas distance
// annotation between Frame 46 and Frame 112 ("Pricing", Y=4020): 80px —
// read directly from the tool's measurement tooltip, not derived by
// subtraction (which would have given 98px off a Y+Height calc that doesn't
// quite reconcile — the directly-read annotation is the more trustworthy
// number per this project's established preference for direct reads over
// arithmetic, so it's used as-is). Frame 112 has its own explicit white
// fill, so — same gray-side convention — this gap belongs to Section 5's
// bottom padding (was the 64px estimate), not Section 6's top.
// NOTE: Frame 46's real X (96) implies a 96/106 asymmetric horizontal
// padding (1440-96-1238=106), not the clean 101/101 symmetric split derived
// below — left as-is since only vertical spacing was in scope for these
// fixes; worth reconciling in a future pass the same way Section 2's
// asymmetric 108/107 padding was caught.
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
		'padding' => dim( [ 147, 101, 80, 101 ], 'px', false ),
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
