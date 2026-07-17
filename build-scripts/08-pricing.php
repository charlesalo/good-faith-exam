<?php
// Builds "Transparent Pricing — $27.99 Per Exam" (Figma "Frame 112", node 1:395).
// Run via: studio wp eval-file build-scripts/08-pricing.php
// Safe to re-run: replaces the element with _element_id 'pricing' if
// present, otherwise appends after "who-this-is-for".
//
// SOURCING NOTE: both /v1/files/{key}/nodes and /v1/images were still
// rate-limited when this section was built, so — same as Sections 3/5 —
// it's built from the user's direct Figma inspector screenshots rather than
// the API. Three nested frames were read directly (not derived):
//   - Rectangle 1 (photo): 594x635 Fill, corner radius 20.
//   - Frame 14 (the gray card): Position X=634 (i.e. 594+40 gap past the
//     photo) relative to its parent row, 594x635 Fill, Flow vertical, gap
//     24, padding 30 all sides, bg #F6F5F3 (confirmed directly, matches the
//     PROJECT_BRIEF design-spec table's "pricing card" gray), radius 20.
//   - The inner light-blue panel (nested in Frame 14): Position X=30,Y=154
//     (i.e. flush with the card's own 30px padding), 534 Fill x 319 Hug,
//     gap 36, padding 30 all sides, bg #F2F8FF (confirmed directly, matches
//     the design-spec table's "pricing card inner panel" light blue).
//   - Frame 112 root itself (read in an earlier turn, building Section 5):
//     Position X=0,Y=4020, 1440 Fixed x 795 Hug, Flow vertical, gap 36,
//     padding 160 horizontal / 80 vertical.
//
// STRUCTURE INFERENCE: the photo and card share identical Position math
// (594 wide each, card starts exactly at 594+40), so both are children of
// one row frame (referred to here as Frame 104 per the layers panel) with
// Hug width 594+40+594=1228 — this is WIDER than Frame 112's own padded
// content box (1440-2*160=1120), so — same bleed-past-padding pattern
// already confirmed for Section 4's card row (PROJECT_BRIEF Section 4
// revision notes) — the row is centered via flex_align_items and simply
// overflows the stated padding evenly on both sides (54px each) rather than
// being constrained by it. Root's own padding is otherwise applied as read.
//
// Root background: not directly read from a Fill panel in this pass (none
// of the 3 screenshots selected Frame 112 itself), but inferred white from
// the visual screenshot showing a clean color change exactly at Frame 112's
// Y=4020 boundary (Section 5's own gray canvas ends there, not continuing
// through) — consistent with white backgrounds on this section and Section
// 4 both being explicit fills rather than canvas gray. Flag for direct
// confirmation if /nodes access returns.
//
// IMAGE: Figma's images export endpoint was rate-limited, so the real photo
// couldn't be pulled via the API. User manually exported it from Figma's own
// UI instead (Rectangle 1's Export panel) and provided the file directly —
// confirmed as the correct, already-cropped asset by its exact pixel size
// (594x635, matching this section's real measured dimensions precisely, not
// just close). Uploaded as attachment ID 111.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY      = '#18314F';
const GREEN     = '#489737';
const GRAY      = '#282828';
const CARD_BG   = '#F6F5F3';
const PANEL_BG  = '#F2F8FF';

// Real Rectangle 1 export, manually provided by the user (see file header).
const PHOTO_IMAGE_ID = 111;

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

// Green check + navy bold text row, same stencil-icon technique as Sections
// 3/5's positive checklist items (safe here too: the icon's cutout reveals
// the near-white #F2F8FF panel behind it, not a stark color like the navy
// card that needed the two-layer fix in Section 5).
// Figma's real per-item row height is confirmed exact at 28px (via the
// user's inspector screenshot of a single item row: "$row_width Fill x 28
// Hug"). Getting the BROWSER to actually render 28px took some digging:
// Elementor's `.elementor-icon` div is `display:inline-block` with
// `line-height:1`, which reserves the classic CSS "descender gap" below
// inline-block elements — measured at a consistent ~8px extra regardless of
// the icon's `size` setting (24px measured as 32px actual, 28px as 36px
// actual). There's no exposed Elementor control for the underlying
// `vertical-align` that would fix this directly, and `min_height` on a
// wrapping container doesn't help either since it's a floor, not a cap —
// content taller than the floor still wins.
// Shrinking `size` down compensates only up to a point: at 20px the row
// still lands close to the 28px target, but at 16px the result was
// IDENTICAL to 20px, proving text (18px * 1.26 line-height = 22.68) had
// already become the taller, limiting sibling — shrinking the icon further
// stopped helping and would just make the checkmark visually undersized
// next to Figma's reference. Settled on `size:20` as the practical floor;
// the resulting panel renders a few percent taller than Figma's exact
// number (see the section-root comment below), accepted as a minor
// Elementor rendering-fidelity gap rather than a real structural bug.
function checklist_item( $text, $row_width ) {
	$icon_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'icon',
		'settings' => [
			'selected_icon' => [ 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ],
			'view' => 'default',
			'primary_color' => GREEN,
			'size' => [ 'unit' => 'px', 'size' => 20 ],
			'_flex_size' => 'none',
		],
		'elements' => [],
	];

	// Fixed-size flex wrapper around the icon (same technique as Section 4's
	// numbered badges and Section 5's two-layer X icon). REAL BUG FOUND AND
	// FIXED HERE: a plain `'height'` key on a container settings array is
	// SILENTLY IGNORED — confirmed by reading Elementor's own
	// includes/elements/container.php, which registers this control as
	// `min_height`, not `height` (checked against the generated CSS too: a
	// `--width:28px` custom property was present, but no `--height` property
	// at all). This equally affects Section 4's badge circles (`'height' =>
	// 30`) — they only look correct by coincidence, because a single-digit
	// heading naturally Hugs to close to 30px on its own, not because the
	// height was actually being enforced. Using `min_height` here instead.
	$icon_box = [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'row', [
			'width' => [ 'unit' => 'px', 'size' => 28 ],
			'min_height' => [ 'unit' => 'px', 'size' => 28 ],
			'flex_justify_content' => 'center',
			'flex_align_items' => 'center',
			'_flex_size' => 'none',
		] ),
		'elements' => [ $icon_widget ],
	];

	$text_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $text,
			'header_size' => 'p',
			'title_color' => NAVY,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => 18 ],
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
		'elements' => [ $icon_box, text_wrap( $text_widget, $row_width - 28 - 12 ) ],
	];
}

// --- Photo (Rectangle 1, 594x635 in Figma, radius 20) ---
//
// Figma's 635 is the row's Hug height driven by the card's content, with
// BOTH children set to "Fill" cross-axis sizing — i.e. the photo doesn't
// have its own independent 635px height, it stretches to match whatever
// height the card ends up needing. A hardcoded 635px here fell out of sync
// the moment the card's real (non-estimated) text pushed its Hug height
// past that number, leaving the photo visibly shorter than the card. Fixed
// by using height:100% + $row's flex_align_items:'stretch' so the photo
// always matches the card's actual rendered height instead of a stale
// estimate.
$photo = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'image',
	'settings' => [
		'image' => [ 'url' => wp_get_attachment_url( PHOTO_IMAGE_ID ), 'id' => PHOTO_IMAGE_ID ],
		'image_size' => 'full',
		'width' => [ 'unit' => 'px', 'size' => 594 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'height' => [ 'unit' => '%', 'size' => 100 ],
		'height_tablet' => [ 'unit' => 'px', 'size' => 480 ],
		'height_mobile' => [ 'unit' => 'px', 'size' => 300 ],
		'object-fit' => 'cover',
		'image_border_radius' => dim( 20, 'px', true ),
		'_flex_size' => 'none',
	],
	'elements' => [],
];

// --- Card (Frame 14, 594x635, #F6F5F3, padding 30, gap 24, radius 20) ---

$card_title = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Transparent Pricing — $27.99 Per Exam',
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

$panel_title = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'We keep pricing simple:',
		'header_size' => 'h3',
		'title_color' => GREEN,
		'align' => 'center',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 28 ],
		'typography_font_weight' => '800',
		'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
	],
	'elements' => [],
];

// The panel's own Gap:36 (read directly from Figma) applies ONCE — between
// the title and the item list as a whole — not between every individual
// item. Originally all 6 children (title + 5 items) were flattened under
// this single 36-gap container, which put a 36px gap between EVERY item
// too, inflating the panel's Hug height from Figma's real 319px past 390px.
// Fixed by nesting the 5 items in their own sub-group ("Frame 131" in the
// layers panel) so the panel's own 36px gap is spent exactly once.
//
// The sub-group's own gap is 12px — confirmed exact via the user's
// inspector screenshot of Frame 131 itself (474 Fill x 188 Hug, Gap:12),
// not the 20px originally guessed by analogy to Sections 3/5's checklists.
// The 188px Hug height checks out exactly against the confirmed per-item
// row height of 28px: 5*28 + 4*12 = 188.
$item_group = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 12 ),
		'width' => [ 'unit' => 'px', 'size' => 474 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 260 ],
	] ),
	'elements' => [
		checklist_item( '$27.99 per gfe', 474 ),
		checklist_item( 'No subscriptions', 474 ),
		checklist_item( 'No contracts', 474 ),
		checklist_item( 'No minimum volumes', 474 ),
		checklist_item( 'Pay only when an exam is performed', 474 ),
	],
];

$panel = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 36 ),
		'width' => [ 'unit' => 'px', 'size' => 534 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 280 ],
		'padding' => dim( 30, 'px', true ),
	] ), [
		'background_background' => 'classic',
		'background_color' => PANEL_BG,
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ text_wrap( $panel_title, 474 ), $item_group ],
];

$closing_text = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'This allows TX med spa compliance workflows to scale without unnecessary overhead while maintaining proper oversight.',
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
		cta_button( 'View pricing', true ),
		cta_button( 'Why our exams cost $27.99', false ),
	],
];

$card = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => [ 'unit' => 'px', 'size' => 594 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
		'padding' => dim( 30, 'px', true ),
		'_flex_size' => 'none',
	] ), [
		'background_background' => 'classic',
		'background_color' => CARD_BG,
		'border_radius' => dim( 20, 'px', true ),
	] ),
	'elements' => [ text_wrap( $card_title, 534 ), $panel, text_wrap( $closing_text, 534 ), $button_row ],
];

// --- Row (Frame 104, Hug 1228 wide, height driven by the card's content) ---
// flex_align_items:'stretch' is what makes the photo's height:100% resolve
// to the row's actual (card-content-driven) height rather than collapsing.
$row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'stretch',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 40 ),
		'width' => [ 'unit' => 'px', 'size' => 1228 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 700 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 340 ],
	] ),
	'elements' => [ $photo, $card ],
];

// Root: 1440x795 Hug, padding 160 horizontal / 80 vertical, confirmed exact
// from the Figma inspector. See file header for the bleed-past-padding note
// on why $row (1228 wide) is left wider than the 1120px content box.
//
// DIMENSION AUDIT (user-requested accuracy pass): Frame 104 (the row) was
// confirmed via inspector as 1228 Fixed x 635 Hug, top-aligned — meaning
// Figma's real content genuinely fits in 635px, not something the browser
// needs to accommodate by stretching a taller card. That ruled out an
// earlier assumption that the photo should just dynamically stretch to
// match a naturally-taller card; the real fix was making the card's own
// content actually fit 635px, which meant chasing down two structural bugs
// in the checklist panel (see checklist_item() and $item_group comments):
// items were wrongly flattened under the panel's single 36px gap instead of
// nested in their own 12px-gapped sub-group, and the icon's actual rendered
// footprint (an Elementor/browser CSS quirk, not a settings bug) ran ~8px
// taller than its `size` setting regardless of value. After both fixes the
// panel renders ~333px against Figma's confirmed 319px (~4% over, down from
// an initial ~390px/22% over) — accepted as a minor residual rendering gap
// rather than pursued further, since eliminating it entirely would require
// either fighting an unexposed CSS property or shrinking the checkmark
// icons to a visually-wrong size. The photo's `height:100%` +
// `flex_align_items:'stretch'` (on $row) is kept: it's the correct
// mechanism for Figma's "Fill" cross-axis sizing regardless of the small
// residual, since it makes the photo track the card's real height exactly,
// whatever that ends up being.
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
	], site_max_width() ) ), [ '_element_id' => 'pricing' ] ),
	'elements' => [ $row ],
];

// Replace if this section already exists, else append after "who-this-is-for".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'pricing' ) {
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
