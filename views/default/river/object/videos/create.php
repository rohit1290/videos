<?php
/**
 * New videos river entry
 *	Licence : GNU2
 */

$item = elgg_extract('item', $vars);
if (!$item instanceof ElggRiverItem) {
	return;
}

$video = $item->getObjectEntity();
if (!$video instanceof \Videos) {
	return;
}

$vars['message'] = elgg_get_excerpt((string) $video->description);
$width = (int) elgg_get_plugin_setting('video_width_river', 'videos');
$vars['attachments'] = videoembed_create_embed_object($video->video_url, $video->guid, $width);

echo elgg_view('river/elements/layout', $vars);
