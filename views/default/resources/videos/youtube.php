<?php

$title = elgg_echo('videos:youtube');
$query = trim((string) get_input('q', ''));
$key = (string) elgg_get_plugin_setting('developer_key', 'videos', '');
$content = '';

if ($query !== '' && $key !== '') {
	// Maximize the number of results whatever a user enters in the URL.
	$limit = max(1, min(10, (int) get_input('maxResults', 5)));
	$params = http_build_query([
		'part' => 'snippet',
		'type' => 'video',
		'videoEmbeddable' => 'true',
		'safeSearch' => 'strict',
		'q' => $query,
		'maxResults' => $limit,
	]);
	try {
		$response = (new \GuzzleHttp\Client())->get('https://youtube.googleapis.com/youtube/v3/search?' . $params, [
			'headers' => ['X-Goog-Api-Key' => $key],
			'timeout' => 8,
		]);
		$results = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
		foreach ($results['items'] ?? [] as $result) {
			$id = $result['id']['videoId'] ?? '';
			$url = 'https://www.youtube.com/watch?v=' . $id;
			if (!videos_get_embed_url($url)) {
				continue;
			}

			$video_title = html_entity_decode($result['snippet']['title'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
			$row = elgg_format_element('h3', [], htmlspecialchars($video_title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
			$row .= videoembed_create_embed_object($url, $id, 320);
			if (elgg_is_logged_in()) {
				$row .= elgg_view('output/url', [
					'href' => elgg_generate_url('add:object:videos', [
						'guid' => elgg_get_logged_in_user_guid(),
						'title' => $video_title,
						'desc' => $result['snippet']['description'] ?? '',
						'video_url' => $url,
					]),
					'text' => elgg_echo('videos:add'),
				]);
			}
			$content .= elgg_format_element('div', ['class' => 'mbm'], $row);
		}
	} catch (\GuzzleHttp\Exception\GuzzleException | \JsonException $e) {
		$content = elgg_format_element('p', [], elgg_echo('videos:search:failed'));
	}
}

elgg_push_breadcrumb(elgg_echo('videos'), elgg_generate_url('collection:object:videos:all'));
elgg_push_breadcrumb($title);
elgg_register_title_button('add', 'object', 'videos');

echo elgg_view_page($title, [
	'content' => $content ?: elgg_format_element('p', [], elgg_echo('videos:search:none')),
	'filter' => elgg_view('videos/nav'),
	'sidebar' => elgg_view('videos/sidebar'),
]);

// Retired YouTube PHP client. The search resource now calls the YouTube Data API directly.
// $site_name = elgg_get_site_entity()->name;
//
// if ($_GET['q'] && $_GET['maxResults']) {
//
//    //Maximize the number of results whatever a user enters in the URL
// 	if ($_GET['maxResults'] > "10") {
// 		$_GET['maxResults'] = "10";
// 	}
//
//   // Call set_include_path() as needed to point to your client library.
//     require_once(elgg_get_plugins_path() . "videos/vendors/google/Google_Client.php");
//     require_once(elgg_get_plugins_path() . "videos/vendors/google/contrib/Google_YouTubeService.php");
//
//   /* Set $DEVELOPER_KEY to the "API key" value from the "Access" tab of the
//   Google APIs Console <http://code.google.com/apis/console#access>
//   Please ensure that you have enabled the YouTube Data API for your project. */
//   $DEVELOPER_KEY = elgg_get_plugin_setting('developer_key', 'videos');
//
//   $client = new Google_Client();
//   $client->setDeveloperKey($DEVELOPER_KEY);
//
//   $youtube = new Google_YoutubeService($client);
//
//   try {
//     $searchResponse = $youtube->search->listSearch('id,snippet', array(
//       'q' => $_GET['q'],
//       'maxResults' => $_GET['maxResults'],
// 	  'safeSearch' => 'strict',
//     ));
//
//     $videos = '';
//     $channels = '';
//     $playlists = '';
//
//     foreach ($searchResponse['items'] as $searchResult) {
//
// 	$title = $searchResult['snippet']['title'];
// 	$title = trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9\_|+.-]/', ' ', urldecode(html_entity_decode(strip_tags($title))))));
// 	$desc = $searchResult['snippet']['description'];
// 	$desc = trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9\_|+.-]/', ' ', urldecode(html_entity_decode(strip_tags($desc))))));
// 	$video_url = "https://www.youtube.com/watch?v=" . $searchResult['id']['videoId'];
//
//
// 	if(elgg_is_logged_in()) {
//
//       switch ($searchResult['id']['kind']) {
//       case 'youtube#video':
// 	  $videos .= "</br><a href='/videos/add/$user->guid?title=$title&desc=$desc&video_url=$video_url'>Add this video:</a> ". $searchResult['snippet']['title'];
//       $videos .= "</br>";
// 	  $videos .=  "<iframe width='450' height='320' src='https://www.youtube.com/embed/";
//       $videos .= $searchResult['id']['videoId'];
// 	  $videos .= "' frameborder='0'></iframe>";
// 	  $videos .= "</br>";
// 	  $videos .= $searchResult['snippet']['title'];
// 	  $videos .= "</a></br>";
//
//       break;
//       }
//     }else{
//
// 	  switch ($searchResult['id']['kind']) {
//       case 'youtube#video':
// 	  $videos .= "</br>";
// 	  $videos .= $searchResult['snippet']['title'];
// 	  $videos .=  "<iframe width='200' height='150' src='https://www.youtube.com/embed/";
//       $videos .= $searchResult['id']['videoId'];
// 	  $videos .= "' frameborder='0'></iframe>";
// 	  $videos .= "</a></br>";
//       break;
//       }
// 	  }
// 	  }
//
//
//   } catch (Google_ServiceException $e) {
//     $htmlBody .= sprintf('<p>A service error occurred: <code>%s</code></p>',
//       htmlspecialchars($e->getMessage()));
//   } catch (Google_Exception $e) {
//     $htmlBody .= sprintf('<p>An client error occurred: <code>%s</code></p>',
//       htmlspecialchars($e->getMessage()));
//   }
// }
//
// elgg_push_breadcrumb(elgg_echo('videos'), 'videos/featured');
//
// elgg_register_title_button('add', 'object', 'videos');
//
// $offset = (int)get_input('offset', 0);
// $content = $videos;
//
// $title = elgg_echo('videos:youtube');
//
// $body = elgg_view_layout('default', array(
//         'filter_context' => 'all',
//         'content' => $content,
//         'title' => $title,
//         'filter_override' => elgg_view('videos/nav', array('selected' => $vars['page'])),
//         'sidebar' => elgg_view('videos/sidebar'),
// ));
//
// echo elgg_view_page($title, $body);
//
//
