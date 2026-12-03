<?php
/**
 * YouTube viewer
 */

$item = elgg_extract('item', $vars);
$object = $item instanceof \ElggRiverItem ? $item->getObjectEntity() : null;
if (!$object) {
	return;
}

$excerpt = elgg_format_html((string) $object->description, [
	'autop' => false,
	'parse_thewire_hashtags' => true,
]);

// Retired the Flash markup and the old The Wire filter.
// $object = $vars["item"]->getObjectEntity();
// $youtube = elgg_get_plugin_setting("youtube", "videos");
// if ($youtube == 1) {
//     $excerpt = strip_tags($object->description);
//     $excerpt = str_replace("feature=player_embedded&amp;", "", $excerpt);
//     $excerpt = str_replace("feature=player_detailpage&amp;", "", $excerpt);
//     $excerpt = str_replace("http:", "https:", $excerpt);
//
//     $parse = parse_url($excerpt);
//
//     $excerpt = preg_replace(
//         "/\s*[a-zA-Z\/\/:\.]*youtube.com\/watch\?v=([a-zA-Z0-9\-_]+)([a-zA-Z0-9\/\*\-\_\?\&\;\%\=\.]*)/i",
//         "<iframe width='300' height='250' src='https://www.youtube.com/embed/$1' frameborder='0'></iframe>",
//         $excerpt
//     );
//     $excerpt = thewire_filter($excerpt);
//
// 		if(array_key_exists("host", $parse)) {
// 	    if ($parse["host"] == "www.vimeo.com") {
// 	        $excerpt = preg_replace(
// 	            '#http://(www\.)?vimeo\.com/([^ ?\n/]+)((\?|/).*?(\n|\s))?#i',
// 	            '<object width="auto" height="auto"><param name="allowfullscreen" value="true" /><param name="allowscriptaccess" value="always" /><param name="movie" value="https://vimeo.com/moogaloop.swf?clip_id=$2&amp;server=vimeo.com&amp;show_title=1&amp;show_byline=1&amp;show_portrait=0&amp;color=&amp;fullscreen=1" /><embed src="https://vimeo.com/moogaloop.swf?clip_id=$2&amp;server=vimeo.com&amp;show_title=1&amp;show_byline=1&amp;show_portrait=0&amp;color=&amp;fullscreen=1" type="application/x-shockwave-flash" allowfullscreen="true" allowscriptaccess="always" width="400" height="300"></embed></object>',
// 	            $excerpt
// 	        );
// 	    } elseif ($parse["host"] == "vimeo.com") {
// 	        $excerpt = preg_replace(
// 	            '#http://(www\.)?vimeo\.com/([^ ?\n/]+)((\?|/).*?(\n|\s))?#i',
// 	            '<object width="auto" height="auto"><param name="allowfullscreen" value="true" /><param name="allowscriptaccess" value="always" /><param name="movie" value="https://vimeo.com/moogaloop.swf?clip_id=$2&amp;server=vimeo.com&amp;show_title=1&amp;show_byline=1&amp;show_portrait=0&amp;color=&amp;fullscreen=1" /><embed src="https://vimeo.com/moogaloop.swf?clip_id=$2&amp;server=vimeo.com&amp;show_title=1&amp;show_byline=1&amp;show_portrait=0&amp;color=&amp;fullscreen=1" type="application/x-shockwave-flash" allowfullscreen="true" allowscriptaccess="always" width="400" height="300"></embed></object>',
// 	            $excerpt
// 	        );
// 	    }
// 		}
// } else {
//     $excerpt = strip_tags($object->description);
//     $excerpt = thewire_filter($excerpt);
// }

if ((int) elgg_get_plugin_setting('youtube', 'videos') === 1) {
	$excerpt = videos_embed_links($excerpt);
}

$subject = $item->getSubjectEntity();
$subject_link = elgg_view("output/url", [
    "href" => $subject->getURL(),
    "text" => $subject->getDisplayName(),
    "class" => "elgg-river-subject",
]);

$object_link = elgg_view("output/url", [
    "href" => elgg_generate_url('collection:object:thewire:owner', ['username' => $subject->username]),
    "text" => elgg_echo("thewire:wire"),
    "class" => "elgg-river-object",
    "is_trusted" => true,
]);

$summary = elgg_echo("river:object:thewire:create", [
    $subject_link,
    $object_link,
]);

echo elgg_view("river/elements/layout", [
    "item" => $item,
    "message" => $excerpt,
    "summary" => $summary,
]);
