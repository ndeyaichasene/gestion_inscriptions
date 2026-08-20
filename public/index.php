<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
define("PATH", dirname(__DIR__));

require_once(PATH."/src/Core/SessionManager.php");
SessionManager::startSession();
require_once(PATH."/src/Core/Database.php");
require_once(PATH."/src/Core/Router.php");
// require_once(PATH . "/src/Controller/EleveController.php");




$route = new Router();
$route->redirection();