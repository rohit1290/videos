<?php
/**
 * Elgg video view
 *	Licence : GNU2
 *	Copyright :
 */

$video = elgg_extract('entity', $vars);
if (!$video instanceof \Videos) {
	return;
}

$owner = $video->getOwnerEntity();
$owner_link = $owner instanceof \ElggUser ? elgg_view('output/url', [
	'href' => elgg_generate_url('collection:object:videos:owner', ['username' => $owner->username]),
	'text' => $owner->getDisplayName(),
]) : '';
$author = $owner_link !== '' ? elgg_echo('byline', [$owner_link]) : '';
$categories = elgg_view('output/categories', $vars);

// Only display the link when there are comments.
$comments_count = $video->countComments();
$comments_link = $comments_count ? elgg_view('output/url', [
	'href' => $video->getURL() . '#comments',
	'text' => elgg_echo('videos:comments:count', [$comments_count]),
]) : '';

$subtitle = trim("$author $categories $comments_link");
if (elgg_is_active_plugin('elggx_fivestar')) {
	$subtitle .= elgg_view('elggx_fivestar/voting', ['entity' => $video, 'min' => true]);
}

if (elgg_in_context('gallery')) {
	echo elgg_format_element('div', ['class' => 'videos-gallery-item'],
		elgg_format_element('h3', [], elgg_view_entity_url($video))
		. elgg_format_element('p', ['class' => 'subtitle'], $owner_link . ' ' . elgg_view_friendly_time($video->time_created))
	);
	return;
}

$mobile = (new \Detection\MobileDetect())->isMobile();
$stacked = $mobile || elgg_in_context('widgets');
$full = elgg_extract('full_view', $vars, false);
$width_setting = $stacked ? 'video_width_full_mob' : ($full ? 'video_width_full' : 'video_width_summary');
$player = videoembed_create_embed_object($video->video_url, $video->guid, (int) elgg_get_plugin_setting($width_setting, 'videos'));

$params = [
	'entity' => $video,
	'subtitle' => $subtitle,
	'tags' => elgg_view('output/tags', ['tags' => $video->tags]),
] + $vars;

if ($full) {
	$params['title'] = false;
	echo elgg_view_image_block($owner ? elgg_view_entity_icon($owner, 'tiny') : '', elgg_view('object/elements/summary', $params));

	$description = elgg_view('output/longtext', ['value' => (string) $video->description]);
	echo elgg_format_element('div', ['class' => 'video elgg-content mts'], $player
		. elgg_format_element('div', ['itemprop' => 'description', 'class' => 'mts'], $description));
	return;
}

// brief view
$params['content'] = elgg_get_excerpt((string) $video->description);
$summary = elgg_view('object/elements/summary', $params);
echo $stacked ? $player . $summary : elgg_view_image_block($player, $summary);
