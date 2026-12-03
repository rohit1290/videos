<?php
$video = elgg_entity_gatekeeper((int) elgg_extract('guid', $vars), 'object', 'videos', true);

elgg_push_entity_breadcrumbs($video);

$content = elgg_view_form('videos/save', [], videos_prepare_form_vars($video));

echo elgg_view_page(elgg_echo('edit:object:videos'), [
	'filter' => '',
	'content' => $content,
]);
