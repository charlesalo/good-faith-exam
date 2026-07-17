<?php
// Builds "If You're Operating in Texas Without a Clear Process" (Figma
// "Frame 106", node 1:1017).
// Run via: studio wp eval-file build-scripts/12-risk-without-process.php
// Safe to re-run: replaces the element with _element_id
// 'risk-without-process' if present, otherwise appends after 'locations'.
//
// SOURCING: built entirely from the user's direct Figma inspector
// screenshots (15 total) — Figma MCP is connected this session
// (mcp__figma__get_figma_data) but still blocked by the Starter-plan REST
// API quota (see CLAUDE.md's "Figma API note", resets ~2026-07-20).
//
// Real values, all directly confirmed via screenshots (no derivation needed
// this pass):
//   - Frame 106 root: Position X=-5,Y=7252, ~1450 Hug x 746 Hug (the ~1450
//     vs. this build's standard 1440 canvas is a ~5px discrepancy on each
//     side, most likely an intentional full-bleed background overshoot —
//     kept at the standard 1440 via site_max_width() rather than chased,
//     consistent with every other section root). Padding 106 horizontal /
//     100 vertical (user-confirmed directly, not derived). Gap 40 (root has
//     only one child, Frame 99, so not visually load-bearing).
//   - Inter-section gap: Frame 114 (Locations, previous section) is at
//     Y=6576 with H=578 Hug -> bottom=7154. Frame 106 top=7252 -> gap=98.
//     Per this build's established convention (a section's own confirmed
//     padding is never overwritten by a derived gap — see 11-locations.php
//     Section 8 postmortem), this 98px belongs on Locations' OWN bottom
//     padding (in Locations' own #F6F5F3 gray), not on this section's top
//     padding (which stays at its own real spec, 100). Updated
//     11-locations.php's bottom padding from its 0 placeholder to 98.
//   - Frame 99 (row): 1196 Hug x 546 Hug, Gap 59.
//   - Group 1 (left photo): 513 x 546, corner radius 12 (NOT the usual 20
//     used elsewhere in this build — a genuinely smaller radius, confirmed
//     directly), fill = Image + Linear gradient (69%) overlay.
//   - Frame 22 (text column): 624 Fill x 546 Hug, Gap 24.
//   - Heading ("If You're Operating in Texas Without a Clear Process"): 624
//     Fill x 180 Hug, Plus Jakarta Sans ExtraBold 48px (matches this
//     build's standard "Section H2" size, now directly reconfirmed for this
//     section too). Two-tone: "If You're Operating" / "in Texas " white,
//     "Without" / "a Clear Process" green — line breaks matching Figma's
//     exact 3-line wrap, same manual-<br> technique as every other
//     multi-tone heading in this build.
//   - Subtext: 624 Fill x 50 Hug, Bold 20px, white.
//   - White card ("Without a clear process, practices may:"): 624 Fill x
//     136 Hug, Gap 20 (title-to-row), Padding 30 all sides, corner radius
//     20, fill white.
//   - Icon row inside the card: 564 Fill (= 624 - 2*30, matches the card's
//     padded content width exactly) x 36 Hug, Gap 10.
//   - Each icon+label item: Gap 12 — HORIZONTAL layout (icon beside label),
//     NOT the vertical icon-above-label pattern used in Sections 8/9's
//     icon grids. One item read as "176.5 Fill", but 3 equal Fill children
//     over (564 - 2*10)/3 = 181.33 is the arithmetically clean value for
//     equal distribution — used 181, treating the raw reading as
//     measurement/rounding noise rather than a real inequality between
//     items (Figma's "Fill" sizing on flex siblings distributes evenly
//     unless a per-child weight is set, which isn't exposed/visible here).
//     Label color GREEN (#489737, confirmed via selection-colors panel);
//     icon color is the DISTINCT "Icon Dark Green" (#154E08, also
//     confirmed via selection-colors) — the same custom-SVG-icon color
//     used in Sections 8/9, not the standard brand green.
//   - Closing text: 624 Fill x 40 Hug, Regular 16px, white (confirmed via
//     Typography + Fill panels directly).
//   - Button row: 539 Hug x 44 Hug, Gap 12 (between the two buttons).
//   - Each button: 44 tall, Padding 20 horizontal / 13 vertical, Gap 10
//     (icon-to-text) — matches this build's established pill-button
//     convention (Component Library: "44px tall ... radius 1000px") and
//     the 14px/500 Button Label typography, now directly reconfirmed here
//     (13*2 padding + ~17.6 line-height for 14px/1.26 text ≈ 43.6 ≈ 44,
//     checks out exactly). Primary "Start compliant exams today" = white
//     fill / navy text (contrast button on the dark section, matching the
//     Hero's precedent for dark backgrounds). Secondary "Set up your first
//     Good Faith Exam" = transparent/ghost with white border + white text.
//
// ICONS: resolved. The 3 checklist icons (document, clipboard, gavel/scale)
// were initially Font Awesome stand-ins (fa-file-alt / fa-clipboard-list /
// fa-gavel, same precedent as Sections 5 and 8) since the REST API was
// still quota-blocked. User exported the real icons directly from Figma as
// 48x48 PNGs (2x scale for crispness at this section's 24px render size,
// transparent bg, color baked in as #154E08 Icon Dark Green) and provided
// them directly — same "isolate + export" technique as the photos. Swapped
// each `icon` widget for an `image` widget pointing at the real asset:
// attachment IDs 166 (document), 167 (clipboard), 168 (gavel).
//
// PHOTO: resolved. Group 1's checkmark-row overlays are indeed baked into
// the source image itself (per the layer tree: Group 1 > Frame 25, a flat
// Image+gradient fill with no separate icon children) — confirmed once the
// user isolated Frame 25 and exported it directly from Figma, same
// technique as Section 9's Frame 95 export (revision 5 there). Real asset
// is exactly 513x546, pixel-matched to the target box with no
// cropping/scaling needed. Uploaded as attachment ID 155 (`Frame-25.png`),
// replacing the temporary placeholder (ID 94, How It Works "step3
// documentation" photo).

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY  = '#18314F';
const GREEN = '#489737';
const ICON_GREEN = '#154E08';

const PHOTO_ID  = 155;
const PHOTO_URL = '/wp-content/uploads/2026/07/Frame-25.png';

const ICON_DOC_ID   = 166;
const ICON_DOC_URL  = '/wp-content/uploads/2026/07/checklist-icon.png';
const ICON_CLIP_ID  = 167;
const ICON_CLIP_URL = '/wp-content/uploads/2026/07/clipboard-icon.png';
const ICON_GAVEL_ID  = 168;
const ICON_GAVEL_URL = '/wp-content/uploads/2026/07/gavel-icon.png';

function risk_heading( $title, $size, $weight, $color, $align = 'left' ) {
	return [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $title,
			'header_size' => 'p',
			'title_color' => $color,
			'align' => $align,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => $size ],
			'typography_font_weight' => $weight,
			'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		],
		'elements' => [],
	];
}

function risk_text_wrap( $widget, $width ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => width_px( $width ),
			'width_mobile' => width_px( 280 ),
		] ),
		'elements' => [ $widget ],
	];
}

// --- Left photo ---

$photo = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'width' => width_px( 513 ),
		'width_tablet' => width_px( 513 ),
		'width_mobile' => width_px( 340 ),
	] ), [
		'background_background' => 'classic',
		'background_image' => [ 'url' => PHOTO_URL, 'id' => PHOTO_ID ],
		'background_position' => 'center center',
		'background_size' => 'cover',
		'border_radius' => dim( 12, 'px', true ),
		'min_height' => [ 'unit' => 'px', 'size' => 546 ],
		'min_height_mobile' => [ 'unit' => 'px', 'size' => 400 ],
	] ),
	'elements' => [],
];

// --- Heading + subtext ---

$heading = risk_heading(
	'If You\'re Operating<br>in Texas <span style="color:' . GREEN . '">Without<br>a Clear Process</span>',
	48, '800', '#FFFFFF'
);

$subtext = risk_heading(
	'Even well-run clinics in the aesthetics space can create risk without a structured system.',
	20, '700', '#FFFFFF'
);

// --- White checklist card ---

function risk_checklist_item( $icon_id, $icon_url, $label ) {
	$icon_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'image',
		'settings' => [
			'image' => [ 'url' => $icon_url, 'id' => $icon_id ],
			'image_size' => 'full',
			'width' => [ 'unit' => 'px', 'size' => 24 ],
			'align' => 'center',
			'_flex_size' => 'none',
		],
		'elements' => [],
	];

	$label_widget = risk_heading( $label, 16, '700', GREEN );

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'row', [
			'flex_align_items' => 'center',
			'flex_gap' => gap( 12 ),
			'width' => width_px( 181 ),
			'width_mobile' => width_px( 260 ),
		] ),
		'elements' => [ $icon_widget, risk_text_wrap( $label_widget, 137 ) ],
	];
}

$checklist_title = risk_heading( 'Without a clear process, practices may:', 20, '700', NAVY );

$checklist_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_wrap' => 'nowrap',
		'flex_wrap_mobile' => 'wrap',
		'flex_gap' => gap( 10 ),
		'width' => width_px( 564 ),
		'width_mobile' => width_px( 260 ),
	] ),
	'elements' => [
		risk_checklist_item( ICON_DOC_ID, ICON_DOC_URL, 'Miss documentation requirements' ),
		risk_checklist_item( ICON_CLIP_ID, ICON_CLIP_URL, 'Create inconsistent evaluations' ),
		risk_checklist_item( ICON_GAVEL_ID, ICON_GAVEL_URL, 'Increase compliance exposure' ),
	],
];

$checklist_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => width_px( 624 ),
		'width_mobile' => width_px( 300 ),
		'padding' => dim( 30, 'px', true ),
		'padding_mobile' => dim( 20, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ $checklist_title, $checklist_row ],
];

// --- Closing text ---

$closing_text = risk_heading(
	'GoodFaithExams.com provides a guide for med spas and healthcare businesses to implement a consistent, defensible workflow for good faith exam Texas.',
	16, '400', '#FFFFFF'
);

// --- Buttons ---

function risk_button( $text, $variant ) {
	$settings = [
		'text' => $text,
		'link' => url_link( '#contact' ),
		'size' => 'sm',
		'selected_icon' => [ 'value' => 'fas fa-arrow-right', 'library' => 'fa-solid' ],
		'icon_align' => 'row-reverse',
		'icon_indent' => [ 'unit' => 'px', 'size' => 6 ],
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 14 ],
		'typography_font_weight' => '500',
		'border_radius' => dim( 1000, 'px', true ),
		'text_padding' => dim( [ 13, 20, 13, 20 ], 'px', false ),
		'_flex_size' => 'none',
	];

	if ( $variant === 'primary' ) {
		$settings['background_background'] = 'classic';
		$settings['background_color'] = '#FFFFFF';
		$settings['button_text_color'] = NAVY;
	} else {
		$settings['background_background'] = 'classic';
		$settings['background_color'] = 'transparent';
		$settings['button_text_color'] = '#FFFFFF';
		$settings['border_border'] = 'solid';
		$settings['border_width'] = dim( 1, 'px', true );
		$settings['border_color'] = '#FFFFFF';
	}

	return [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'button',
		'settings' => $settings,
		'elements' => [],
	];
}

$button_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 12 ),
		'width' => width_px( 539 ),
		'width_mobile' => width_px( 300 ),
	] ),
	'elements' => [
		risk_button( 'Start compliant exams today', 'primary' ),
		risk_button( 'Set up your first Good Faith Exam', 'secondary' ),
	],
];

$text_column = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => width_px( 624 ),
		'width_tablet' => width_px( 523 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [
		risk_text_wrap( $heading, 624 ),
		risk_text_wrap( $subtext, 624 ),
		$checklist_card,
		risk_text_wrap( $closing_text, 624 ),
		$button_row,
	],
];

$content_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'flex-start',
		'flex_wrap_tablet' => 'wrap',
		'flex_wrap_mobile' => 'wrap',
		'flex_gap' => gap( 59 ),
		'width' => width_px( 1196 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $photo, $text_column ],
];

// Root: 1440px max-width, padding 106 horizontal / 100 vertical (both
// user-confirmed real specs, not derived). Bottom padding stays at 100 —
// the 98px inter-section gap to the NEXT section (FAQ, not yet built)
// belongs there once measured, not stacked here.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'center',
		'background_background' => 'classic',
		'background_color' => NAVY,
		'padding' => dim( 100, 'px', true ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'risk-without-process' ] ),
	'elements' => [ $content_row ],
];

// Replace if this section already exists, else append after "locations".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'risk-without-process' ) {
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
