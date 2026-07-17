<?php
// Builds the Footer (Figma "Footer", node 1:1333).
// Run via: studio wp eval-file build-scripts/14-footer.php
// Safe to re-run: replaces the element with _element_id 'footer' if present,
// otherwise appends after 'faq' (the last existing section).
//
// SOURCING: the Figma Starter-plan REST API quota reset earlier than
// expected (a fresh Personal Access Token from a different Figma account
// returned real data immediately — /v1/me, /v1/files/{key}/nodes, and
// /v1/images all live again). Built entirely from a real recursive
// /v1/files/{key}/nodes?ids=1:1333 read (no screenshots, no arithmetic
// derivation needed this time) plus a real /v1/images export for the 2
// contact icons.
//
// Real values, all directly confirmed from Figma node data:
//   - Footer instance root: Position X=108,Y=9901, 1224 Fixed x 330 Hug
//     (own fills=[] -> shows the shared #F6F5F3 canvas gray, same
//     convention as Sections 2/7/9). Horizontal padding = (1440-1224)/2 =
//     108 each side (symmetric, unlike several earlier sections). Root's
//     own gap (Frame91 -> Frame81) = 45, no padding of its own otherwise
//     (330 = 248 + 45 + 37, exact).
//   - Inter-section gap: FAQ (Frame 107, previous section) confirmed via
//     node data at Y=7998, H=1822 -> bottom=9820. Footer top=9901 -> gap=81.
//     FAQ's own bottom padding (120) was independently confirmed as its
//     OWN real spec via node data (paddingBottom:120), not a placeholder
//     needing correction - so per this build's standing convention the 81px
//     gap belongs on the Footer's own top padding instead (rendered in the
//     Footer's own #F6F5F3 gray, since Footer has no fill of its own).
//   - Frame 91 (top row): 1224 Fill x 248 Hug, gap 136, children top-aligned
//     (no counterAxisAlignItems set = Figma default MIN/top - Frame90 is
//     shorter than Frame15 and stays flush top, NOT stretched/centered).
//   - Frame 15 (left col: CTA text + buttons): 733 Fixed x 248 Fixed,
//     primaryAxisAlignItems=SPACE_BETWEEN. With only 2 children (Frame16
//     158px tall, Frame7 44px tall) space-between pushes them to the top
//     and bottom of the 248px box (declared itemSpacing=32 is stale/unused
//     under SPACE_BETWEEN - real visual gap is 248-158-44=46) - replicated
//     with flex justify-content:space-between rather than a fixed gap.
//   - Frame 16 (heading block): 733 Fill x 158 Hug, gap 16.
//     - Frame 52 (title+desc): 733 Fill x 82 Hug, gap 12.
//       - H2 "Ready to Operate With Confidence?": 40px/800/#18314F,
//         lh 50.4/40 = 1.26 (this build's standard PJS ratio).
//       - Body "Compliance doesn't have to be complicated—or expensive.":
//         16px/400/#1E1E1E, lh 1.26.
//     - "Start using state-compliant Good Faith Exams today for $27.99 per
//       exam.": 24px/700/#489737, lh 1.26.
//   - Frame 7 (button row): 460 Fixed x 44 Hug, gap 12, align center.
//     - Frame 4 (primary): fill=#18314F, radius 1000, pad [13,20,13,20],
//       text "Create Your Account →" 14px/500/#FFFFFF.
//     - Frame 5 (secondary): fill=#FFFFFF, radius 1000, stroke #18314F 1px,
//       pad [13,20,13,20], text "Talk to Compliance →" 14px/500/#18314F.
//     Both built as simple hug-width pill buttons (this build's standard
//     button pattern) rather than fighting Figma's FILL sizing on the
//     primary - the two buttons' combined widths already sum flush against
//     the 460px row with nothing to visually stretch.
//   - Frame 90 (right col: Get in Touch): 356 Fixed x 181 Hug, gap 24.
//     - H3 "Get in Touch": 20px/800/#489737, lh 1.26.
//     - Frame 78 (contact rows): 356 Fill x 132 Hug, gap 20.
//       - Frame 86/87 (Visit Us / Call Us rows): 356 Fill x 56 Hug, gap 10,
//         align flex-start (icon top edge matches text top edge, confirmed
//         by identical Y position in the node data - NOT vertically
//         centered against the 2-3 line text block).
//   - CONTACT TEXT FONT DISCOVERY: each contact text node's own base style
//     claims "DM Sans" 16px/400 - but this is a stale/unused base style.
//     characterStyleOverrides assigns EVERY character to one of two
//     explicit overrides, both Plus Jakarta Sans: override 34 = Bold 12px
//     (covers "Visit Us" / "Call Us", the label) and override 33 = Regular
//     inheriting the base 16px (covers the address/phone value lines). So
//     the real font is 100% Plus Jakarta Sans, no new font to enqueue - the
//     "DM Sans" field is simply never applied to any actual character.
//     Real line-height 20.832/16 = 1.302 (a genuinely different ratio than
//     this build's usual 1.26, confirmed directly rather than assumed).
//     Built as one heading widget per row with an inline <span
//     style="font-size:12px;font-weight:700"> for the label + <br> line
//     breaks, same inline-HTML technique as every other multi-style
//     heading in this build (Build Notes #13 - wp_kses allows style/br on
//     the heading widget).
//   - Icons: the 2 contact icons (location pin, phone) were exported
//     directly via /v1/images for the FULL 24x24 navy-circle+white-glyph
//     frames (nodes I1:1333;51:2868 and I1:1333;51:2875) as single flat
//     PNGs at 4x scale (96x96) - not built as separate Elementor
//     circle-container + icon layers like Sections 5/10's checklist icons,
//     since the circle and glyph are baked together in Figma's own export
//     and placing one 24x24 image widget reproduces them pixel-exact with
//     less code. Uploaded as attachment IDs 187 (location) and 188 (phone).
//   - Frame 81 (bottom legal bar): 1224 Fill x 37 Hug, gap 19.
//     - Vector 1 (divider): fills=[], strokes=[#18314F @ 10% opacity], 1px,
//       full width - built as a 0-height container with a 1px top border
//       (rgba(24,49,79,0.1)) rather than Elementor's dedicated divider
//       widget, consistent with this build's habit of using plain
//       containers over specialized widgets where a simple border achieves
//       the same result.
//     - Frame 80 (copyright + links row): 1224 Fill x 18 Hug, justify
//       space-between, align center.
//       - "©2026 GoodFaithExams.com | All rights reserved.": 14px/500/
//         #18314F, lh 1.26.
//       - Frame 79 (links): gap 56, hug width, align center.
//         - "Terms of Use" / "Privacy Policy": 14px/400/#18314F, lh 1.26.
//         Both link to '#' for now (no Terms/Privacy pages exist yet on
//         this single-page site) - same "placeholder anchor, no real
//         destination yet" precedent as the header's Locations/Compliance
//         dropdowns.
//
// PAGE HEIGHT NOTE: with the Footer now placed, the page's real total
// height is Footer bottom = 9901+330 = 10231px (PROJECT_BRIEF's original
// "~9901px" figure was written before the Footer existed and only measured
// up to the FAQ section).

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY  = '#18314F';
const GREEN = '#489737';
const BODY_TEXT = '#1E1E1E';

const ICON_LOCATION_ID  = 187;
const ICON_LOCATION_URL = 'http://localhost:8882/wp-content/uploads/2026/07/icon_location.png';
const ICON_PHONE_ID  = 188;
const ICON_PHONE_URL = 'http://localhost:8882/wp-content/uploads/2026/07/icon_phone.png';

function footer_heading( $title, $size, $weight, $color, $line_height = 1.26, $align = 'left' ) {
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
			'typography_line_height' => [ 'unit' => 'em', 'size' => $line_height ],
		],
		'elements' => [],
	];
}

function footer_text_wrap( $widget, $width, $width_mobile = null, $width_tablet = null ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => width_px( $width ),
			'width_tablet' => width_px( $width_tablet ?? $width ),
			'width_mobile' => width_px( $width_mobile ?? $width ),
		] ),
		'elements' => [ $widget ],
	];
}

// --- Left column: heading + subtext + price line + buttons ---

$heading = footer_heading( 'Ready to Operate With Confidence?', 40, '800', NAVY );
$subtext = footer_heading( 'Compliance doesn’t have to be complicated—or expensive.', 16, '400', BODY_TEXT );

$title_block = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 12 ),
		'width' => width_px( 733 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $heading, $subtext ],
];

$price_line = footer_heading( 'Start using state-compliant Good Faith Exams today for $27.99 per exam.', 24, '700', GREEN );

$heading_block = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 16 ),
		'width' => width_px( 733 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $title_block, footer_text_wrap( $price_line, 733, 340, 700 ) ],
];

function footer_button( $text, $variant ) {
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
		$settings['background_color'] = NAVY;
		$settings['button_text_color'] = '#FFFFFF';
	} else {
		$settings['background_background'] = 'classic';
		$settings['background_color'] = '#FFFFFF';
		$settings['button_text_color'] = NAVY;
		$settings['border_border'] = 'solid';
		$settings['border_width'] = dim( 1, 'px', true );
		$settings['border_color'] = NAVY;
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
		'flex_align_items' => 'center',
		'flex_wrap' => 'wrap',
		'flex_gap' => gap( 12 ),
		'width' => width_px( 460 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [
		footer_button( 'Create Your Account', 'primary' ),
		footer_button( 'Talk to Compliance', 'secondary' ),
	],
];

$left_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_justify_content' => 'space-between',
		'width' => width_px( 733 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
		'min_height' => [ 'unit' => 'px', 'size' => 248 ],
		'min_height_tablet' => [ 'unit' => 'px', 'size' => 0 ],
		'min_height_mobile' => [ 'unit' => 'px', 'size' => 0 ],
	] ),
	'elements' => [ $heading_block, $button_row ],
];

// --- Right column: Get in Touch ---

function footer_contact_row( $icon_id, $icon_url, $label, $value_html ) {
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

	$text_widget = footer_heading(
		'<span style="font-size:12px;font-weight:700">' . $label . '</span><br>' . $value_html,
		16, '400', NAVY, 1.302
	);

	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'row', [
			'flex_align_items' => 'flex-start',
			'flex_gap' => gap( 10 ),
			'width' => width_px( 356 ),
			'width_mobile' => width_px( 340 ),
		] ),
		'elements' => [ $icon_widget, footer_text_wrap( $text_widget, 322, 300 ) ],
	];
}

$get_in_touch_title = footer_heading( 'Get in Touch', 20, '800', GREEN );

$contact_rows = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 20 ),
		'width' => width_px( 356 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [
		footer_contact_row( ICON_LOCATION_ID, ICON_LOCATION_URL, 'Visit Us', '14114 Dallas Pkwy. Ste. 180, Dallas, TX 75254' ),
		footer_contact_row( ICON_PHONE_ID, ICON_PHONE_URL, 'Call Us',
			'<a href="tel:(972) 123-4567" style="color:inherit;text-decoration:none">(972) 123-4567</a>'
			. '<br>'
			. '<a href="tel:(844) 123-4567" style="color:inherit;text-decoration:none">(844) 123-4567</a>'
		),
	],
];

$right_col = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 24 ),
		'width' => width_px( 356 ),
		'width_tablet' => width_px( 356 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $get_in_touch_title, $contact_rows ],
];

$top_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'flex-start',
		'flex_wrap_tablet' => 'wrap',
		'flex_wrap_mobile' => 'wrap',
		'flex_gap' => gap( 136 ),
		'flex_gap_tablet' => gap( 40 ),
		'flex_gap_mobile' => gap( 40 ),
		'width' => width_px( 1224 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $left_col, $right_col ],
];

// --- Bottom legal bar ---

$divider = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'width' => width_px( 1224 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ), [
		'border_border' => 'solid',
		'border_width' => dim( [ 1, 0, 0, 0 ], 'px', false ),
		'border_color' => 'rgba(24,49,79,0.1)',
	] ),
	'elements' => [],
];

$copyright = footer_heading( '©2026 GoodFaithExams.com | All rights reserved.', 14, '500', NAVY );

$legal_links = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 56 ),
		'width' => width_px( 232 ),
		'width_mobile' => width_px( 232 ),
		'_flex_size' => 'none',
	] ),
	'elements' => [
		footer_heading( '<a href="#" style="text-decoration:none;color:inherit">Terms of Use</a>', 14, '400', NAVY ),
		footer_heading( '<a href="#" style="text-decoration:none;color:inherit">Privacy Policy</a>', 14, '400', NAVY ),
	],
];

$legal_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_justify_content' => 'space-between',
		'flex_wrap_mobile' => 'wrap',
		'width' => width_px( 1224 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ footer_text_wrap( $copyright, 334, 340, 334 ), $legal_links ],
];

$bottom_bar = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'flex_gap' => gap( 19 ),
		'width' => width_px( 1224 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $divider, $legal_row ],
];

// Root: 1440px max-width, padding top=81 (the confirmed FAQ->Footer canvas
// gap, rendered in Footer's own #F6F5F3 gray since it has no fill of its
// own), 108 horizontal (symmetric, exact), bottom=57 (the real canvas-frame
// bottom margin, confirmed via the user's Figma inspector: the page's own
// root frame - "GFE - Who We Serve - Locations - Texas" - is a fixed
// 10288px tall, while the Footer instance itself only reaches
// 9901+330=10231, leaving 57px of real designed space below it, same
// #F6F5F3 gray canvas showing through as every other inter-section gap in
// this build).
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'stretch',
		'background_background' => 'classic',
		'background_color' => '#F6F5F3',
		'flex_gap' => gap( 45 ),
		'padding' => dim( [ 81, 108, 57, 108 ], 'px', false ),
		'padding_tablet' => dim( [ 50, 40, 40, 40 ], 'px', false ),
		'padding_mobile' => dim( [ 40, 20, 40, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'footer' ] ),
	'elements' => [ $top_row, $bottom_bar ],
];

// Replace if this section already exists, else append after "faq".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'footer' ) {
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
