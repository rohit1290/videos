<?php
$guid = (int) elgg_extract('guid', $vars);
$entity = elgg_entity_gatekeeper($guid, 'object', 'videos');

elgg_push_entity_breadcrumbs($entity);

echo elgg_view_page((string) $entity->getDisplayName(), [
	'content' => elgg_view_entity($entity, ['full_view' => true]),
	'entity' => $entity,
	'filter_id' => 'videos/view',
]);