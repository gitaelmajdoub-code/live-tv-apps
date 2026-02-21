<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // للسماح بالاتصال من أي مكان

$host = "http://vip.sibfungold.net:8080";
$username = "iptvchannels";
$password = "@2xHu72ih3k!dzqNCl1zn9";

$action = isset($_GET['action']) ? $_GET['action'] : 'get_live_categories';
$cat_id = isset($_GET['category_id']) ? "&category_id=" . $_GET['category_id'] : "";

$api_url = "$host/player_api.php?username=$username&password=$password&action=$action" . $cat_id;

// استخدام curl بدلاً من file_get_contents لأنه أقوى
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
