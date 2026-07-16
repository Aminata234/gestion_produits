<?php 
require_once dirname(__DIR__).'/app/core/SessionManger.php';
startSession();
require_once dirname(__DIR__).'/app/core/Router.php';
 $uri=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

dispatch($uri);