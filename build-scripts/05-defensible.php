<?php
// Builds "What Makes a Good Faith Exam Defensible?" (Figma "Frame 54", node 1:336).
// Run via: studio wp eval-file build-scripts/05-defensible.php
// Safe to re-run: replaces the element with _element_id 'defensible' if
// present, otherwise appends after "why-matters".
//
// SOURCING NOTE: Figma's /v1/files/{key}/nodes endpoint (the one that returns
// full node trees with absoluteBoundingBox/padding/itemSpacing) has been
// persistently rate-limited (429) across two different personal access
// tokens, so this section was NOT built from a raw node dump like Sections
// 1-2 were. Instead it combines:
//   1. Exact values read directly from the user's Figma inspector panel
//      screenshot: Frame 54 position X=106 Y=2098, size 1228x454 (Hug
//      height), gap=40, padding=0.
//   2. The /v1/images export endpoint, which was NOT rate-limited (it's a
//      cheap endpoint, separate quota from /nodes) — used to fetch the
//      actual photo (node 1:337, confirmed correct by its exported pixel
//      size 1188x908 = 594x454 at scale 2, matching Rectangle 1 exactly).
//   3. A pre-existing Phase 2 structural outline (scratchpad/outlines/
//      Frame54.txt) giving child box WIDTHxHEIGHT (but not positions,
//      padding, or gaps) for every nested frame.
//   4. Padding/gap values NOT directly available from any of the above were
//      derived by arithmetic from (1)+(3)'s known box sizes, not guessed
//      blind — e.g. Frame 15's 534x140 box containing a 474x80 child on
//      all four sides implies EXACTLY 30px padding (534-2*30=474,
//      140-2*30=80, both exact). That same 30px recurs for Frame 14's own
//      594->534 width reduction, so it's used for Frame 14's padding too.
//      Frame 98's 330 height split into a 170 title block + 140 checklist
//      card leaves exactly 20px for the gap between them. These are
//      confirmed-by-arithmetic, not aesthetic guesses — but unlike
//      Sections 1-2, they were not read as an explicit `itemSpacing`/
//      `paddingX` field from Figma, so if a fresh /nodes read ever becomes
//      possible for 1:336, it's worth re-verifying these specific numbers.
//   5. The checklist itself has NO icon/vector children in the outline —
//      just one TEXT node containing all 4 lines (confirmed: 4 lines *
//      16px * 1.26 line-height = 80.6px, matching Frame 24's 80px box
//      almost exactly with ~zero extra gap between lines) — so it's built
//      as a single text widget with literal "•" bullets, not 4 separate
//      icon+text rows like the Component Library's "Checklist Item"
//      pattern elsewhere in the design.
//
// Inter-section gap: Section 2 (Frame 99) ends at 1396+582=1978. Frame 54
// starts at 2098. Gap = 120px — modeled as Section 3's top padding (gray
// bg), same convention as the Section 1->2 gap fix. Frame 54 also has no
// fill of its own (confirmed in PROJECT_BRIEF Phase 5 notes), so it shows
// the same #F6F5F3 canvas color as Section 2 — meaning Sections 2 and 3
// visually blend into one continuous gray field with just extra breathing
// room between their content rows, not a visible seam.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY  = '#18314F';
const GREEN = '#489737';
const GRAY  = '#282828';

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'What Makes a Good Faith Exam <span style="color:' . GREEN . '">Defensible?</span>',
		'header_size' => 'h3',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 40 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 26 ],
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
		'title' => 'A defensible good faith exam comes down to clarity and accountability.',
		'header_size' => 'p',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
		'typography_font_weight' => '700',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$checklist_text = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => '• The evaluation is performed by a licensed provider<br>• The decision reflects real clinical judgment<br>• The documentation supports how that decision was made<br>• The process aligns with Texas law and expected standards',
		'header_size' => 'p',
		'title_color' => GREEN,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
		'typography_font_weight' => '700',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

$closing_text = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'When those elements are in place, practices can operate with confidence and maintain consistent compliance.',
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

// Same wrap-per-widget pattern as Sections 1-2 — a container's own `width`
// reliably constrains it; a bare widget does not.
function text_wrap( $widget, $width = 534 ) {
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

// Frame 123: title + subtext, 534x170, gap ~20 (170 - (40*1.26*2 + 20*1.26*2) ≈ 19, rounded).
$title_block = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => [ 'unit' => 'px', 'size' => 534 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
	] ),
	'elements' => [ text_wrap( $heading ), text_wrap( $subtext ) ],
];

// Frame 15: checklist card, 534x140, bg #EEFFEA, radius 20. Padding derived
// as exactly 30px on every side (534-2*30=474, 140-2*30=80 — both match the
// inner Frame 24 box exactly).
$checklist_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'width' => [ 'unit' => 'px', 'size' => 534 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
		'padding' => dim( 30, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => '#EEFFEA',
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ text_wrap( $checklist_text, 474 ) ],
];

// Frame 98: title block + checklist card, 534x330, gap 20 (330-170-140=20).
$inner_stack = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => [ 'unit' => 'px', 'size' => 534 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
	] ),
	'elements' => [ $title_block, $checklist_card ],
];

// Frame 14: white card, 594x454, radius 20. Padding derived as 30px on every
// side (594-2*30=534, matching Frame 98's width exactly). Gap between
// Frame 98 (330) and the closing paragraph derived as 24px (matches the
// same 24px text-block gap used throughout Sections 1-2): 454 = 30(top) +
// 330 (Frame 98) + 24 (gap) + ~40 (2-line closing text @16px/1.26) + 30(bottom).
$white_card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => [ 'unit' => 'px', 'size' => 594 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( 30, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_radius' => dim( 20, 'px', true ),
		'_flex_size' => 'none',
	] ),
	'elements' => [ $inner_stack, text_wrap( $closing_text ) ],
];

$image_col = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'image',
	'settings' => [
		'image' => [ 'url' => home_url( '/wp-content/uploads/2026/07/frame54_photo.png' ), 'id' => 75 ],
		'image_size' => 'full',
		'width' => [ 'unit' => 'px', 'size' => 594 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'height' => [ 'unit' => 'px', 'size' => 454 ],
		'height_tablet' => [ 'unit' => 'px', 'size' => 380 ],
		'height_mobile' => [ 'unit' => 'px', 'size' => 260 ],
		'object-fit' => 'cover',
		'image_border_radius' => dim( 20, 'px', true ),
		'_flex_size' => 'none',
	],
	'elements' => [],
];

// Frame 54 root: 1228x454 (Hug height), gap=40, padding=0 — all read directly
// from the Figma inspector panel screenshot, not derived. Position X=106
// Y=2098 confirmed the same way. Section's own horizontal padding therefore
// 106/106 (1440-106-1228=106, symmetric — unlike Section 2's 108/107).
// Top padding 120 = inter-frame gap to Section 2 (see file header comment).
// Bottom padding 120 = inter-frame gap to Section 4 (Frame 32 "How It
// Works"), confirmed the same way via the user's inspector screenshot:
// Frame 54 ends at 2098+454=2552, Frame 32 starts at 2672 -> gap=120,
// identical size to the Section 2->3 gap above. Modeled as Section 3's
// bottom padding (not Section 4's top) since Frame 54 has no fill of its
// own and shows the shared #F6F5F3 canvas, while Frame 32 has an explicit
// #FFFFFF fill — the gray gap belongs to the gray side.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', array_merge( [
		'flex_justify_content' => 'center',
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 40 ),
		'background_background' => 'classic',
		'background_color' => '#F6F5F3',
		'padding' => dim( [ 120, 106, 120, 106 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'defensible' ] ),
	'elements' => [ $image_col, $white_card ],
];

// Replace if this section already exists, else append after "why-matters".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'defensible' ) {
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
