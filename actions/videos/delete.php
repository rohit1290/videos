<?php

$video = get_entity((int) get_input('guid'));
if (!$video instanceof \Videos || !$video->canEdit()) {
	return elgg_error_response(elgg_echo('videos:delete:failed'));
}

$container = $video->getContainerEntity();
$forward = elgg_generate_url('collection:object:videos:all');
if ($container instanceof \ElggGroup) {
	$forward = elgg_generate_url('collection:object:videos:group', ['guid' => $container->guid]);
} elseif ($container instanceof \ElggUser) {
	$forward = elgg_generate_url('collection:object:videos:owner', ['username' => $container->username]);
}

if (!$video->delete()) {
	return elgg_error_response(elgg_echo('videos:delete:failed'));
}

return elgg_ok_response('', elgg_echo('videos:delete:success'), $forward);
