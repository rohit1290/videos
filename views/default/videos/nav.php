<?php
/**
 * Videos navigation
 */
$tabs = [
	'all' => ['text' => elgg_echo('all'), 'href' => elgg_generate_url('collection:object:videos:all')],
];
$user = elgg_get_logged_in_user_entity();
if ($user) {
	$params = ['username' => $user->username];
	$tabs['mine'] = ['text' => elgg_echo('mine'), 'href' => elgg_generate_url('collection:object:videos:owner', $params)];
	if (elgg_is_active_plugin('friends')) {
		$tabs['friends'] = ['text' => elgg_echo('friends'), 'href' => elgg_generate_url('collection:object:videos:friends', $params)];
	}
}
foreach (['featured', 'mostviewed', 'popular'] as $tab) {
	$tabs[$tab] = ['text' => elgg_echo("videos:$tab"), 'href' => elgg_generate_url("$tab:object:videos")];
}

$selected = elgg_extract('selected', $vars);
if (isset($tabs[$selected])) {
	$tabs[$selected]['selected'] = true;
}
echo elgg_view('navigation/tabs', ['tabs' => $tabs]);
