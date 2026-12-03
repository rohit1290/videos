<?php
/**
 * Elgg video widget edit view
 *	@package Elgg-videos
 * 	Plugin info : Upload/ Embed videos. Save uploaded videos in youtube and save your bandwidth and server space
 *	Licence : GNU2
 */

// set default value
$widget = elgg_extract('entity', $vars);
echo elgg_view_field([
	'#type' => 'select',
	'name' => 'params[max_display]',
	'value' => (int) ($widget->max_display ?? 4),
	'options_values' => array_combine(range(1, 10), range(1, 10)),
	'#label' => elgg_echo('videos:numbertodisplay'),
]);
