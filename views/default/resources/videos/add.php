<?php

$container = elgg_get_page_owner_entity();
if (!$container->canWriteToContainer(0, 'object', 'videos')) {
	throw new \Elgg\Exceptions\Http\EntityPermissionsException();
}
if ($container instanceof \ElggGroup) {
	elgg_group_tool_gatekeeper('videos', $container->guid);
}

$title = elgg_echo('add:object:videos');
elgg_push_collection_breadcrumbs('object', 'videos', $container);
elgg_push_breadcrumb($title);

// create form
echo elgg_view_page($title, [
	'filter' => false,
	'content' => elgg_view_form('videos/save', [], videos_prepare_form_vars()),
]);
