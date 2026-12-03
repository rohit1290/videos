<?php

namespace Videos\Site;

class Menu {
	
	public static function Site(\Elgg\Event $event) {
		
		$return = $event->getValue();
		$return[] = \ElggMenuItem::factory([
			"name" => "videos",
			"icon" => 'video',
			"text" => elgg_echo('videos'),
			"href" => elgg_generate_url('collection:object:videos:all'),
		]);
		
		return $return;
	}
	
	public static function OwnerBlock(\Elgg\Event $event) {
		
		$return = $event->getValue();
		$params = $event->getParams();
		$entity = elgg_extract('entity', $params);
		
		if ($entity instanceof \ElggUser) {
			$url = elgg_generate_url('collection:object:videos:owner', ['username' => $entity->username]);
			$return[] = new \ElggMenuItem('videos', elgg_echo('videos'), $url);
		} else if ($entity instanceof \ElggGroup) {
			if ($entity->isToolEnabled('videos')) {
				$url = elgg_generate_url('collection:object:videos:group', ['guid' => $entity->guid]);
				$return[] = new \ElggMenuItem('videos', elgg_echo('videos:group'), $url);
			}
		}
		return $return;
	}
	
	// The page menu duplicated the video tabs and produced invalid user links on group pages.
// public static function Page(\Elgg\Event $event) {
//
// 		$return = $event->getValue();
// 		// only show buttons in videos pages. Changed to videos1 to remove all menus
// 		//if (elgg_in_context('videos')) {
// 		if (elgg_in_context('videos')) {
// 			if (elgg_is_logged_in()) {
// 				$user = elgg_get_logged_in_user_entity();
// 				$page_owner = elgg_get_page_owner_entity();
// 				if (!$page_owner) {
// 					$page_owner = elgg_get_logged_in_user_entity();
// 				}
//
// 				if ($page_owner != $user) {
// 					$usertitle = elgg_echo('videos:user', array($page_owner->name));
// 					$return[] = new \ElggMenuItem('1user', $usertitle, 'videos/owner/' . $page_owner->username);
// 					$friendstitle = elgg_echo('videos:friends', array($page_owner->name));
// 					$return[] = new \ElggMenuItem('2userfriends', $friendstitle, 'videos/friends/' . $page_owner->username);
// 				}
//
// 				$return[] = new \ElggMenuItem('1mostviewed', elgg_echo('videos:mostviewed'), 'videos/mostviewed');
// 				$return[] = new \ElggMenuItem('2featured', elgg_echo('videos:featured'), 'videos/featured');
// 				$return[] = new \ElggMenuItem('3mine', elgg_echo('videos:mine'), 'videos/owner/' . $user->username);
// 				$return[] = new \ElggMenuItem('4friends', elgg_echo('videos:friends'), 'videos/friends/' . $user->username);
// 				$return[] = new \ElggMenuItem('5all', elgg_echo('videos:everyone'), 'videos/all');
//
// 			}else{
// 				//$return[] = new \ElggMenuItem('1mostviewed', elgg_echo('videos:mostviewed'), 'videos/mostviewed');
// 				//$return[] = new \ElggMenuItem('2featured', elgg_echo('videos:featured'), 'videos/featured');
// 			}
// 			return $return;
// 		}
// 	}

	public static function Entity(\Elgg\Event $event): \Elgg\Menu\MenuItems {
		$items = $event->getValue();
		$video = $event->getEntityParam();
		if (!$video instanceof \Videos || !elgg_is_admin_logged_in() || elgg_in_context('widgets')) {
			return $items;
		}

		// feature link
		$items[] = \ElggMenuItem::factory([
			'name' => 'featured',
			'text' => elgg_echo($video->featured ? 'videos:toggle:unfeature' : 'videos:toggle:feature'),
			'href' => elgg_generate_action_url('videos/toggle_metadata', [
				'guid' => $video->guid,
				'metadata' => 'featured',
			]),
			'priority' => 175,
			'icon' => 'star',
		]);

		return $items;
	}
}
