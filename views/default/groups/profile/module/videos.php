<?php

$group = elgg_extract('entity', $vars, elgg_get_page_owner_entity());
if (!$group instanceof \ElggGroup || !$group->isToolEnabled('videos')) {
	return;
}

echo elgg_view('groups/profile/module', [
	'entity' => $group,
	'entity_type' => 'object',
	'entity_subtype' => 'videos',
	'no_results' => elgg_echo('videos:none'),
]);
