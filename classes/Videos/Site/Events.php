<?php

namespace Videos\Site;

class Events {
	public static function ViewFilter(\Elgg\Event $event): string {
		return \videos_embed_links((string) $event->getValue());
	}

	// Retired notification callback. Elgg 7 no longer publishes this event.
//   function NotifyMessage(\Elgg\Event $event) {
//
//     $params = $event->getParams();
//
//     $entity = $event->getEntityParam();
//     $to_entity = $params['to_entity'];
//     $method = $params['method'];
//     if (($entity instanceof ElggEntity) && ($entity->getSubtype() == 'videos')) {
//       $descr = $entity->description;
//       $title = $entity->title;
//       global $CONFIG;
//       $url = elgg_get_site_url() . "view/" . $entity->guid;
//       if ($method == 'sms') {
//         $owner = $entity->getOwnerEntity();
//         return $owner->name . ' ' . elgg_echo("videos:via") . ': ' . $url . ' (' . $title . ')';
//       }
//       if ($method == 'email') {
//         $owner = $entity->getOwnerEntity();
//         return $owner->name . ' ' . elgg_echo("videos:via") . ': ' . $title . "\n\n" . $descr . "\n\n" . $entity->getURL();
//       }
//       if ($method == 'web') {
//         $owner = $entity->getOwnerEntity();
//         return $owner->name . ' ' . elgg_echo("videos:via") . ': ' . $title . "\n\n" . $descr . "\n\n" . $entity->getURL();
//       }
//     }
//     return null;
//   }
}
