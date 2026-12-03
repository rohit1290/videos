<?php

$title = elgg_echo('videos:featured');
elgg_push_breadcrumb($title);
elgg_register_title_button('add', 'object', 'videos');

$content = elgg_list_entities([
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => 10,
	'full_view' => false,
	'no_results' => elgg_echo('videos:none'),
	'metadata_name_value_pairs' => ['name' => 'featured', 'value' => true],
]);

echo elgg_view_page($title, [
	'content' => $content,
	'filter' => elgg_view('videos/nav', ['selected' => 'featured']),
	'sidebar' => elgg_view('videos/sidebar'),
]);
