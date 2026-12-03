<?php

$title = elgg_echo('videos:mostviewed');
elgg_push_breadcrumb($title);
elgg_register_title_button('add', 'object', 'videos');

$content = elgg_list_entities([
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => 10,
	'full_view' => false,
	'no_results' => elgg_echo('videos:none'),
	// Rank existing views_counter annotations, when available.
	'annotation_names' => 'views_counter',
	'annotation_sort_by_calculation' => 'sum',
	'annotation_sort_by_direction' => 'DESC',
]);

echo elgg_view_page($title, [
	'content' => $content,
	'filter' => elgg_view('videos/nav', ['selected' => 'mostviewed']),
	'sidebar' => elgg_view('videos/sidebar'),
]);
