<?php
/**
 * Elgg videos plugin everyone page
 *	Licence : GNU2
 */


$title = elgg_echo('videos:popular');
elgg_push_breadcrumb($title);
elgg_register_title_button('add', 'object', 'videos');

$content = elgg_list_entities([
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => 10,
	'full_view' => false,
	'no_results' => elgg_echo('videos:none'),
	'annotation_names' => 'likes',
	'annotation_sort_by_calculation' => 'count',
	'annotation_sort_by_direction' => 'DESC',
]);

echo elgg_view_page($title, [
	'content' => $content,
	'filter' => elgg_view('videos/nav', ['selected' => 'popular']),
	'sidebar' => elgg_view('videos/sidebar'),
]);
