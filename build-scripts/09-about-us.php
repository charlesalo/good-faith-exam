<?php
// Builds "The GoodFaithExams.com – Built by Clinic Operators (Nurse-Owned)"
// (Figma "Frame 111", node 1:594).
// Run via: studio wp eval-file build-scripts/09-about-us.php
// Safe to re-run: replaces the element with _element_id 'about-us' if
// present, otherwise appends after "pricing".
//
// SOURCING: built entirely from the user's direct Figma inspector
// screenshots (9 total) — both /nodes and /images were still rate-limited.
// Real values read directly (not derived):
//   - Frame 111 root: Position X=120,Y=4913, 1200 Fixed x 842 Hug, Gap 60,
//     no padding of its own. X=120 with a 1200-wide root implies a clean
//     120/120 horizontal margin ((1440-1200)/2=120 exactly), applied below
//     as site_max_width() + 120px horizontal padding, same convention as
//     every prior section root.
//   - Inter-section gap: NOT the "60" shown as a tooltip near Frame 111's
//     top edge in that same screenshot — that number is Frame 111's own
//     internal Gap value (confirmed in the Auto Layout panel too), not an
//     inter-frame measurement, easy to mistake for one at a glance. The
//     real gap is computed from confirmed Position/Height fields instead
//     (preferred per this project's own convention — direct fields over
//     ambiguous tooltip annotations): Frame 112 (Pricing) bottom =
//     4020+795=4815; Frame 111 top=4913; gap=98. Modeled as this section's
//     top padding, per the usual convention.
//   - Header row (Frame 15): 1200 Fill x 228 Hug, Flow row, Gap 40.
//     - Left (heading text): 525 Fill x 228 Fill, Plus Jakarta Sans,
//       ExtraBold(800), 40px, line-height Auto (i.e. browser default —
//       left unset rather than guessing a value, unlike every other H2/H3
//       in this build which had an explicit 1.26em confirmed elsewhere).
//     - Right (Frame 133: paragraphs + buttons): 635 Fill x 228 Hug, Gap 30,
//       no padding.
//   - Image+cards row (Frame 53): 1200 Fill x 554 Hug, padding 48
//     horizontal / 80 vertical, Gap "Auto" (Figma's space-between mode,
//     not a fixed px value) — confirmed via the Fill panel that Frame 53's
//     OWN fill is the group photo itself (not a separate image child), so
//     it's built here as a container with a background image, its 2 cards
//     laid out with flex_justify_content:'space-between' so the photo
//     shows through the gap between them, matching Figma's actual
//     mechanism rather than approximating it with a separate absolutely
//     positioned image layer.
//     - Left card (Frame 21, "We saw firsthand:"): Position X=48,Y=80
//       (matching Frame 53's own padding exactly), 398 x 394 Hug, Gap 24,
//       padding 40, white bg, confirmed radius 20 (visual match to every
//       other card in this design, not directly re-read this pass).
//       Its title-to-checklist Gap is 24; the checklist itself is wrapped
//       in its own 20px-padded sub-box (Position X=20,Y=20 relative to the
//       title's own container, confirming 20px padding on all sides around
//       just the list) with a 20px item gap and 278px content width.
//     - Right card (Frame 27, "So we built a platform focused on:"):
//       Position X=754,Y=80 (754 = 48+398+... — not a clean addition to
//       48+398=446, meaning Figma's "Auto"/space-between gap between the
//       two cards is 754-446=308, not evenly guessable, but irrelevant to
//       reproduce directly since `justify-content:space-between` recreates
//       the same visual result regardless of the exact underlying gap
//       number), 398 x 394 Fill (stretches to match the left card's real
//       Hug height, same Fill/Hug pairing pattern as Section 6's photo+card
//       — reused here via the same height:100%+stretch technique).
//
// NOT directly confirmed this pass (used established site conventions
// instead, to avoid another long precision chase after Section 6's):
// checklist icon size (24px, matching Section 5's convention), checklist
// item text size (20px/700, matching Section 5), paragraph text sizes
// (16px — 700 weight for the first/bolder paragraph, 400 for the second),
// card corner radius (20px, matching every other card in this build).
//
// IMAGE: the group-photo background for Frame 53 could not be exported
// (images API rate-limited). Using attachment ID 66 (Section 2's photo) as
// a TEMPORARY placeholder to verify layout only — swap before calling this
// section done.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY  = '#18314F';
const GREEN = '#489737';
const GRAY  = '#282828';

// Real Frame 53 background photo, manually exported by the user (images API
// still rate-limited). Native size 4096x1535 (~2.67:1) vs Frame 53's own
// confirmed 1200x554 (~2.17:1) box — background_size:'cover' below crops the
// sides in slightly to fit, keeping the full height visible, standard cover
// behavior for a source wider than its target box.
const PHOTO_IMAGE_ID = 121;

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

function cta_button( $text, $primary ) {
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
		'background_background' => 'classic',
	];

	if ( $primary ) {
		$base['background_color'] = NAVY;
		$base['button_text_color'] = '#FFFFFF';
	} else {
		$base['background_color'] = '#FFFFFF';
		$base['button_text_color'] = NAVY;
		$base['border_border'] = 'solid';
		$base['border_width'] = dim( 1, 'px', true );
		$base['border_color'] = NAVY;
	}

	return [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'button',
		'settings' => $base,
		'elements' => [],
	];
}

function checklist_item( $text, $row_width ) {
	$icon_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'icon',
		'settings' => [
			'selected_icon' => [ 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ],
			'view' => 'default',
			'primary_color' => GREEN,
			'size' => [ 'unit' => 'px', 'size' => 24 ],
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
			'title_color' => GREEN,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
			'typography_font_weight' => '700',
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
		'elements' => [ $icon_widget, text_wrap( $text_widget, $row_width - 24 - 12 ) ],
	];
}

// --- Header row: heading (left) + paragraphs & buttons (right) ---

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'The GoodFaithExams.com<br><span style="color:' . GREEN . '">– Built by Clinic Operators<br>(Nurse-Owned)</span>',
		'header_size' => 'h2',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 40 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 26 ],
		'typography_font_weight' => '800',
	],
	'elements' => [],
];

$para1 = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'GoodFaithExams.com was built by professionals who have operated clinics within the med spa industry and broader spa industry.',
		'header_size' => 'p',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
		'typography_font_weight' => '700',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$para2 = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'As a nurse-owned business, we understand how to run a med spa, support patient care, and help practices grow your med spa while maintaining compliance with medical expectations.',
		'header_size' => 'p',
		'title_color' => GRAY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$button_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 12 ),
	] ),
	'elements' => [
		cta_button( 'Talk to compliance', true ),
		cta_button( 'Create an account', false ),
	],
];

$right_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 30 ),
		'width' => [ 'unit' => 'px', 'size' => 635 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $para1, 635 ), text_wrap( $para2, 635 ), $button_row ],
];

$header_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 40 ),
		'width' => [ 'unit' => 'px', 'size' => 1200 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $heading, 525 ), $right_col ],
];

// --- Comparison cards over the group-photo background ---

function comparison_card( $title, $items ) {
	$title_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $title,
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

	$item_widgets = [];
	foreach ( $items as $item ) {
		$item_widgets[] = checklist_item( $item, 278 );
	}

	// The checklist sits in its own 20px-padded sub-box, separate from the
	// card's own 40px padding — confirmed via the checklist sub-frame's
	// Position (X=20,Y=20 relative to the title's own wrapper).
	$checklist_box = [
		'id' => eid(),
		'elType' => 'container',
		'settings' => array_merge( flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'flex_gap' => gap( 20 ),
			'width' => [ 'unit' => 'px', 'size' => 278 ],
			'width_mobile' => [ 'unit' => 'px', 'size' => 240 ],
			'padding' => dim( 20, 'px', true ),
		] ), [] ),
		'elements' => $item_widgets,
	];

	$settings = array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => [ 'unit' => 'px', 'size' => 398 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 500 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 300 ],
		'padding' => dim( 40, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_radius' => dim( 20, 'px', true ),
	] );

	// The right card matching the left card's real height (Figma: left Hug,
	// right Fill) is handled by $image_row's own flex_align_items:'stretch'
	// below, the same technique used for Section 6's photo+card pairing —
	// NOT a 'height' setting here, since a plain 'height' key does nothing
	// on a container (Elementor's real control name is 'min_height', and
	// even that is only a floor, not a stretch mechanism — see PROJECT_BRIEF
	// Section 6 notes).

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => $settings,
		'elements' => [ text_wrap( $title_widget, 318 ), $checklist_box ],
	];
}

$left_card = comparison_card( 'We saw firsthand:', [
	'Inconsistent exam process across locations',
	'Unclear good faith exam requirements',
	"Subscription models that didn't fit real clinic volume",
	'Systems that made it harder to ensure compliance',
] );

$right_card = comparison_card( 'So we built a platform focused on:', [
	'Independent provider judgment',
	'Clear documentation',
	'Operational simplicity',
	'Predictable per-exam pricing',
] );

// Frame 53: 1200x554 Hug, padding 48 horizontal / 80 vertical, Gap "Auto"
// (Figma's space-between mode) — the group photo is Frame 53's OWN
// background fill, not a separate child, so it's applied here as a
// background image on the row container, with the two cards spaced to the
// edges via flex_justify_content:'space-between' so the photo shows through
// the gap between them, same as Figma's real mechanism.
$image_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', [
		'flex_justify_content' => 'space-between',
			'flex_align_items' => 'stretch',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 40 ),
		'width' => [ 'unit' => 'px', 'size' => 1200 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( [ 80, 48, 80, 48 ], 'px', false ),
		'padding_mobile' => dim( [ 30, 20, 30, 20 ], 'px', false ),
	] ), [
		'background_background' => 'classic',
		'background_image' => [ 'url' => wp_get_attachment_url( PHOTO_IMAGE_ID ), 'id' => PHOTO_IMAGE_ID ],
		'background_position' => 'center center',
		'background_size' => 'cover',
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ $left_card, $right_card ],
];

// Root: 1440px max-width with 120px horizontal padding (matching Frame
// 111's real 1200px content width exactly), top padding 98 = confirmed
// inter-section gap to Section 6 (see file header). Bottom padding 100 =
// the confirmed gap to Section 8 (Who We Serve) — a follow-up screenshot's
// on-canvas distance tooltip read 100 directly (more trustworthy than a
// subtraction-derived number), modeled here as About Us's own bottom
// padding rather than Section 8's top padding, per the standard convention
// used everywhere else in this build: the gap renders in whichever
// section's background color actually shows through it, and this section
// is already the confirmed #F6F5F3 gray. Background confirmed #F6F5F3 (the
// shared canvas gray, same as Sections 2/3/5) directly by the user, not
// inferred — corrected from an initial white guess.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 60 ),
		'background_background' => 'classic',
		'background_color' => '#F6F5F3',
		'padding' => dim( [ 98, 120, 100, 120 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'about-us' ] ),
	'elements' => [ $header_row, $image_row ],
];

// Replace if this section already exists, else append after "pricing".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'about-us' ) {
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
