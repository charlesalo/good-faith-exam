<?php
// Builds "How It Works" (Figma "Frame 32", node 1:350).
// Run via: studio wp eval-file build-scripts/06-how-it-works.php
// Safe to re-run: replaces the element with _element_id 'how-it-works' if
// present, otherwise appends after "defensible".
//
// SOURCING NOTE: same /nodes rate-limit situation as Section 3 (see the file
// header in 05-defensible.php). This section was built by batch-fetching
// `/v1/images` renders for every node ID from 1:350 (Frame 32 itself) through
// 1:394 (confirmed the end of this subtree — 1:395 renders as a 1440x795
// image, matching Frame 112 "Pricing", the next frame by CREATION order per
// the id table in PROJECT_BRIEF.md, not by page position) in ONE request,
// then reading each returned image's actual pixel dimensions (÷2 for the
// scale=2 export) to reconstruct exact box sizes for every nested element —
// this is real measured data, not the outline-arithmetic inference used in
// Section 3. Confirmed exact matches against the older outline
// (scratchpad/outlines/Frame32.txt) throughout:
//   1:350 = 2880x1500 -> 1440x750 (Frame 32 root, exact)
//   1:356 = 2452x754  -> 1226x377 (Frame 30, the 4-card row)
//   1:357/365/373/381 = 583x754 -> 291.5x377 (each card wrapper)
//   1:358/366/374/382 = 503x350 -> 251.5x175 (each card's photo — these 4
//     were downloaded and visually confirmed as real step photos: intake
//     notes, reviewing a clipboard, check/X decision cards, patient
//     consultation — uploaded as attachment IDs 92-95)
//   1:390 = 1086x88 -> 543x44 (Frame 7, button row, exact)
//   1:391/393 = 508x88/554x88 -> 254x44 / 277x44 (the two buttons, exact)
// From these: card gap = (1226 - 4*291.5) / 3 = 20 (clean). Card horizontal
// padding = (291.5-251.5)/2 = 20 (clean, same unit as the card gap). Card
// vertical: padding-top 20 + image 175 + gap 20 + text-block + variable
// bottom whitespace = 377 total (fixed card height, NOT hug — text-block
// height differs per card title's line count, 122-142, and the leftover
// just becomes bottom whitespace rather than the card growing/shrinking).
// Button gap = 543-254-277 = 12 (exact). Root horizontal padding =
// (1440-1226)/2 = 107 (exact, clean).
//
// UPDATE: root padding/gap were originally estimated (see below) but are now
// confirmed exact via the user's inspector screenshot for Frame 32 itself:
// Padding Top 80 / Right 160 / Bottom 80 / Left 160, Gap 36 (single value,
// applied uniformly between all 3 direct children — header, cards, buttons).
// Root padding was changed from the 64/107/64/107 estimate to 80/160/80/160,
// and gap from 48 to 36.
//
// The 107px horizontal figure from the original estimate was NOT wrong to
// keep, though — it's still used below as the cards_row's own fixed width
// derivation (1226 = 1440 - 2*107) and is left untouched. The two numbers
// don't conflict: Frame 32's real 160px padding applies only to its
// AUTO-LAYOUT-FLOWED children (header_block, button_row — both already
// narrower than the new 1120px content box and centered via
// flex_align_items:'center'); the 4 step cards are Figma children with
// "absolute position" toggled on (evidenced by the layer tree showing them
// as flat siblings under a Flow:Vertical parent despite rendering as a
// horizontal row) — the same bleed-past-padding technique already
// documented for the Hero's Texas graphic in PROJECT_BRIEF Build Notes #16.
// Because cards_row is a fixed 1226px-wide flex child centered via
// align-items on a 1120px content box, it overflows the (new, larger)
// padding evenly on both sides by (1226-1120)/2=53px — reproducing that same
// intentional bleed rather than fighting it. No change needed to cards_row,
// step_card(), or button_row.
//
// Originally-estimated values (now superseded): padding-top/bottom 64, gap
// 48 uniform — picked to land close to the target 750px total height, not
// read from Figma.
//
// Frame 32 has its own explicit #FFFFFF fill (confirmed in the outline),
// so this section is WHITE, unlike Sections 2-3's shared canvas gray.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY  = '#18314F';
const GREEN = '#489737';
const GRAY  = '#282828';
const CARD_BG = '#F6F5F3';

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

// --- Header block ---

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'How <span style="color:' . GREEN . '">It Works</span>',
		'header_size' => 'h2',
		'title_color' => NAVY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 48 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		'align' => 'center',
	],
	'elements' => [],
];

$subtext = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Our system is designed to be simple and repeatable across all locations.',
		'header_size' => 'p',
		'title_color' => GRAY,
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
		'typography_font_weight' => '400',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		'align' => 'center',
	],
	'elements' => [],
];

$header_block = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 12 ),
		'width' => [ 'unit' => 'px', 'size' => 1120 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ text_wrap( $heading, 1120 ), text_wrap( $subtext, 672 ) ],
];

// --- Step cards ---

function step_card( $attachment_id, $number, $title, $body ) {
	$badge = [
		'id' => eid(),
		'elType' => 'container',
		'settings' => array_merge( flex_container( 'row', [
			'width' => [ 'unit' => 'px', 'size' => 30 ],
			'height' => [ 'unit' => 'px', 'size' => 30 ],
			'flex_justify_content' => 'center',
			'flex_align_items' => 'center',
			'_flex_size' => 'none',
		] ), [
			'background_background' => 'classic',
			'background_color' => NAVY,
			'border_radius' => dim( 100, 'px', true ),
		] ),
		'elements' => [ [
			'id' => eid(),
			'elType' => 'widget',
			'widgetType' => 'heading',
			'settings' => [
				'title' => (string) $number,
				'header_size' => 'span',
				'title_color' => '#FFFFFF',
				'typography_typography' => 'custom',
				'typography_font_family' => 'Plus Jakarta Sans',
				'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
				'typography_font_weight' => '700',
				// Line-height pinned to the circle's own height (30px) so the
				// number's line box exactly overlaps the flex-centered circle
				// instead of inheriting a taller default line-height, which was
				// pushing the glyph visibly off-center.
				'typography_line_height' => [ 'unit' => 'px', 'size' => 30 ],
				'align' => 'center',
			],
			'elements' => [],
		] ],
	];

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
			'typography_font_size' => [ 'unit' => 'px', 'size' => 20 ],
			'typography_font_weight' => '700',
			'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		],
		'elements' => [],
	];

	$badge_row = [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'row', [
			'flex_align_items' => 'center',
			'flex_gap' => gap( 12 ),
			'width' => [ 'unit' => 'px', 'size' => 251.5 ],
		] ),
		'elements' => [ $badge, [
			'id' => eid(),
			'elType' => 'container',
			'settings' => flex_container( 'column', [
				// Widened from 200 -> 209.5 (251.5 - 30 badge - 12 gap) so the
				// manual <br> breaks in $title below land where Figma has them
				// without an unwanted extra auto-wrap on top.
				'width' => [ 'unit' => 'px', 'size' => 209.5 ],
			] ),
			'elements' => [ $title_widget ],
		] ],
	];

	$body_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $body,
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

	$text_block = [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'flex_gap' => gap( 20 ),
			'width' => [ 'unit' => 'px', 'size' => 251.5 ],
		] ),
		'elements' => [ $badge_row, text_wrap( $body_widget, 251.5 ) ],
	];

	$image = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'image',
		'settings' => [
			'image' => [ 'url' => wp_get_attachment_url( $attachment_id ), 'id' => $attachment_id ],
			'image_size' => 'full',
			'width' => [ 'unit' => 'px', 'size' => 251.5 ],
			'height' => [ 'unit' => 'px', 'size' => 175 ],
			'object-fit' => 'cover',
			'image_border_radius' => dim( 12, 'px', true ),
			'_flex_size' => 'none',
		],
		'elements' => [],
	];

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => array_merge( flex_container( 'column', [
			'flex_align_items' => 'flex-start',
			'flex_gap' => gap( 20 ),
			'width' => [ 'unit' => 'px', 'size' => 291.5 ],
			'width_mobile' => [ 'unit' => 'px', 'size' => 300 ],
			'height' => [ 'unit' => 'px', 'size' => 377 ],
			'padding' => dim( 20, 'px', true ),
		] ), [
			'background_background' => 'classic',
			'background_color' => CARD_BG,
			'border_radius' => dim( 12, 'px', true ),
		] ),
		'elements' => [ $image, $text_block ],
	];
}

$cards_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_justify_content' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 20 ),
		'width' => [ 'unit' => 'px', 'size' => 1226 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	// Titles use manual <br> breaks matching Figma's exact line breaks
	// (confirmed from the user's screenshot) rather than relying on natural
	// wrapping at the container's width — same precedent as the Hero
	// heading and this section's own "How <span>It Works</span>" H2.
	'elements' => [
		step_card( 92, 1, 'Structured<br>Patient Intake', 'Patients complete intake forms capturing their medical history and relevant health details for evaluation.' ),
		step_card( 93, 2, 'Provider Evaluation', 'A licensed provider performs the good faith exam Texas via secure telemedicine when appropriate, ensuring treatments are safe.' ),
		step_card( 94, 3, 'Documented Medical<br>Decision', 'The medical provider documents the evaluation and determines whether care is appropriate.' ),
		step_card( 95, 4, 'Your Practice Moves<br>Forward', 'Your team operates with consistency, documentation, and compliance med spa Texas standards in place.' ),
	],
];

$button_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_justify_content' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 12 ),
	] ),
	'elements' => [
		cta_button( 'Start compliant exams today', true ),
		cta_button( 'Set up your first Good Faith Exam', false ),
	],
];

// Root: padding 80/160/80/160 and gap 36, confirmed exact from the Figma
// inspector — see file header comment for why 107px still governs
// cards_row's own width independently of this padding.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 36 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'padding' => dim( [ 80, 160, 80, 160 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'how-it-works' ] ),
	'elements' => [ $header_block, $cards_row, $button_row ],
];

// Replace if this section already exists, else append after "defensible".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'how-it-works' ) {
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
