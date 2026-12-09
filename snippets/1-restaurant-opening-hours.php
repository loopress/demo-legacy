<?php

// [hm_hours]: the restaurant's services, one line each. Used by the restaurant page and the footer.
add_shortcode('hm_hours', function () {
	$hours = [
		'Tuesday to Saturday' => ['12:00 to 13:45', '19:00 to 21:00'],
		'Sunday' => ['12:00 to 14:00'],
		'Monday' => ['Closed'],
	];
	$out = '<table class="hm-hours">';
	foreach ($hours as $day => $services) {
		$out .= '<tr><td>' . esc_html($day) . '</td><td>' . implode('<br>', array_map('esc_html', $services)) . '</td></tr>';
	}
	return $out . '</table>';
});
