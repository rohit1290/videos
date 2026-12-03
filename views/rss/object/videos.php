<?php

$video = elgg_extract('entity', $vars);
if (!$video instanceof \Videos) {
	return;
}

$title = (string) $video->getDisplayName();
if ($title === '') {
	$title = elgg_get_excerpt((string) $video->description, 32);
}

$xml = static fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$url = $xml($video->getURL());
echo elgg_format_element('item', [],
	elgg_format_element('guid', ['isPermaLink' => 'true'], $url)
	. elgg_format_element('pubDate', [], date('r', $video->getTimeCreated()))
	. elgg_format_element('link', [], $url, ['is_void' => false])
	. elgg_format_element('title', [], $xml($title))
	. elgg_format_element('description', [], $xml(elgg_autop((string) $video->description)))
);
