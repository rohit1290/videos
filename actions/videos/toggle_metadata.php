<?php

$video = get_entity((int) get_input('guid'));
if (!$video instanceof \Videos || !$video->canEdit() || get_input('metadata') !== 'featured') {
	//elgg_error_response(elgg_echo("InvalidParameterException:GUIDNotFound", array($guid)));
	return elgg_error_response(elgg_echo('videos:action:toggle_metadata:error'));
}

$featured = empty($video->featured);
$video->featured = $featured;
if (!$video->save()) {
	return elgg_error_response(elgg_echo('videos:action:toggle_metadata:error'));
}

return elgg_ok_response('', elgg_echo('videos:action:toggle_metadata:success'), REFERRER);
