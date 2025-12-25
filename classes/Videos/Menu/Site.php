<?php

namespace Videos\Menus;

class Site {

	/**
	 * Register menu item
	 *
	 * @param \Elgg\Event $event 'register', 'menu:site'
	 *
	 * @return \Elgg\Menu\MenuItems
	 */
	public static function register(\Elgg\Event $event) {
		
		$return = $event->getValue();
		$return[] = \ElggMenuItem::factory([
      "name" => "videos",
      "icon" => 'video-camera',
      "text" => elgg_echo('videos'),
      "href" => elgg_get_site_url() . 'videos/all',
		]);
		
		return $return;
	}
}