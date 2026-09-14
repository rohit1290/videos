<?php

namespace Videos\Site;

class Events {
  
  public static function ViewFilter(\Elgg\Event $event) {
    
    $returnvalue = $event->getValue();
    $patterns = [
      '/(((https?:\/\/)?)|(^.\/))(((www.)?)|(^.\/))youtube\.com\/watch[?]v=([^\[\]()<.,\s\n\t\r]+)/i',
      '/(((https?:\/\/)?)|(^.\/))(((www.)?)|(^.\/))youtu\.be\/([^\[\]()<.,\s\n\t\r]+)/i',
      '/(https?:\/\/)(www\.)?(vimeo\.com\/groups)(.*)(\/videos\/)([0-9]*)/i',
      '/(https?:\/\/)(www\.)?(vimeo.com\/)([0-9]*)/i',
      '/(https?:\/\/)(www\.)?(metacafe\.com\/watch\/)([0-9a-zA-Z_-]*)(\/[0-9a-zA-Z_-]*)(\/)/i',
      '/(https?:\/\/www\.dailymotion\.com\/.*\/)([0-9a-z]*)/i',
    ];
    $regex = "/<a[\s]+[^>]*?href[\s]?=[\s\"\']+"."(.*?)[\"\']+.*?>"."([^<]+|.*?)?<\/a>/";
    if(preg_match_all($regex, $returnvalue, $matches, PREG_SET_ORDER)){
      foreach($matches as $match){
        foreach ($patterns as $pattern){
          if (preg_match($pattern, strip_tags($match[2])) > 0){
            $returnvalue = str_replace($match[0], videoembed_create_embed_object(strip_tags($match[2]), uniqid('videos_embed_'), 350), $returnvalue);
          }
        }
      }
    }
    return $returnvalue;
  }

  function NotifyMessage(\Elgg\Event $event) {
    
    $params = $event->getParams();
    
    $entity = $event->getEntityParam();
    $to_entity = $params['to_entity'];
    $method = $params['method'];
    if (($entity instanceof ElggEntity) && ($entity->getSubtype() == 'videos')) {
      $descr = $entity->description;
      $title = $entity->title;
      global $CONFIG;
      $url = elgg_get_site_url() . "view/" . $entity->guid;
      if ($method == 'sms') {
        $owner = $entity->getOwnerEntity();
        return $owner->name . ' ' . elgg_echo("videos:via") . ': ' . $url . ' (' . $title . ')';
      }
      if ($method == 'email') {
        $owner = $entity->getOwnerEntity();
        return $owner->name . ' ' . elgg_echo("videos:via") . ': ' . $title . "\n\n" . $descr . "\n\n" . $entity->getURL();
      }
      if ($method == 'web') {
        $owner = $entity->getOwnerEntity();
        return $owner->name . ' ' . elgg_echo("videos:via") . ': ' . $title . "\n\n" . $descr . "\n\n" . $entity->getURL();
      }
    }
    return null;
  }
}