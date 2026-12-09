<?php
// Run by build.sh through `wp eval`, with $media (attachment ids) already set.
// Everything below is what the client did by hand in wp-admin over the years.

// Elementor stores a page as a JSON tree of sections, columns and widgets in post meta.
$el_id = static function (): string {
	return substr(md5(uniqid('', true)), 0, 7);
};
$widget = static function (string $type, array $settings) use ($el_id): array {
	return ['id' => $el_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => []];
};
$column = static function (int $size, array $widgets, array $settings = []) use ($el_id): array {
	return ['id' => $el_id(), 'elType' => 'column', 'settings' => ['_column_size' => $size] + $settings, 'elements' => $widgets];
};
$section = static function (array $columns, array $settings = []) use ($el_id): array {
	return ['id' => $el_id(), 'elType' => 'section', 'settings' => $settings, 'elements' => $columns];
};
$image = static function (int $id): array {
	return ['id' => $id, 'url' => wp_get_attachment_url($id)];
};

// The look of 2016: a script font, gold on brown, centered everything.
$script = ['typography_typography' => 'custom', 'typography_font_family' => 'Great Vibes'];
$serif  = ['typography_typography' => 'custom', 'typography_font_family' => 'Playfair Display', 'typography_text_transform' => 'uppercase', 'typography_letter_spacing' => ['unit' => 'px', 'size' => 3]];
$h      = static function (string $title, string $tag = 'h2', array $extra = []) use ($widget, $serif): array {
	return $widget('heading', ['title' => $title, 'header_size' => $tag, 'align' => 'center', 'title_color' => '#5A3E1B'] + $extra + $serif);
};
$text = static function (string $html) use ($widget): array {
	return $widget('text-editor', ['editor' => $html, 'align' => 'center', 'text_color' => '#4A4A4A']);
};
$button = static function (string $label, string $url) use ($widget): array {
	return $widget('button', ['text' => $label, 'link' => ['url' => $url], 'align' => 'center', 'background_color' => '#C9A227', 'button_text_color' => '#FFFFFF', 'border_radius' => ['unit' => 'px', 'top' => 30, 'right' => 30, 'bottom' => 30, 'left' => 30, 'isLinked' => true]]);
};
$divider = static function () use ($widget): array {
	return $widget('divider', ['color' => '#C9A227', 'width' => ['unit' => '%', 'size' => 20], 'align' => 'center']);
};
$hero = static function (int $photo, array $widgets) use ($section, $column, $image): array {
	return $section([$column(100, $widgets)], [
		'layout'                     => 'full_width',
		'height'                     => 'min-height',
		'custom_height'              => ['unit' => 'px', 'size' => 520],
		'content_position'           => 'middle',
		'background_background'      => 'classic',
		'background_image'           => $image($photo),
		'background_position'        => 'center center',
		'background_size'            => 'cover',
		'background_attachment'      => 'fixed',
		'background_overlay_background' => 'classic',
		'background_overlay_color'   => '#000000',
		'background_overlay_opacity' => ['unit' => 'px', 'size' => 0.45],
	]);
};
$beige = ['background_background' => 'classic', 'background_color' => '#F3EAD3', 'padding' => ['unit' => 'px', 'top' => 60, 'right' => 0, 'bottom' => 60, 'left' => 0, 'isLinked' => false]];

$pages = [
	'home' => ['Home', [
		$hero($media['lake'], [
			$widget('heading', ['title' => 'Welcome to the Hostellerie Marchal', 'header_size' => 'h1', 'align' => 'center', 'title_color' => '#FFFFFF', 'typography_font_size' => ['unit' => 'px', 'size' => 64]] + $script),
			$widget('heading', ['title' => 'Hotel ** Restaurant * Lake Gérardmer * Vosges', 'header_size' => 'h3', 'align' => 'center', 'title_color' => '#F3EAD3'] + $serif),
			$button('BOOK NOW !!', '/contact/'),
		]),
		$section([$column(100, [
			$h('A warm welcome since 1931'),
			$divider(),
			$text('<p>Welcome to our website!!! The Marchal family has been welcoming guests on the shores of the lake for four generations. Our 14 comfortable rooms, our traditional restaurant and our terrace are waiting for you. Free WiFi in all rooms. Parking. Dogs welcome.</p>'),
		])], $beige),
		$section([
			$column(33, [$widget('image', ['image' => $image($media['room'])]), $h('Our rooms', 'h3'), $text('<p>Lake view or forest view, all our rooms are equiped with TV and bathroom.</p>'), $button('Read more', '/rooms/')]),
			$column(33, [$widget('image', ['image' => $image($media['munster'])]), $h('The restaurant', 'h3'), $text('<p>Traditional cooking from the Vosges, fresh trout from the lake, homemade desserts.</p>'), $button('Read more', '/restaurant/')]),
			$column(33, [$widget('image', ['image' => $image($media['shore'])]), $h('The lake', 'h3'), $text('<p>200 meters from the beach. Boating, swimming, hiking, skiing in winter at La Mauselaine.</p>'), $button('Read more', '/contact/')]),
		], ['gap' => 'wide']),
		$section([
			$column(50, [$h('Restaurant opening hours', 'h3'), $widget('shortcode', ['shortcode' => '[hm_hours]'])]),
			$column(50, [$h('Call us', 'h3'), $text('<p style="font-size:28px">[hm_contact field="phone"]</p><p>[hm_contact field="address"]</p>')]),
		], $beige),
	]],
	'rooms' => ['Rooms', [
		$hero($media['room'], [$widget('heading', ['title' => 'Our Rooms', 'header_size' => 'h1', 'align' => 'center', 'title_color' => '#FFFFFF', 'typography_font_size' => ['unit' => 'px', 'size' => 64]] + $script)]),
		$section([$column(100, [
			$h('14 rooms with charm'),
			$divider(),
			$text('<p>All our rooms have been renovated in 2009. They have a bathroom with shower or bath, TV, telephone and free WiFi. Towels and bed linen are provided. Breakfast buffet from 7:30 to 10:00 in the dining room (14 €).</p>'
				. '<table style="margin:auto"><tr><th>Room</th><th>Low season</th><th>High season</th></tr>'
				. '<tr><td>Forest room (2 pers.)</td><td>89 €</td><td>109 €</td></tr>'
				. '<tr><td>Lake room (2 pers.)</td><td>112 €</td><td>139 €</td></tr>'
				. '<tr><td>Family room (4 pers.)</td><td>145 €</td><td>179 €</td></tr></table>'
				. '<p><strong>High season: July, August and school holidays in February. Tourist tax 1,10 € per person per night.</strong></p>'),
			$button('BOOK NOW !!', '/contact/'),
		])], $beige),
	]],
	'restaurant' => ['Restaurant', [
		$hero($media['munster'], [$widget('heading', ['title' => 'Our Restaurant', 'header_size' => 'h1', 'align' => 'center', 'title_color' => '#FFFFFF', 'typography_font_size' => ['unit' => 'px', 'size' => 64]] + $script)]),
		$section([
			$column(50, [$widget('image', ['image' => $image($media['tart'])])]),
			$column(50, [
				$h('Cuisine of the Vosges', 'h2'),
				$divider(),
				$text('<p>Chef Thomas Marchal cooks the recipes of his grandmother with products from local farmers.</p>'
					. '<p><strong>Menu du terroir 34 €</strong><br>Tourte vosgienne, salade verte<br>Truite du lac au beurre blanc OR Munster gratiné, pommes de terre au lard<br>Tarte aux myrtilles</p>'
					. '<p><strong>Menu enfant 13 €</strong></p>'),
				$widget('shortcode', ['shortcode' => '[hm_hours]']),
			]),
		], $beige),
	]],
	'contact' => ['Contact', [
		$section([$column(100, [
			$h('Contact / Booking', 'h1'),
			$divider(),
			$text('<p>[hm_contact field="address"]<br>Phone: [hm_contact field="phone"]<br>Email: [hm_contact field="email"]</p>'),
			$widget('shortcode', ['shortcode' => '[contact-form-7 title="Booking request"]']),
		])], $beige),
		$section([$column(100, [$widget('google_maps', ['address' => 'Lac de Gérardmer', 'zoom' => ['unit' => 'px', 'size' => 13], 'height' => ['unit' => 'px', 'size' => 400]])])], ['layout' => 'full_width']),
	]],
];

$ids = [];
foreach ($pages as $slug => [$title, $data]) {
	$id = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => ''], true);
	if (is_wp_error($id)) {
		WP_CLI::error($id);
	}
	update_post_meta($id, '_wp_page_template', 'elementor_header_footer');
	update_post_meta($id, '_elementor_edit_mode', 'builder');
	update_post_meta($id, '_elementor_template_type', 'wp-page');
	update_post_meta($id, '_elementor_version', ELEMENTOR_VERSION);
	update_post_meta($id, '_elementor_data', wp_slash(wp_json_encode($data)));
	$ids[$slug] = $id;
}
$ids['legal-notice'] = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'legal-notice', 'post_title' => 'Legal notice', 'post_content' => '<p>Hostellerie Marchal SARL, 18 chemin de la Rive, 88400 Gérardmer. Capital 15 000 €. RCS Épinal 412 337 908. Publisher: Claire Marchal. Host: OVH, 2 rue Kellermann, 59100 Roubaix.</p>']);

// Settings > Reading: a static front page.
update_option('show_on_front', 'page');
update_option('page_on_front', $ids['home']);
// The sample content WordPress ships with.
wp_delete_post(1, true);
wp_delete_post(2, true);

// Snippets > Add New, PHP typed straight into the database.
$snippets = [
	['Restaurant opening hours', 'Shortcode [hm_hours], on the home and restaurant pages.', 'global', <<<'PHP'
add_shortcode('hm_hours', function () {
	$hours = [
		'Tuesday to Saturday' => '12:00 - 13:45, 19:00 - 21:00',
		'Sunday' => '12:00 - 14:00',
		'Monday' => 'closed',
	];
	$out = '<table class="hm-hours">';
	foreach ($hours as $day => $time) {
		$out .= '<tr><td>' . $day . '</td><td>' . $time . '</td></tr>';
	}
	return $out . '</table>';
});
PHP],
	['Contact details shortcode', '[hm_contact field="phone|email|address"], from the hm_contact option.', 'global', <<<'PHP'
add_shortcode('hm_contact', function ($atts) {
	$atts = shortcode_atts(['field' => 'phone'], $atts);
	$contact = get_option('hm_contact', []);
	return esc_html($contact[$atts['field']] ?? '');
});
PHP],
	['Annual closing banner', 'Remember to change the dates every year!!', 'front-end', <<<'PHP'
add_action('wp_body_open', function () {
	echo '<div style="background:#C0392B;color:#fff;text-align:center;padding:10px;font-weight:bold">ANNUAL CLOSING from 2 to 27 November. See you for Christmas!</div>';
});
PHP],
	['Email sender name', 'Contact form emails come from the hotel, not "WordPress".', 'global', <<<'PHP'
add_filter('wp_mail_from_name', function () {
	return 'Hostellerie Marchal';
});
PHP],
	['Disable XML-RPC', 'The hosting company asked for it.', 'global', <<<'PHP'
add_filter('xmlrpc_enabled', '__return_false');
PHP],
];
// The examples Code Snippets ships with went first.
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->prefix}snippets");
// Back to id 1, so a rebuilt site gets the same snippet ids as the one this repo was pulled from.
$wpdb->query("ALTER TABLE {$wpdb->prefix}snippets AUTO_INCREMENT = 1");
wp_set_current_user(1);
foreach ($snippets as [$name, $desc, $scope, $code]) {
	$request = new WP_REST_Request('POST', '/code-snippets/v1/snippets');
	$request->set_body_params(['name' => $name, 'desc' => $desc, 'code' => $code, 'scope' => $scope, 'active' => true]);
	$response = rest_do_request($request);
	if ($response->is_error()) {
		WP_CLI::error($response->as_error());
	}
}

// Contact > Add New.
$form = WPCF7_ContactForm::get_template(['title' => 'Booking request']);
$form->set_properties(['form' => implode("\n", [
	'<label> Your name [text* your-name autocomplete:name] </label>',
	'<label> Your email [email* your-email autocomplete:email] </label>',
	'<label> Arrival [date* arrival] </label>',
	'<label> Nights [number* nights min:1 max:21] </label>',
	'<label> Room [select room "Forest room" "Lake room" "Family room"] </label>',
	'<label> Message [textarea your-message] </label>',
	'[submit "Send my request"]',
])]);
$form->save();

// Appearance > Menus.
$main = wp_create_nav_menu('Main menu');
foreach (['home', 'rooms', 'restaurant', 'contact'] as $slug) {
	wp_update_nav_menu_item($main, 0, ['menu-item-object' => 'page', 'menu-item-object-id' => $ids[$slug], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish']);
}
$footer = wp_create_nav_menu('Footer');
wp_update_nav_menu_item($footer, 0, ['menu-item-object' => 'page', 'menu-item-object-id' => $ids['legal-notice'], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish']);
wp_update_nav_menu_item($footer, 0, ['menu-item-title' => 'Gérardmer tourist office', 'menu-item-url' => 'https://www.gerardmer.net/', 'menu-item-type' => 'custom', 'menu-item-status' => 'publish']);
set_theme_mod('nav_menu_locations', ['menu-1' => $main, 'menu-2' => $footer]);

WP_CLI::success('Hostellerie Marchal, the way the client built it.');
