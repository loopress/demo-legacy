<?php

add_shortcode('hm_contact', function ($atts) {
	$atts = shortcode_atts(['field' => 'phone'], $atts);
	$contact = get_option('hm_contact', []);
	return esc_html($contact[$atts['field']] ?? '');
});