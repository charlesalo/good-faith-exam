<?php
// Builds "Frequently Asked Questions About Good Faith Exams in Texas"
// (Figma "Frame 107", node 1:1228).
// Run via: studio wp eval-file build-scripts/13-faq.php
// Safe to re-run: replaces the element with _element_id 'faq' if present,
// otherwise appends after 'risk-without-process'.
//
// SOURCING: originally built from the user's direct Figma inspector
// screenshots (8 total) while the REST API was quota-blocked. REVISED once
// the Figma Starter-plan quota reset and a real /v1/files/{key}/nodes?
// ids=1:1228 pull became possible — several colors in the first pass turned
// out to be wrong (see the "REVISED" notes below and inline in the
// $accordion settings). Also confirmed via real data: node 1:1231 ("Frame
// 14", a "What is a Good Faith Exam?" promo box positioned to visually
// overlap the heading) and node 1:1237 (a generic placeholder answer text
// stacked exactly under node 1:1244, the real Q1 answer) are BOTH
// `visible:false` in the source file — hidden draft layers, same class of
// thing as Section 2's precedent (exclude visible:false content). Neither
// was ever part of this build, so no change needed there. Q1's answer text
// in $faqs below was independently confirmed to already match the real
// visible node (1:1244) exactly, word for word — no content fix needed,
// only the accordion's own styling (colors/borders/icon) below.
//
// Real values, all directly confirmed via /v1/files/{key}/nodes (not
// screenshots) this pass:
//   - Frame 107 root: Position X=-5,Y=7998, ~1450 Hug x 1822 Hug (kept at
//     this build's standard 1440 canvas, same as every other section).
//     Padding 106 horizontal / 120 vertical. Alignment CENTER (not
//     stretch) — confirmed because the content column's own X position
//     (196) only makes sense as 106 (root's own left padding) + 90
//     (=(1238-1058)/2, half the leftover space between the 1058-wide
//     column and the root's 1238px content box) = 196, i.e. the column is
//     centered within extra horizontal space, not stretched to fill it.
//   - Inter-section gap: Frame 106 (Risk, previous section) root Y=7252,
//     H=746 Hug -> bottom=7998. Frame 107 top=7998 -> gap=0. Nothing to
//     add on either section; both sections' top/bottom padding are just
//     their own real specs with zero extra inter-frame space this time.
//   - Content column (Frame 46 equivalent): 1058 Fixed (not Fill — see
//     above) x 1582 Hug, Gap 40 (heading-to-rows).
//   - Heading: 1058 Fill x 120 Hug, Plus Jakarta Sans ExtraBold 48px,
//     center-aligned (matches this build's standard "Section H2" size).
//   - Rows list (nested Frame 107): 1058 Fill x 1422 Hug, Gap 24. Confirmed
//     via clean arithmetic: heading H(120) + gap(40) + rows H(1422) =
//     1582, exactly matching the content column's own declared Hug height.
//   - Expanded row (Frame 17, "Are Good Faith Exams required in Texas?"):
//     1058 Fill x 150 Hug, Gap 20 (question-to-answer), Padding 24 all
//     sides, corner radius 12, fill white.
//   - Collapsed rows (e.g. Frame 19): 1058 Fill x 108, row flow
//     (question + icon side by side via space-between/"Auto" gap),
//     Padding 24 all sides, corner radius 1000 (full pill).
//   - Question text: Plus Jakarta Sans ExtraBold 24px (matches
//     PROJECT_BRIEF's already-documented "FAQ Question" typography role,
//     now directly reconfirmed here).
//   - Collapsed row background #F2F8FF, expanded row background white —
//     both already-established colors in this build's palette (PROJECT_
//     BRIEF's "Light Blue BG" and standard white).
//
// REVISED (icon + border pass, real node data): confirmed exact via
// /v1/files/{key}/nodes against the expanded item (Frame 17, node 1:1236)
// and every collapsed item's own icon frame (e.g. node 1:1249):
//   - Answer text color: #1E1E1E confirmed exact (was already correct).
//   - Toggle icon circle: 42x42 (not the previous pass's guessed 32px) for
//     BOTH states. Collapsed ("+", node 1:1249): fill #FFFFFF (was
//     previously unset/transparent — this was the "should have white
//     background" bug), containing a plain black (#000000) 14px/2px-stroke
//     plus. Expanded ("−", node 1:1241): fill #1C4B83 (was previously
//     #18314F — the previous pass had the icon-circle color and the
//     card-border color swapped; #1C4B83 is the icon circle, #18314F/NAVY
//     is the card border, confirmed independently from two different
//     nodes), containing a single white 14px/2px-stroke minus bar.
//   - Card border (node 1:1236's own `strokes`): #18314F, 1px, and — this
//     is the key structural finding — it's ONE uniform border/fill/radius
//     on a SINGLE frame containing both the question row and the answer
//     text (20px gap between them as plain auto-layout children), not two
//     separately-bordered boxes. See the inline comments in the
//     $accordion settings below for how that's replicated against
//     Elementor's title/content DOM split without a visible seam.
//
// CONTENT NOTE: only Q1's real answer was visible in the user's
// screenshots (every other row was collapsed). User confirmed, after
// providing them, that questions 2-12 all share the exact same
// placeholder-style answer text verbatim in the Figma file itself ("They
// are all the same!") — not a mistake, so used as-is rather than treated
// as draft/hidden content to exclude (contrast with Section 2's earlier
// precedent of excluding text explicitly marked visible:false in Figma;
// this text has no such flag, it's just literally repeated).
//
// Also discovered while sourcing: this section has 12 questions, not the
// 11 originally logged in PROJECT_BRIEF's page-content-map table back in
// Phase 2 — corrected in this pass.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

const NAVY = '#18314F';
const FAQ_TEXT = '#1E1E1E';

$faqs = [
	[
		'q' => 'Are Good Faith Exams required in Texas?',
		'a' => '<p>Not all services are explicitly legally required to have one, but many Texas med spa laws and regulatory expectations make a good faith exam Texas part of a compliant workflow. Requirements vary based on the service and how care is delivered.</p>',
	],
	[
		'q' => 'Who can perform a Good Faith Exam in Texas?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'Can Good Faith Exams be done via telehealth in Texas?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'Does a Good Faith Exam guarantee approval?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'Is this the same as having a medical director?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'How quickly can Texas practices get started?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'How much does good faith exam cost?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'What services typically require a Good Faith Exam in Texas?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'Can a nurse practitioner perform a Good Faith Exam in Texas?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'What happens if a practice skips a Good Faith Exam?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'Are Good Faith Exams required for telehealth-only practices in Texas?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
	[
		'q' => 'How long does a Good Faith Exam take?',
		'a' => '<p>A Good Faith Exam should do more than satisfy a requirement. It should protect your patients, your providers, and your business.</p><p>At GoodFaithExams.com, our telehealth Good Faith Exam process is designed to be clear, compliant, and defensible without unnecessary complexity. If your practice needs a reliable online GFE solution, now is the time to put a structured process in place.</p>',
	],
];

// Nested Accordion (widgetType 'nested-accordion') — NOT the classic
// 'accordion' widget used in the first pass. Elementor itself flags the
// classic widget as deprecated in the editor ("You are currently editing
// an Accordion Widget in its old version... the new Accordion widget[has]
// improved Nested capabilities" — user caught this directly in the editor
// UI). The nested widget is also structurally better suited here: it
// exposes NATIVE per-state (normal/hover/active) background and border
// group controls, a native "space between items" control, and a native
// `default_state: 'expanded'` setting for opening the first item on load
// — eliminating the classic widget's gaps that previously needed patching
// via custom CSS (per-state bg/radius, item spacing) and a hacky
// window.load + simulated-click JS workaround (default-open). All control
// names below confirmed by reading modules/nested-accordion/widgets/
// nested-accordion.php directly, not guessed.
//
// Structural difference from the classic widget: each accordion item's
// answer is NOT a simple text field on the item itself — the widget is
// "nested" (like Elementor's Tabs), meaning $repeater item at index N maps
// 1:1 to a CHILD ELEMENT of the widget itself at elements[N] (confirmed by
// reading the widget's print_child()/get_children() calls in its render()
// method). Each child here is a plain container wrapping a `text-editor`
// widget (Elementor's proper WYSIWYG widget — matches what the classic
// widget used internally for tab_content, and handles the multi-paragraph
// answers correctly).
//
// One thing the nested widget still can't express: a DIFFERENT
// border-radius for the collapsed pill (1000) vs. the expanded card (12)
// — its `accordion_border_radius` control is a single value applied to
// ALL states. Handled with one small, targeted CSS override in
// gfe-custom-styles.php (`.e-n-accordion-item[open] > .e-n-accordion-item-
// title`) — much smaller than the previous pass's CSS, since backgrounds/
// borders/spacing are now native. The icon glyphs (precise 14px/2px-
// stroke plus/minus bars, not Font Awesome's glyphs) also still need that
// file's custom CSS, targeting the nested widget's own icon markup
// (`.e-n-accordion-item-title-icon .e-opened/.e-closed`, different class
// names from the classic widget's `.elementor-accordion-icon-opened/
// -closed`).

$accordion_items = array_map( fn( $item ) => [
	'_id' => eid(),
	'item_title' => $item['q'],
], $faqs );

$accordion_children = array_map( function ( $item ) {
	$answer_widget = [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'text-editor',
		'settings' => [
			'editor' => $item['a'],
			'text_color' => FAQ_TEXT,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
			'typography_font_weight' => '400',
			'typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		],
		'elements' => [],
	];
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'column', [
			'flex_align_items' => 'stretch',
			'width' => width_px( 1058 ),
			'width_tablet' => width_px( 700 ),
			'width_mobile' => width_px( 340 ),
			// Must match the widget's own `content_padding` setting exactly
			// (see below) — this container IS the same element that setting
			// targets (Elementor's nested-accordion widget injects each
			// repeater item's child element directly as the accordion
			// item's content panel), so both write to the same --padding-*
			// CSS custom properties. Leaving this at flex_container()'s
			// default (0, linked) let the two conflict, and *which* one won
			// varied by breakpoint (fine at desktop, broken at mobile) —
			// setting them to the identical value removes the race
			// entirely regardless of which rule the cascade picks.
			'padding' => dim( [ 0, 24, 24, 24 ], 'px', false ),
		] ),
		'elements' => [ $answer_widget ],
	];
}, $faqs );

$accordion = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'nested-accordion',
	'settings' => [
		'items' => $accordion_items,
		'accordion_item_title_icon' => [ 'value' => 'fas fa-plus', 'library' => 'fa-solid' ],
		'accordion_item_title_icon_active' => [ 'value' => 'fas fa-minus', 'library' => 'fa-solid' ],
		'title_tag' => 'div',
		'accordion_item_title_position_horizontal' => 'stretch',
		'accordion_item_title_icon_position' => 'end',
		'faq_schema' => 'yes',
		'default_state' => 'expanded',
		'max_items_expended' => 'one',
		// Layout
		'accordion_item_title_space_between' => [ 'unit' => 'px', 'size' => 24 ],
		'accordion_padding' => dim( 24, 'px', true ),
		'icon_size' => [ 'unit' => 'px', 'size' => 42 ],
		// Title colors (all states navy — confirmed directly via real Figma
		// node data: nodes 1:1240 (open) and 1:1247/1:1255/etc (collapsed)
		// are ALL #18314F, no per-state distinction).
		'normal_title_color' => NAVY,
		'hover_title_color' => NAVY,
		'active_title_color' => NAVY,
		'title_typography_typography' => 'custom',
		'title_typography_font_family' => 'Plus Jakarta Sans',
		'title_typography_font_size' => [ 'unit' => 'px', 'size' => 24 ],
		'title_typography_font_weight' => '800',
		'title_typography_line_height' => [ 'unit' => 'em', 'size' => 1.26 ],
		// Base radius: 1000 (pill) — matches the collapsed/default state;
		// the expanded state's 12px override lives in gfe-custom-styles.php.
		'accordion_border_radius' => dim( 1000, 'px', true ),
		// Collapsed (normal) state: light-blue fill, no border — confirmed
		// via real node data (Frame16/18/19/etc all have an EMPTY strokes
		// array), matching the user's "borders only on the open item" ask.
		// The explicit 'none' here matters: without it, the widget's own
		// BASE css (.elementor-widget-n-accordion, not something this
		// build's PHP ever set) supplies a default 1px solid #d5d8dc border
		// on every .e-n-accordion-item-title regardless of state — subtle
		// against white but clearly visible against #F2F8FF, which is
		// exactly the stray border the user flagged from the Figma
		// comparison. Only setting accordion_border_active_* (as the
		// previous pass did) overrides the ACTIVE state; normal/hover still
		// fall through to that default unless explicitly killed here too.
		'accordion_background_normal_background' => 'classic',
		'accordion_background_normal_color' => '#F2F8FF',
		'accordion_border_normal_border' => 'none',
		'accordion_border_hover_border' => 'none',
		// Expanded (active) state: white fill + navy border. CORRECTED this
		// pass via real Figma node data (node 1:1236 "Frame 17", the only
		// expanded item) — its own stroke is #18314F (Dark Navy), NOT
		// #1C4B83 as the previous screenshot-sourced pass guessed. Border is
		// only on top/left/right here (no bottom) — paired with content's
		// own border being only bottom/left/right below — so the title and
		// content boxes fuse into ONE seamless outlined card with no
		// dividing line at the seam, matching Figma exactly: node 1:1236 is
		// a SINGLE frame with ONE uniform border/fill/radius containing both
		// the question row and answer text as plain auto-layout children
		// (20px gap) — there are structurally two separate boxes here only
		// because Elementor's nested-accordion widget always splits
		// title/content into separate DOM elements; giving both a full
		// 4-side border was what created the previous divider-line bug.
		'accordion_background_active_background' => 'classic',
		'accordion_background_active_color' => '#FFFFFF',
		'accordion_border_active_border' => 'solid',
		'accordion_border_active_width' => dim( [ 1, 1, 0, 1 ], 'px', false ),
		'accordion_border_active_color' => NAVY,
		// Content panel (only ever visible while its item is active). Same
		// navy border correction as above; top side omitted (see above).
		'content_background_background' => 'classic',
		'content_background_color' => '#FFFFFF',
		'content_border_border' => 'solid',
		'content_border_width' => dim( [ 0, 1, 1, 1 ], 'px', false ),
		'content_border_color' => NAVY,
		'content_border_radius' => dim( [ 0, 0, 12, 12 ], 'px', false ),
		'content_padding' => dim( [ 0, 24, 24, 24 ], 'px', false ),
		'_element_id' => 'faq-accordion',
	],
	'elements' => $accordion_children,
];

$accordion_wrap = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'width' => width_px( 1058 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $accordion ],
];

$heading = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'heading',
	'settings' => [
		'title' => 'Frequently Asked Questions About Good Faith Exams in Texas',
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

$heading_wrap = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'stretch',
		'width' => width_px( 1058 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $heading ],
];

$content_column = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'column', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 40 ),
		'width' => width_px( 1058 ),
		'width_tablet' => width_px( 700 ),
		'width_mobile' => width_px( 340 ),
	] ),
	'elements' => [ $heading_wrap, $accordion_wrap ],
];

// Root: 1440px max-width, padding 106 horizontal / 120 vertical (both
// user-confirmed real specs, not derived). Bottom padding also 120 — no
// inter-section gap to add, the next section (Footer, Phase 6) hasn't
// been measured yet and this is provisional until then, same pattern as
// every prior section's bottom padding.
$section_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', array_merge( [
		'flex_align_items' => 'center',
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'padding' => dim( [ 120, 106, 120, 106 ], 'px', false ),
		'padding_mobile' => dim( [ 60, 20, 60, 20 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'faq' ] ),
	'elements' => [ $content_column ],
];

// Replace if this section already exists, else append after "risk-without-process".
$elements = get_elementor_elements( PAGE_ID );
$replaced = false;
foreach ( $elements as $i => $el ) {
	if ( ( $el['settings']['_element_id'] ?? null ) === 'faq' ) {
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
