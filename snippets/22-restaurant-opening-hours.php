<?php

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