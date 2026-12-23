<?php
 
require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';
 
if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();
 
if (!empty($url[0])) {
    $controllerName = $url[0];
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    } 
  $params = array_slice($url, 2);
  $controllerFile = "controllers/$controllerName.php";

  $isApi = false;
  $suffix = substr($controllerName, -4); // last 4 chars
  if ($suffix === "_api") {
      $isApi = true;
  }
}
else {
    $controllerFile = "";
}
 
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if ($isApi) {
        $method = 'index';
        if (isset($url[1]) && is_numeric($url[1])) {
            $id = (int)($url[1]);
            $params = [$id];
        }
    }
 
    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}
 
?>