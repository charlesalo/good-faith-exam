<?php
// Builds the site header/nav (Figma "Menu" component, node 1:245).
// Run via: studio wp eval-file build-scripts/01-header.php
// Safe to re-run: replaces only the first element (assumed to be the header)
// if one already exists, otherwise prepends.

require __DIR__ . '/helpers.php';
wp_set_current_user( 1 );

const PAGE_ID = 8;

// const, not $var — see Container Build Notes #10 (wp eval-file scoping).
const GREEN = '#489737';
const NAVY  = '#18314F';
const GRAY  = '#282828';
const WHITE = '#FFFFFF';

function nav_link( $text, $href, $color, $weight = '500' ) {
	return [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $text,
			'link' => url_link( $href ),
			'header_size' => 'span',
			'title_color' => $color,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => 14 ],
			'typography_font_weight' => $weight,
			'_flex_size' => 'none',
		],
		'elements' => [],
	];
}

function nav_dropdown( $text, $green, $width ) {
	return [
		'id' => eid(),
		'elType' => 'container',
		'settings' => flex_container( 'row', [
			'flex_align_items' => 'center',
			'flex_gap' => gap( 6 ),
			'width' => [ 'unit' => 'px', 'size' => $width ],
		] ),
		'elements' => [
			[
				'id' => eid(),
				'elType' => 'widget',
				'widgetType' => 'heading',
				'settings' => [
					'title' => $text,
					'header_size' => 'span',
					'title_color' => '#282828',
					'typography_typography' => 'custom',
					'typography_font_family' => 'Plus Jakarta Sans',
					'typography_font_size' => [ 'unit' => 'px', 'size' => 14 ],
					'typography_font_weight' => '500',
					'_flex_size' => 'none',
				],
				'elements' => [],
			],
			[
				'id' => eid(),
				'elType' => 'widget',
				'widgetType' => 'icon',
				'settings' => [
					'selected_icon' => [ 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ],
					'size' => [ 'unit' => 'px', 'size' => 12 ],
					'primary_color' => $green,
					'align' => 'center',
					'_flex_size' => 'none',
				],
				'elements' => [],
			],
		],
	];
}

$nav_links_row = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 28 ),
		'flex_wrap' => 'nowrap',
		'width' => [ 'unit' => 'px', 'size' => 615 ],
		'hide_tablet' => 'hidden-tablet',
		'hide_mobile' => 'hidden-mobile',
	] ), [ 'css_classes' => 'gfe-nav-links-row' ] ),
	'elements' => [
		nav_link( 'How It Works', '#how-it-works', GRAY ),
		nav_link( 'Pricing', '#pricing', GRAY ),
		nav_link( 'About Us', '#about-us', GRAY ),
		nav_link( 'Who We Serve', '#who-we-serve', GREEN, '700' ),
		nav_dropdown( 'Locations', GREEN, 90 ),
		nav_dropdown( 'Compliance', GREEN, 105 ),
	],
];

// --- Mobile/tablet hamburger menu ---
// The desktop nav_links_row above hides entirely below 1024px (hide_tablet/
// hide_mobile), leaving visitors on tablet/mobile with NO way to reach
// How It Works / Pricing / About Us / Who We Serve / Locations / Compliance
// — only the logo + Contact Us button remained reachable. This adds a real
// hamburger toggle (visible only on tablet+mobile via hide_desktop) plus a
// slide-down panel repeating the same links stacked vertically, so every
// nav destination stays reachable at every breakpoint. Toggle behavior
// (click open/close, aria-expanded, Escape-to-close) lives in
// wp-content/plugins/gfe-custom-styles/gfe-custom-styles.php, targeting the
// '_css_classes' hooks below ("gfe-nav-toggle" / "gfe-mobile-nav").

function mobile_nav_link( $text, $href, $color, $weight = '500' ) {
	return [
		'id' => eid(),
		'elType' => 'widget',
		'widgetType' => 'heading',
		'settings' => [
			'title' => $text,
			'link' => url_link( $href ),
			'header_size' => 'span',
			'title_color' => $color,
			'typography_typography' => 'custom',
			'typography_font_family' => 'Plus Jakarta Sans',
			'typography_font_size' => [ 'unit' => 'px', 'size' => 16 ],
			'typography_font_weight' => $weight,
			'align' => 'left',
		],
		'elements' => [],
	];
}

$nav_toggle = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'icon',
	'settings' => [
		'selected_icon' => [ 'value' => 'fas fa-bars', 'library' => 'fa-solid' ],
		'size' => [ 'unit' => 'px', 'size' => 22 ],
		'primary_color' => NAVY,
		'align' => 'center',
		'hide_desktop' => 'hidden-desktop',
		'_css_classes' => 'gfe-nav-toggle',
		'_flex_size' => 'none',
	],
	'elements' => [],
];

$mobile_nav_panel = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'column', [
		'flex_gap' => gap( 20 ),
		'flex_align_items' => 'flex-start',
		'hide_desktop' => 'hidden-desktop',
		'background_background' => 'classic',
		'background_color' => WHITE,
		'padding' => dim( [ 24, 24, 24, 24 ], 'px', false ),
		'width' => [ 'unit' => '%', 'size' => 100 ],
		'position' => 'absolute',
		'_offset_orientation_h' => 'start',
		'_offset_x' => [ 'unit' => 'px', 'size' => 0 ],
		'_offset_orientation_v' => 'start',
		'_offset_y' => [ 'unit' => 'px', 'size' => 0 ],
		'z_index' => 50,
	] ), [ 'css_classes' => 'gfe-mobile-nav' ] ),
	'elements' => [
		mobile_nav_link( 'How It Works', '#how-it-works', GRAY ),
		mobile_nav_link( 'Pricing', '#pricing', GRAY ),
		mobile_nav_link( 'About Us', '#about-us', GRAY ),
		mobile_nav_link( 'Who We Serve', '#who-we-serve', GREEN, '700' ),
		mobile_nav_link( 'Locations', '#locations', GRAY ),
		mobile_nav_link( 'Compliance', '#defensible', GRAY ),
		mobile_nav_link( 'Contact Us', '#contact', NAVY, '700' ),
	],
];

$contact_button = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'button',
	'settings' => [
		'text' => 'Contact Us',
		'link' => url_link( '#contact' ),
		'size' => 'sm',
		'align' => 'center',
		'typography_typography' => 'custom',
		'typography_font_family' => 'Plus Jakarta Sans',
		'typography_font_size' => [ 'unit' => 'px', 'size' => 14 ],
		'typography_font_size_mobile' => [ 'unit' => 'px', 'size' => 12 ],
		'typography_font_weight' => '500',
		'background_color' => NAVY,
		'button_text_color' => WHITE,
		'border_radius' => dim( 100, 'px', true ),
		'text_padding' => dim( [ 14, 28, 14, 28 ], 'px', false ),
		'text_padding_mobile' => dim( [ 10, 16, 10, 16 ], 'px', false ),
		'_flex_size' => 'none',
		'_flex_size_mobile' => 'shrink',
		'_flex_size_tablet' => 'shrink',
	],
	'elements' => [],
];

$nav_group = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => flex_container( 'row', [
		'flex_align_items' => 'center',
		'flex_gap' => gap( 40 ),
		'flex_gap_tablet' => gap( 16 ),
		'flex_gap_mobile' => gap( 12 ),
		'width' => [ 'unit' => 'px', 'size' => 775 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 190 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 170 ],
	] ),
	'elements' => [ $nav_links_row, $contact_button, $nav_toggle ],
];

$logo_image = [
	'id' => eid(),
	'elType' => 'widget',
	'widgetType' => 'image',
	'settings' => [
		'image' => [ 'url' => home_url( '/wp-content/uploads/2026/07/logo.png' ), 'id' => 17 ],
		'image_size' => 'full',
		'link_to' => 'custom',
		'link' => url_link( '/' ),
		// Figma "image 1" (logo): 245x54.
		'width' => [ 'unit' => 'px', 'size' => 245 ],
		'width_tablet' => [ 'unit' => 'px', 'size' => 170 ],
		'width_mobile' => [ 'unit' => 'px', 'size' => 90 ],
		'_flex_size' => 'none',
	],
	'elements' => [],
];

$header_root = [
	'id' => eid(),
	'elType' => 'container',
	'settings' => array_merge( flex_container( 'row', array_merge( [
		'flex_justify_content' => 'space-between',
		'flex_align_items' => 'center',
		'background_background' => 'classic',
		'background_color' => WHITE,
		// Figma "Menu": 1440x94 (Hug), padding X=108 Y=20.
		'padding' => dim( [ 20, 108, 20, 108 ], 'px', false ),
		'padding_tablet' => dim( [ 16, 32, 16, 32 ], 'px', false ),
		'padding_mobile' => dim( [ 12, 16, 12, 16 ], 'px', false ),
	], site_max_width() ) ), [ '_element_id' => 'site-header' ] ),
	'elements' => [ $logo_image, $nav_group, $mobile_nav_panel ],
];

// Replace element 0 if it's already the header (re-run safe), else prepend.
$elements = get_elementor_elements( PAGE_ID );
if ( isset( $elements[0] ) && ( $elements[0]['settings']['_element_id'] ?? null ) === 'site-header' ) {
	$elements[0] = $header_root;
} else {
	array_unshift( $elements, $header_root );
}

$result = save_elementor_elements( PAGE_ID, $elements );
echo "Save result: " . var_export( $result, true ) . "\n";
echo "Total top-level elements on page: " . count( $elements ) . "\n";
