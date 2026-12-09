<?php

// Shown from 1 October until the house reopens, styled by .hm-closing in theme/css/components.css.
add_action('wp_body_open', function () {
	$today = current_datetime();
	$year = (int) $today->format('Y');
	$from = new DateTimeImmutable("{$year}-10-01", wp_timezone());
	$reopen = new DateTimeImmutable("{$year}-11-28", wp_timezone());
	if ($today < $from || $today >= $reopen) {
		return;
	}
	echo '<p class="hm-closing">The house is closed from 2 to 27 November. We reopen on 28 November, rooms and restaurant.</p>';
});
