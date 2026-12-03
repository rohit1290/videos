<?php

$owner = elgg_get_page_owner_entity();
elgg_push_collection_breadcrumbs('object', 'videos', $owner);
$title = elgg_echo('videos:owner', [$owner->getDisplayName()]);
elgg_register_title_button('add', 'object', 'videos');

$content = elgg_list_entities([
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => 20,
	'full_view' => false,
	'no_results' => elgg_echo('videos:none'),
	'container_guid' => $owner->guid,
]);

// Select My videos only when the current user owns this listing.
echo elgg_view_page($title, [
	'content' => $content,
	'filter' => elgg_view('videos/nav', ['selected' => $owner->guid === elgg_get_logged_in_user_guid() ? 'mine' : null]),
	'sidebar' => elgg_view('videos/sidebar'),
]);
