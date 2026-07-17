<?php
// Builds "Locations Across Texas" (Figma "Frame 114", node 1:883).
// Run via: studio wp eval-file build-scripts/11-locations.php
// Safe to re-run: replaces the element with _element_id 'locations' if
// present, otherwise appends after "who-we-serve".
//
// SOURCING: built entirely from the user's direct Figma inspector
// screenshots (8 total) — both /nodes and /images still rate-limited
// (confirmed again at the start of this session: /v1/me succeeds instantly,
// /v1/files/{key}/nodes and /v1/images both still 429).
//
// Real values read directly (not derived):
//   - Frame 114 root: Position X=108,Y=6576, 1225 Fixed x 578 Hug, Gap 60,
//     padding 0. Right margin = 1440-108-1225=107, so root padding is
//     asymmetric 108 left / 107 right (same pattern as Section 2's Frame 99).
//   - Inter-section gap: computed via subtraction against Section 8's own
//     documented Figma position (10-who-we-serve.php: Frame 113 at Y=5853,
//     1436 Hug x 626 Hug -> bottom = 5853+626 = 6479). Frame 114 top (6576)
//     minus that = 97px, which is the empty CANVAS space between the two
//     frames' own bounding boxes — distinct from either frame's own internal
//     padding. First pass wrongly treated this as interchangeable with
//     Section 8's own bottom padding and overwrote Section 8's real,
//     directly-confirmed value (100, reconfirmed via a screenshot of Frame
//     113's own Padding control) with the computed 97 — a genuine mistake,
//     caught and reverted by the user. The two numbers are NOT the same
//     thing and both apply independently: Section 8's bottom padding stays
//     at its own real spec (100, renders in Section 8's own white), and the
//     97px external gap belongs on THIS section's top padding instead,
//     because the canvas color showing through that gap is #F6F5F3 (this
//     section's own real fill — see below), not white. Putting the gap on
//     Section 8 instead would have rendered it the wrong color.
//   - Root fill: initially guessed #FFFFFF from the screenshot's visual
//     appearance, but user-corrected to #F6F5F3 (the shared canvas gray used
//     throughout this build wherever a frame has no fill of its own) — an
//     easy mistake to repeat, since gray-on-white screenshots at reduced
//     zoom read as visually indistinguishable from white (this exact
//     confusion already happened once before, in Section 2/Frame 99).
//   - Frame 22 (left column): Position X=0,Y=0 relative to root, 523 Fixed x
//     578 Hug, Gap 24, padding 0.
//   - Frame 15 ("Major Metro Areas" card): Position X=0,Y=144 relative to
//     Frame 22, 523 Fill x 205 Hug, Gap 20, padding 30 all sides, corner
//     radius 20, fill white.
//   - Frame 95 (right column/photo container): 642 Fill x 578 Fill, Gap 10,
//     padding 30 all sides, corner radius 20, fill = Image (100%) + a Linear
//     gradient overlay (69%) for legibility.
//
// NOT directly confirmed / derived or assumed this pass (flagged, revisit if
// API access returns):
//   - Frame 16 ("Regional Coverage" card): assumed identical structure to
//     Frame 15 (523 Fill width, padding 30, gap 20, radius 20, white fill) by
//     visual symmetry — not independently measured. Height left as Hug
//     (content-driven), not hardcoded, since its 5 list lines are longer than
//     Metro's and would visually mismatch a copied fixed height.
//   - Frame 14 ("We support:" card) exact width read as "522" off the
//     inspector, but 642-2*30(Frame 95 padding)=582 is the arithmetically
//     clean number for a Fill child — used 582, treating "522" as a likely
//     misread digit (5 vs 8). CONFIRMED CORRECT by a follow-up dedicated
//     inspector screenshot of Frame 14 itself: W 582 Fill x H 256 Hug, Gap
//     20, Padding 30 all sides — updated from the earlier guessed
//     padding/gap of 24/24 to the real 30/20. Fill (translucent white +
//     backdrop blur, per that same screenshot: "FFFFFF 80%" + a "Background
//     blur" effect toggle) still approximated as
//     background_color: rgba(255,255,255,0.8) with no blur — Elementor
//     v4.1.5's container background control doesn't appear to expose a
//     backdrop-blur equivalent; skipped rather than faked.
//   - Frame 14's vertical position within Frame 95: inspector read "Y=78",
//     but that would place the card in the photo's upper third, which
//     contradicts the visual mockup (card clearly sits in the lower half,
//     with photo/lanyard visible below it). Built instead with
//     flex_justify_content:'flex-end' on Frame 95 to bottom-anchor the card
//     programmatically rather than trust the likely-misread Y. Revisit if a
//     clearer screenshot of just Frame 14's position becomes available.
//   - The 3-item icon row (Frame 50: "Texas telemedicine GFE workflows" /
//     "Texas med spa compliance across locations" / "Consistent exam process
//     regardless of geography") — gap 10, using the SAME "Icon + Label Grid
//     Item" component pattern as Section 8's icon grid (PROJECT_BRIEF's
//     component table already lists Frame 114 as using this pattern) —
//     green fa-check-circle icon + 20px/800/green centered label.
//   - CORRECTED (user feedback + a dedicated inspector screenshot of Frame
//     50 itself): row width is 522 Fill, NOT 582 — 582 is $support_card's
//     OWN outer width; using that same value for the row inside it made the
//     row's edges flush with the card's outer edge, silently canceling out
//     the card's real 30px left/right padding (no visible breathing room on
//     either side). 522 = 582 - 2*30, i.e. the row fills the card's PADDED
//     content box, not its outer box. Each item's width recomputed
//     accordingly: (522 - 2*10 gap)/3 = 167.33 -> 167 (was wrongly 187,
//     computed from the incorrect 582). Icon size also corrected 28 -> 36
//     per a dedicated screenshot of one icon's own frame (28 had been
//     carried over from Section 5's checklist precedent, never actually
//     confirmed for this section).
//   - H2 size (48px/800, standard "Section H2"), card title size (20px/700,
//     "Body Lead"), bullet list size (16px/400) matched to established site
//     conventions, not independently re-measured this pass. Bullet list
//     COLOR was initially guessed NAVY (matching the card title above it)
//     but user-corrected to GREEN (#489737) — card titles stay navy, only
//     the list items below them are green.
//
// PHOTO: real Frame 95 background photo (nurse reviewing a tablet) couldn't
// be exported via the API (rate-limited), so the user manually exported it
// from Figma's UI and provided the file directly, same workflow as Sections
// 6 and 7's photos. Source file is only 416x416 — noticeably lower
// resolution than this build's other exported photos.
//   - First pass used the raw 416x416 file with `background-size:cover`,
//     which shows the ENTIRE source image letterboxed into the 642x578 box
//     — including a blank ceiling/window strip at the top that Figma's own
//     crop excludes entirely. Fixed by cropping the top/left margin
//     (`crop((15, 55, 416, 416))` -> 401x361, attachment ID 144). Still not
//     tight enough — see next point.
//   - **Second pass (user re-flagged with a fresh screenshot)**: even after
//     the crop above, the container still showed too much of the whole
//     photo (both background people clearly visible) vs. Figma's actual
//     crop, which is zoomed in tightly on just the nurse's shoulder-to-hands
//     with her face barely in frame. Also discovered mid-fix: the source
//     PNG's OPAQUE content is only a 416x220 band (`y:[98,318]` — confirmed
//     via `img.split()[-1].getbbox()`); everything outside that is fully
//     transparent, not blank photo, which is why earlier crop attempts kept
//     landing wrong (they assumed a full 416x416 photo). Solved by
//     landmark-matching instead of guessing: pixel-scanned the tablet's dark
//     rectangle in both the source photo and a screenshot of the Figma
//     target to get exact corner coordinates in each, derived the
//     screenshot-px-per-source-px scale factor from that, solved for the
//     implied crop rectangle, then refined once more by eye (the pure
//     landmark math put the crop ~25-30px too high, still showing her full
//     face) to land on `crop((165, 165, 335, 318))` -> 170x153, aspect 1.111
//     (matches the box's own 642/578=1.1107). Uploaded as attachment ID 147
//     (`locations_photo_v6.png`), replacing ID 144, which itself had
//     replaced ID 141 (uncropped) and ID 121 (original About Us
//     placeholder).
//   - **Third pass, resolved**: user deleted everything in Frame 95 except
//     the image itself and exported it directly from Figma — a proper
//     642x578 PNG (exactly matching the target box, no scaling needed),
//     sidestepping the landmark-matching approximation above entirely and
//     fixing the softness it caused (native resolution now, not a ~3.8x
//     upscale of a tiny crop). Uploaded as attachment ID 149
//     (`Frame-95.png`), replacing ID 147. This is the final, pixel-exact
//     asset — no further cropping needed.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY  = '#18314F';
const GREEN = '#489737';

const PHOTO_ID  = 149;
const PHOTO_URL = '/wp-content/uploads/2026/07/Frame-95.png';

function loc_text_wrap( $widget, $width, $mobile_width = null ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => width_px( $width ),
			'width_mobile' => width_px( $mobile_width ?? $width ),
		] ),
		'elements' => [ $widget ],
	];
}

function loc_heading( $title, $size = 20, $weight = '700', $color = NAVY, $align = 'left' ) {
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

// --- Info card (Major Metro Areas / Regional Coverage) ---

function info_card( $title, $items ) {
	$title_widget = loc_heading( $title, 20, '700', NAVY );
	$list_widget  = loc_heading( implode( '<br>', array_map( fn( $i ) => "• $i", $items ) ), 16, '400', GREEN );

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => array_merge( flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'flex_gap' => gap( 20 ),
			'width' => width_px( 523 ),
			'width_mobile' => width_px( 320 ),
			'padding' => dim( 30, 'px', true ),
		] ), [
			'background_background' => 'classic',
			'background_color' => '#FFFFFF',
			'border_radius' => dim( 20, 'px', true ),
		] ),
		'elements' => [ loc_text_wrap( $title_widget, 463, 260 ), loc_text_wrap( $list_widget, 463, 260 ) ],
	];
}

$metro_card = info_card( 'Major Metro Areas', [
	'Dallas–Fort Worth', 'Houston', 'Austin', 'San Antonio', 'El Paso',
] );

$regional_card = info_card( 'Regional Coverage', [
	'Central Texas: Waco, Temple, Killeen',
	'East Texas: Tyler, Longview',
	'West Texas: Lubbock, Midland, Odessa',
	'South Texas: Corpus Christi, McAllen',
	'North Texas: Wichita Falls, Abilene',
] );

$heading = loc_heading(
	'<span style="color:' . NAVY . '">Good Faith Exams</span><br><span style="color:' . GREEN . '">Across Texas</span>',
	48, '800', NAVY
);

$left_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => width_px( 523 ),
		'width_tablet' => width_px( 523 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ loc_text_wrap( $heading, 523, 340 ), $metro_card, $regional_card ],
];

// --- "We support:" icon row (same pattern as Section 8's icon grid) ---

function support_item( $label ) {
	$icon_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'icon',
		'settings' => [
			'selected_icon' => [ 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ],
			'view' => 'default',
			'primary_color' => GREEN,
			'size' => [ 'unit' => 'px', 'size' => 36 ],
			'align' => 'center',
			'_flex_size' => 'none',
		],
		'elements' => [],
	];

	$label_widget = loc_heading( $label, 20, '800', GREEN, 'center' );

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'center',
			'flex_gap' => gap( 12 ),
			'width' => width_px( 167 ),
			'width_mobile' => width_px( 220 ),
		] ),
		'elements' => [ $icon_widget, $label_widget ],
	];
}

$support_title = loc_heading( 'We support:', 24, '800', NAVY, 'center' );

$support_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_wrap' => 'nowrap',
		'flex_justify_content' => 'center',
		'flex_wrap_mobile' => 'wrap',
		'flex_gap' => gap( 10 ),
		'width' => width_px( 522 ),
		'width_mobile' => width_px( 240 ),
	] ),
	'elements' => [
		support_item( 'Texas telemedicine GFE workflows' ),
		support_item( 'Texas med spa compliance across locations' ),
		support_item( 'Consistent exam process regardless of geography' ),
	],
];

$support_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 20 ),
		'width' => width_px( 582 ),
		'width_mobile' => width_px( 300 ),
		'padding' => dim( 30, 'px', true ),
		'padding_mobile' => dim( 16, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => 'rgba(255,255,255,0.8)',
		'border_radius' => dim( 20, 'px', true ),
		// Must outrank $photo_bg's z_index (1) — a positioned descendant with
		// z-index:auto (Elementor's default for every .e-con, see Build Notes
		// #19) paints BEFORE any sibling with a positive z-index, regardless
		// of DOM order, so without this support_card would render UNDER the
		// photo layer instead of over it.
		'z_index' => 2,
	] ),
	'elements' => [ $support_title, $support_row ],
];

// Full-bleed photo layer: MUST carry no padding of its own, or Elementor
// insets the background image by the padding amount (renders inside the
// padding box, not the full border box), revealing the section's own gray
// background around the edges — the "object-fit: contain"-looking bug this
// fixes. Kept as a separate absolutely-positioned layer behind support_card
// rather than a shared element with padding, same "wrap + position absolute
// for full-bleed content" pattern used for the Hero's Texas graphic (see
// Container Build Notes #16/18 in PROJECT_BRIEF.md).
$photo_bg = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'width' => width_px( 642 ),
		'width_tablet' => width_px( 523 ),
		'width_mobile' => width_px( 340 ),
	] ), [
		'position' => 'absolute',
		'_offset_orientation_h' => 'start',
		'_offset_x' => 0,
		'_offset_orientation_v' => 'start',
		'_offset_y' => 0,
		'z_index' => 1,
		'background_background' => 'classic',
		'background_image' => [ 'url' => PHOTO_URL, 'id' => PHOTO_ID ],
		'background_position' => 'center center',
		'background_size' => 'cover',
		'border_radius' => dim( 20, 'px', true ),
		'min_height' => [ 'unit' => 'px', 'size' => 578 ],
		'min_height_mobile' => [ 'unit' => 'px', 'size' => 400 ],
	] ),
	'elements' => [],
];

$right_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_justify_content' => 'flex-end',
		'flex_align_items' => 'center',
		'width' => width_px( 642 ),
		'width_tablet' => width_px( 523 ),
		'width_mobile' => width_px( 340 ),
		'padding' => dim( 30, 'px', true ),
		'padding_mobile' => dim( 16, 'px', true ),
		'_flex_size_mobile' => 'none',
	] ), [
		'min_height' => [ 'unit' => 'px', 'size' => 578 ],
		'min_height_mobile' => [ 'unit' => 'px', 'size' => 400 ],
	] ),
	'elements' => [ $photo_bg, $support_card ],
];

$content_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'flex-start',
		'flex_wrap_tablet' => 'wrap',
		'flex_wrap_mobile' => 'wrap',
		'flex_gap' => gap( 60 ),
		'width' => width_px( 1225 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $left_col, $right_col ],
];

// Root: 1440px max-width, asymmetric padding (108 left / 107 right — matches
// Frame 114's exact X position and width against the 1440 canvas). Top
// padding 97 is the real measured inter-section gap (see header comment).
// Bottom padding 98 (was a 0 placeholder) — the real Section 9->10 gap,
// confirmed once Section 10 ("Risk Without Process") was built: Frame 106
// top Y=7252 minus this section's own bottom (6576+578=7154) = 98. Belongs
// here (not on Section 10's top padding) per this build's established
// convention — see 12-risk-without-process.php's header comment for the
// full reasoning (this section's #F6F5F3 gray is what actually shows
// through that gap, not Section 10's navy).
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'center',
		'background_background' => 'classic',
		'background_color' => '#F6F5F3',
		'padding' => dim( [ 97, 107, 98, 108 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'locations' ] ),
	'elements' => [ $content_row ],
];

// Replace if this section already exists, else append after "who-we-serve".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'locations' ) {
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
