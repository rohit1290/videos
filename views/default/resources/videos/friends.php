<?php

$owner = elgg_get_page_owner_entity();
elgg_push_collection_breadcrumbs('object', 'videos', $owner, true);
$title = elgg_echo('videos:friends');
elgg_register_title_button('add', 'object', 'videos');

$content = elgg_list_entities([
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => 10,
	'full_view' => false,
	'no_results' => elgg_echo('videos:none'),
	'relationship' => 'friend',
	'relationship_guid' => $owner->guid,
	'relationship_join_on' => 'container_guid',
]);

echo elgg_view_page($title, [
	'content' => $content,
	'filter' => elgg_view('videos/nav', ['selected' => $owner->guid === elgg_get_logged_in_user_guid() ? 'friends' : null]),
	'sidebar' => elgg_view('videos/sidebar'),
]);
