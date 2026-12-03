<?php

$widget = elgg_extract('entity', $vars);
$owner = $widget->getOwnerEntity();
$options = [
	'type' => 'object',
	'subtype' => 'videos',
	'limit' => max(1, min(10, (int) ($widget->max_display ?? 4))),
	'full_view' => false,
	'pagination' => false,
];

if ($owner instanceof \ElggUser) {
	$options['container_guid'] = $owner->guid;
	$url = elgg_generate_url('collection:object:videos:owner', ['username' => $owner->username]);
} else {
	$options['metadata_name_value_pairs'] = ['name' => 'featured', 'value' => true];
	$url = elgg_generate_url('featured:object:videos');
}

$content = elgg_list_entities($options);
if ($content === '') {
	echo elgg_echo('videos:none');
	return;
}

echo $content;
echo elgg_format_element('span', ['class' => 'elgg-widget-more'], elgg_view('output/url', [
	'href' => $url,
	'text' => elgg_echo('videos:more'),
]));
