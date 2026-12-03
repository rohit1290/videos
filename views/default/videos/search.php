<?php

$contexts = array_map('trim', explode(',', (string) elgg_get_plugin_setting('search_contexts', 'videos', '')));
if (!elgg_in_context('videos') && !array_intersect($contexts, elgg_get_context_stack())) {
	return;
}
if (!elgg_get_plugin_setting('developer_key', 'videos')) {
	return;
}

$fields = elgg_view_field([
	'#type' => 'search',
	'#label' => elgg_echo('videos:search'),
	'name' => 'q',
	'required' => true,
	'value' => (string) get_input('q', ''),
]);
$fields .= elgg_view_field([
	'#type' => 'number',
	'#label' => elgg_echo('videos:search:limit'),
	'name' => 'maxResults',
	'min' => 1,
	'max' => 10,
	'value' => max(1, min(10, (int) get_input('maxResults', 5))),
]);
$fields .= elgg_view_field([
	'#type' => 'submit',
	'text' => elgg_echo('search'),
]);

echo elgg_format_element('form', [
	'action' => elgg_generate_url('youtube:object:videos'),
	'method' => 'get',
], $fields);
