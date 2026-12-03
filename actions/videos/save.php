<?php

$title = get_input('title', '');
$video_url = get_input('video_url', '');
$title = is_string($title) ? trim(strip_tags($title)) : '';
$video_url = is_string($video_url) ? trim($video_url) : '';
$guid = (int) get_input('guid');
$new = $guid === 0;

elgg_make_sticky_form('videos');

if ($title === '' || $video_url === '') {
	return elgg_error_response(elgg_echo('videos:save:failed'));
}

if ($new) {
	$user_guid = elgg_get_logged_in_user_guid();
	$container = get_entity((int) get_input('container_guid', $user_guid));
	if ((!$container instanceof \ElggUser && !$container instanceof \ElggGroup)
		|| !$container->canWriteToContainer($user_guid, 'object', 'videos')
		|| ($container instanceof \ElggGroup && !$container->isToolEnabled('videos'))) {
		return elgg_error_response(elgg_echo('videos:save:failed'));
	}

	$video = new \Videos();
	$video->container_guid = $container->guid;
	$video->owner_guid = $user_guid;
	//set the action type to be embed in GPL Version. This will allow easier upgrade to commercial version
	$video->variant = 'embed';
} else {
	$video = get_entity($guid);
	if (!$video instanceof \Videos || !$video->canEdit()) {
		return elgg_error_response(elgg_echo('videos:save:failed'));
	}
}

// Existing posts with retired providers can still be edited without changing their URL.
if (!videos_get_embed_url($video_url) && ($new || $video->video_url !== $video_url)) {
	return elgg_error_response(elgg_echo('videos:save:failed'));
}

$access_params = [
	'entity_type' => 'object',
	'entity_subtype' => 'videos',
	'container_guid' => $video->container_guid,
];
if (!$new) {
	$access_params['entity'] = $video;
}
$access_id = (int) get_input('access_id', ACCESS_DEFAULT);
if ($access_id === ACCESS_DEFAULT) {
	$access_id = elgg_get_default_access(null, $access_params);
}
if (($new || $access_id !== $video->access_id) && !array_key_exists($access_id, elgg_get_write_access_array(0, false, $access_params))) {
	return elgg_error_response(elgg_echo('videos:save:failed'));
}

$video->title = $title;
$description = get_input('description', '');
$tags = get_input('tags', '');
$video->description = is_string($description) ? $description : '';
$video->access_id = $access_id;
$video->tags = is_string($tags) ? elgg_string_to_array($tags) : [];
$video->video_url = $video_url;

if (!$video->save()) {
	return elgg_error_response(elgg_echo('videos:save:failed'));
}

elgg_clear_sticky_form('videos');
//add to river only if new
if ($new) {
	elgg_create_river_item([
		'view' => 'river/object/videos/create',
		'action_type' => 'create',
		'subject_guid' => $video->owner_guid,
		'object_guid' => $video->guid,
	]);
}

return elgg_ok_response('', elgg_echo('videos:save:success'), $video->getURL());
