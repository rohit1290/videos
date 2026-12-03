<?php

echo elgg_view_field([
	'#type' => 'select',
  'name' => 'params[youtube]',
  'options_values'=> [2 => elgg_echo('option:no'), 1 => elgg_echo('option:yes')],
  'value'=> $vars['entity']->getSetting('youtube'),
  '#label' => elgg_echo('youtube:question1'),
]);

echo elgg_view_field([
  '#type' => 'text',
  'name'=>'params[search_contexts]',
  'value'=> $vars['entity']->getSetting('search_contexts'),
  '#label' => elgg_echo('youtube:question2'),
]);

echo elgg_view_field([
  '#type' => 'text',
  'name'=>'params[developer_key]',
  'value'=> $vars['entity']->getSetting('developer_key'),
  '#label' => elgg_echo('youtube:question3'),
]);

// OAuth settings from the retired playlist integration.
// echo elgg_view_field([
// 	'#type' => 'text',
//   'name'=>'params[client_id]',
//   'value'=> $vars['entity']->client_id,
//   '#label' => elgg_echo('youtube:question4'),
// ]);
// echo elgg_view_field([
// 	'#type' => 'text',
//   'name'=>'params[client_secret]',
//   'value'=> $vars['entity']->client_secret,
//   '#label' => elgg_echo('youtube:question5'),
// ]);

foreach (['river', 'summary', 'full', 'full_mob'] as $size) {
	$name = "video_width_$size";
	echo elgg_view_field([
		'#type' => 'number',
		'name' => "params[$name]",
		'value' => $vars['entity']->getSetting($name),
		'#label' => elgg_echo("videos:settings:$name"),
		'min' => 1,
	]);
}
